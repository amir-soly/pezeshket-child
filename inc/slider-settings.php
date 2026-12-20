<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_slider_presets( $location ) {
    if ( 'header' === $location ) {
        $presets = pezeshket_header_banner_defaults();
        foreach ( $presets as $key => &$slide ) {
            $base = 'assets/images/header/' . $key;
            $desktop = get_theme_file_uri( $base . '.webp' );
            $mobile = get_theme_file_uri( $base . '-mobile.webp' );
            $slide['desktop'] = array( $desktop, 2560, 100, get_theme_file_uri( $base . '-1440.webp' ) . ' 1440w, ' . $desktop . ' 2560w' );
            list( $width, $height ) = $slide['mobile_size'];
            $slide['mobile'] = array( $mobile, $width, $height, get_theme_file_uri( $base . '-mobile-740.webp' ) . ' 740w, ' . $mobile . ' ' . $width . 'w' );
        }
        unset( $slide );
        return $presets;
    }

    $base = get_theme_file_uri( 'assets/images/home/' );
    return array(
        'night' => array(
            'label' => 'مشاوره با پزشکان و روانشناسان پزشکت از ۱۲ شب تا ۸ صبح',
            'url' => 'https://web.pezeshket.com/app/advisers?custom=site-banner-shab',
            'mobile_url' => 'https://web.pezeshket.com/app/advisers?custom=site-banner-onyas',
            'desktop' => array( $base . 'campaign-compact.webp', 1260, 255, $base . 'campaign-compact.webp' ),
            'mobile' => array( $base . 'campaign-mobile.webp', 700, 400, $base . 'campaign-mobile-700.webp 700w, ' . $base . 'campaign-mobile.webp 1659w' ),
        ),
        'mother' => array(
            'label' => 'پیشنهاد روز مادر در فروشگاه سلامتی پزشکت',
            'url' => 'https://pezeshket.com/فروشگاه-سلامتی/',
            'mobile_url' => '',
            'desktop' => array( $base . 'campaign-shop-1280.webp', 1280, 259, $base . 'campaign-shop-1280.webp 1280w, ' . $base . 'campaign-shop.webp 2520w' ),
            'mobile' => array( $base . 'campaign-shop-mobile.webp', 700, 400, $base . 'campaign-shop-mobile.webp' ),
        ),
    );
}

function pezeshket_slider_config( $location ) {
    $saved = get_option( 'pezeshket_sliders', array() );
    if ( isset( $saved[ $location ] ) ) {
        return $saved[ $location ];
    }

    // تنظیمات قبلی هدر فقط تا اولین ذخیره در صفحه جدید خوانده می‌شوند.
    $slides = array();
    foreach ( pezeshket_slider_presets( $location ) as $key => $preset ) {
        $row = array( 'preset' => $key, 'enabled' => true, 'desktop' => 0, 'mobile' => 0, 'background' => $preset['background'] ?? '#ffffff' );
        foreach ( array( 'label', 'url', 'mobile_url' ) as $field ) {
            $row[ $field ] = $preset[ $field ];
        }
        if ( 'header' === $location ) {
            foreach ( $row as $field => $value ) {
                if ( ! in_array( $field, array( 'preset', 'background' ), true ) ) {
                    $row[ $field ] = get_theme_mod( "pezeshket_header_banner_{$key}_{$field}", $value );
                }
            }
        }
        $slides[] = $row;
    }
    return array(
        'enabled' => 'header' !== $location || get_theme_mod( 'pezeshket_header_banner_enabled', true ),
        'delay' => 5,
        'mobile_delay' => 'header' === $location ? 3 : 5,
        'slides' => $slides,
    );
}

function pezeshket_slider_images( $row, $presets ) {
    $preset = $presets[ $row['preset'] ] ?? array();
    $desktop = pezeshket_header_banner_attachment( (int) $row['desktop'] );
    $mobile = pezeshket_header_banner_attachment( (int) $row['mobile'] );
    return array(
        'desktop' => $desktop ?: ( $preset['desktop'] ?? $mobile ),
        'mobile' => $mobile ?: ( $desktop ? null : ( $preset['mobile'] ?? null ) ),
    );
}

/** Read the average opaque colour in the outer 10 pixels on each side. */
function pezeshket_slider_sample_edges( $path ) {
    if ( ! is_file( $path ) || ! is_readable( $path ) || filesize( $path ) > 16 * MB_IN_BYTES || ! function_exists( 'imagecreatefromstring' ) ) {
        return null;
    }
    $size = @getimagesize( $path );
    if ( ! $size || $size[0] < 2 || $size[1] < 1 || $size[0] * $size[1] > 12000000 ) {
        return null;
    }
    $bytes = @file_get_contents( $path );
    $image = false !== $bytes ? @imagecreatefromstring( $bytes ) : false;
    unset( $bytes );
    if ( ! $image ) {
        return null;
    }
    $width = imagesx( $image );
    $height = imagesy( $image );
    $strip = min( 10, (int) floor( $width / 2 ) );
    $edges = array();
    foreach ( array( 'left' => 0, 'right' => $width - $strip ) as $side => $start ) {
        $sum = array( 0, 0, 0 );
        $weight = 0;
        for ( $x = $start; $x < $start + $strip; $x++ ) {
            for ( $y = 0; $y < $height; $y++ ) {
                $color = imagecolorsforindex( $image, imagecolorat( $image, $x, $y ) );
                $opacity = 1 - $color['alpha'] / 127;
                if ( $opacity <= 0 ) {
                    continue;
                }
                $sum[0] += $color['red'] * $opacity;
                $sum[1] += $color['green'] * $opacity;
                $sum[2] += $color['blue'] * $opacity;
                $weight += $opacity;
            }
        }
        if ( $weight < $strip * $height * .75 ) {
            imagedestroy( $image );
            return null;
        }
        $edges[ $side ] = sprintf( '#%02x%02x%02x', round( $sum[0] / $weight ), round( $sum[1] / $weight ), round( $sum[2] / $weight ) );
    }
    imagedestroy( $image );
    return $edges;
}

function pezeshket_slider_edge_colors( $attachment_id ) {
    if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
        return null;
    }
    $path = get_attached_file( $attachment_id );
    if ( ! $path || ! is_file( $path ) ) {
        return null;
    }
    $signature = filesize( $path ) . ':' . filemtime( $path );
    $cached = get_post_meta( $attachment_id, '_pezeshket_slider_edge_colors', true );
    if ( is_array( $cached ) && ( $cached['signature'] ?? '' ) === $signature ) {
        return pezeshket_slider_valid_edges( $cached['colors'] ?? null );
    }
    $colors = pezeshket_slider_sample_edges( $path );
    update_post_meta( $attachment_id, '_pezeshket_slider_edge_colors', array( 'signature' => $signature, 'colors' => $colors ) );
    return $colors;
}

function pezeshket_slider_valid_edges( $colors ) {
    if ( ! is_array( $colors ) ) {
        return null;
    }
    $left = sanitize_hex_color( $colors['left'] ?? '' );
    $right = sanitize_hex_color( $colors['right'] ?? '' );
    return $left && $right ? array( 'left' => $left, 'right' => $right ) : null;
}

function pezeshket_slider_background_colors( $row ) {
    $fallback = sanitize_hex_color( $row['background'] ?? '' ) ?: '#ffffff';
    $solid = array( 'left' => $fallback, 'right' => $fallback );
    if ( ( $row['background_mode'] ?? 'auto' ) === 'manual' ) {
        return array( 'desktop' => $solid, 'mobile' => $solid );
    }
    // Sampled colours are saved with the slide, so page views never decode images.
    $desktop = pezeshket_slider_valid_edges( $row['edge_desktop'] ?? null );
    $mobile = pezeshket_slider_valid_edges( $row['edge_mobile'] ?? null );
    if ( ! $desktop && $mobile && empty( $row['preset'] ) ) {
        $desktop = $mobile;
    }
    if ( ! $mobile && ! empty( $row['desktop'] ) ) {
        $mobile = $desktop;
    }
    return array( 'desktop' => $desktop ?: $solid, 'mobile' => $mobile ?: $solid );
}

function pezeshket_slider_slides( $location ) {
    $config = pezeshket_slider_config( $location );
    $presets = pezeshket_slider_presets( $location );
    $slides = array();
    if ( $config['enabled'] ) {
        foreach ( $config['slides'] as $row ) {
            $images = pezeshket_slider_images( $row, $presets );
            if ( $row['enabled'] && $images['desktop'] ) {
                $slide = array_replace( $row, $images );
                if ( 'header' === $location ) {
                    $slide['background_colors'] = pezeshket_slider_background_colors( $row );
                }
                $slides[] = $slide;
            }
        }
    }
    return $slides;
}

function pezeshket_slider_sanitize( $input ) {
    if ( ! is_array( $input ) || empty( $input['complete'] ) ) {
        add_settings_error( 'pezeshket_sliders', 'incomplete', 'فرم کامل دریافت نشد. تنظیمات قبلی حفظ شد.' );
        return get_option( 'pezeshket_sliders', array() );
    }
    $output = array( 'complete' => 1 );
    foreach ( array( 'header', 'home' ) as $location ) {
        if ( ! isset( $input[ $location ] ) || ! is_array( $input[ $location ] ) ) {
            $output[ $location ] = pezeshket_slider_config( $location );
            continue;
        }
        $section = $input[ $location ];
        $presets = pezeshket_slider_presets( $location );
        $output[ $location ] = array(
            'enabled' => ! empty( $section['enabled'] ),
            'delay' => min( 120, absint( $section['delay'] ?? 5 ) ),
            'mobile_delay' => min( 120, absint( $section['mobile_delay'] ?? 5 ) ),
            'slides' => array(),
        );
        foreach ( (array) ( $section['slides'] ?? array() ) as $row ) {
            if ( ! is_array( $row ) || count( array_filter( $row, 'is_array' ) ) ) {
                continue;
            }
            $preset = sanitize_key( $row['preset'] ?? '' );
            $slide = array(
                'preset' => isset( $presets[ $preset ] ) ? $preset : '',
                'enabled' => ! empty( $row['enabled'] ),
                'label' => sanitize_text_field( $row['label'] ?? '' ),
                'url' => esc_url_raw( $row['url'] ?? '', array( 'http', 'https' ) ),
                'mobile_url' => esc_url_raw( $row['mobile_url'] ?? '', array( 'http', 'https' ) ),
                'background' => sanitize_hex_color( $row['background'] ?? '' ) ?: '#ffffff',
            );
            foreach ( array( 'desktop', 'mobile' ) as $device ) {
                $id = absint( $row[ $device ] ?? 0 );
                $slide[ $device ] = wp_attachment_is_image( $id ) ? $id : 0;
            }
            if ( 'header' === $location ) {
                $slide['background_mode'] = ( $row['background_mode'] ?? 'auto' ) === 'manual' ? 'manual' : 'auto';
                if ( 'auto' === $slide['background_mode'] ) {
                    foreach ( array( 'desktop', 'mobile' ) as $device ) {
                        $slide[ 'edge_' . $device ] = pezeshket_slider_edge_colors( $slide[ $device ] );
                    }
                }
            }
            $output[ $location ]['slides'][] = $slide;
        }
    }
    return $output;
}

add_action( 'admin_init', static function () {
    register_setting( 'pezeshket_sliders', 'pezeshket_sliders', array( 'sanitize_callback' => 'pezeshket_slider_sanitize' ) );
} );

add_action( 'admin_menu', static function () {
    add_theme_page( 'اسلایدرهای پزشکت', 'اسلایدرهای پزشکت', 'manage_options', 'pezeshket-sliders', 'pezeshket_slider_admin' );
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
    if ( 'appearance_page_pezeshket-sliders' !== $hook ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script( 'pezeshket-slider-admin', get_theme_file_uri( 'assets/js/slider-admin.js' ), array( 'media-editor' ), wp_get_theme()->get( 'Version' ), true );
} );

function pezeshket_slider_admin_row( $slide, $location, $index ) {
    $slide = array_replace( array( 'enabled' => true, 'preset' => '', 'label' => '', 'url' => '', 'mobile_url' => '', 'desktop' => 0, 'mobile' => 0, 'background' => '#ffffff' ), $slide );
    $prefix = "pezeshket_sliders[{$location}][slides][{$index}]";
    $images = pezeshket_slider_images( $slide, pezeshket_slider_presets( $location ) );
    ?>
    <fieldset data-slider-row class="card" style="max-width:none">
        <legend data-slider-number>اسلاید</legend>
        <input type="hidden" name="<?php echo esc_attr( $prefix . '[preset]' ); ?>" value="<?php echo esc_attr( $slide['preset'] ); ?>">
        <p><label><input type="checkbox" name="<?php echo esc_attr( $prefix . '[enabled]' ); ?>" value="1" <?php checked( $slide['enabled'] ); ?>> فعال</label></p>
        <?php foreach ( array( 'desktop' => 'دسکتاپ', 'mobile' => 'موبایل' ) as $key => $label ) : ?>
            <p data-slider-image>
                <input type="hidden" name="<?php echo esc_attr( $prefix . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $slide[ $key ] ); ?>">
                <img alt="" style="max-width:220px;max-height:85px;vertical-align:middle" <?php if ( $images[ $key ] ) : ?>src="<?php echo esc_url( $images[ $key ][0] ); ?>"<?php else : ?>hidden<?php endif; ?>>
                <button type="button" class="button" data-slider-pick>انتخاب تصویر <?php echo esc_html( $label ); ?></button>
                <button type="button" class="button" data-slider-clear>برداشتن تصویر سفارشی <?php echo esc_html( $label ); ?></button>
            </p>
        <?php endforeach; ?>
        <?php foreach ( array( 'label' => 'متن جایگزین تصویر', 'url' => 'لینک دسکتاپ', 'mobile_url' => 'لینک موبایل' ) as $key => $label ) : ?>
            <p><label><?php echo esc_html( $label ); ?> <input class="regular-text" name="<?php echo esc_attr( $prefix . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $slide[ $key ] ); ?>"></label></p>
        <?php endforeach; ?>
        <?php if ( 'header' === $location ) : ?>
            <?php $mode = $slide['background_mode'] ?? 'auto'; ?>
            <p><label>پس‌زمینه
                <select name="<?php echo esc_attr( $prefix . '[background_mode]' ); ?>" data-slider-background-mode>
                    <option value="auto" <?php selected( $mode, 'auto' ); ?>>خودکار از رنگ لبه‌های تصویر</option>
                    <option value="manual" <?php selected( $mode, 'manual' ); ?>>رنگ دستی</option>
                </select>
            </label></p>
            <p><label>رنگ دستی یا جایگزین
                <input type="text" name="<?php echo esc_attr( $prefix . '[background]' ); ?>" value="<?php echo esc_attr( $slide['background'] ); ?>" placeholder="#RRGGBB" maxlength="7" dir="ltr" data-slider-color-text>
                <input type="color" value="<?php echo esc_attr( $slide['background'] ); ?>" aria-label="انتخاب رنگ دستی" data-slider-color-picker>
            </label></p>
            <?php $edges = pezeshket_slider_background_colors( $slide ); ?>
            <?php if ( 'auto' === $mode && ( ! empty( $slide['desktop'] ) || ! empty( $slide['mobile'] ) ) ) : ?>
                <p data-slider-sampled-colors><small>رنگ‌های تصویر پس از ذخیره: دسکتاپ چپ <?php echo esc_html( $edges['desktop']['left'] ); ?>، راست <?php echo esc_html( $edges['desktop']['right'] ); ?>؛ موبایل چپ <?php echo esc_html( $edges['mobile']['left'] ); ?>، راست <?php echo esc_html( $edges['mobile']['right'] ); ?>.</small></p>
            <?php endif; ?>
        <?php else : ?>
            <p><label>رنگ پس‌زمینه <input type="color" name="<?php echo esc_attr( $prefix . '[background]' ); ?>" value="<?php echo esc_attr( $slide['background'] ); ?>"></label></p>
        <?php endif; ?>
        <p>
            <button type="button" class="button" data-slider-move="-1">بالاتر</button>
            <button type="button" class="button" data-slider-move="1">پایین‌تر</button>
            <button type="button" class="button" data-slider-remove>حذف اسلاید</button>
        </p>
    </fieldset>
    <?php
}

function pezeshket_slider_admin() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap" dir="rtl">
        <h1>اسلایدرهای پزشکت</h1>
        <p>در بنر بالای هدر، رنگ ۱۰ پیکسل لبهٔ چپ و راست تصویر هنگام ذخیره خوانده می‌شود؛ برای تصویر موبایل نیز جداگانه. اگر نمونه‌برداری ممکن نباشد، رنگ دستی جایگزین می‌شود. برای حذف کامل بنر، «حذف اسلاید» را بزنید. اگر لینک موبایل خالی باشد، لینک دسکتاپ استفاده می‌شود.</p>
        <?php settings_errors(); ?>
        <form action="options.php" method="post">
            <?php settings_fields( 'pezeshket_sliders' ); ?>
            <?php foreach ( array( 'header' => 'بالای هدر', 'home' => 'زیر هیرو صفحه اصلی' ) as $location => $title ) :
                $config = pezeshket_slider_config( $location );
                $prefix = "pezeshket_sliders[{$location}]";
                ?>
                <section data-slider-section>
                    <h2><?php echo esc_html( $title ); ?></h2>
                    <p><label><input type="checkbox" name="<?php echo esc_attr( $prefix . '[enabled]' ); ?>" value="1" <?php checked( $config['enabled'] ); ?>> نمایش اسلایدر</label></p>
                    <p>فاصله تعویض به ثانیه. صفر یعنی بدون پخش خودکار.</p>
                    <?php foreach ( array( 'delay' => 'دسکتاپ', 'mobile_delay' => 'موبایل' ) as $key => $label ) : ?>
                        <label><?php echo esc_html( $label ); ?> <input type="number" min="0" max="120" name="<?php echo esc_attr( $prefix . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $config[ $key ] ); ?>"></label>
                    <?php endforeach; ?>
                    <div data-slider-rows>
                        <?php foreach ( $config['slides'] as $index => $slide ) {
                            pezeshket_slider_admin_row( $slide, $location, $index );
                        } ?>
                    </div>
                    <template><?php pezeshket_slider_admin_row( array(), $location, 0 ); ?></template>
                    <p><button type="button" class="button" data-slider-add>افزودن اسلاید</button></p>
                </section>
            <?php endforeach; ?>
            <input type="hidden" name="pezeshket_sliders[complete]" value="1">
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
