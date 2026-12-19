<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_app_sanitize( $input ) {
    if ( ! is_array( $input ) ) {
        return get_option( 'pezeshket_app_experience', array() );
    }
    $output = array();
    foreach ( pezeshket_app_schema() as $section ) {
        foreach ( $section[1] as $key => $field ) {
            $value = $input[ $key ] ?? '';
            if ( ! is_scalar( $value ) ) {
                $value = $field[2];
            }
            switch ( $field[1] ) {
                case 'checkbox':
                    $output[ $key ] = ! empty( $value );
                    break;
                case 'number':
                    $output[ $key ] = max( $field[3], min( $field[4], (int) $value ) );
                    break;
                case 'color':
                    $output[ $key ] = sanitize_hex_color( $value ) ?: $field[2];
                    break;
                case 'select':
                    $output[ $key ] = isset( $field[3][ $value ] ) ? $value : $field[2];
                    break;
                case 'icon':
                    $output[ $key ] = isset( pezeshket_app_icons()[ $value ] ) ? $value : $field[2];
                    break;
                case 'textarea':
                    $output[ $key ] = sanitize_textarea_field( $value );
                    break;
                default:
                    $output[ $key ] = sanitize_text_field( $value );
            }
        }
    }
    $start = '/' . ltrim( rawurldecode( $output['start_path'] ), '/' );
    $output['start_path'] = preg_match( '~[?#]|\.\.|:~', $start ) ? '/' : $start;
    $id = $output['icon_id'];
    if ( $id ) {
        $meta = wp_get_attachment_metadata( $id );
        if ( ! wp_attachment_is_image( $id ) || empty( $meta['width'] ) || $meta['width'] < 512 || $meta['width'] !== $meta['height'] ) {
            $output['icon_id'] = 0;
            add_settings_error( 'pezeshket_app_experience', 'icon', 'تصویر نصب باید مربعی و حداقل ۵۱۲ پیکسل باشد. لوگوی قالب استفاده شد.' );
        }
    }
    $output['custom_icons'] = array();
    if ( $output['icon_id'] ) {
        $source = get_attached_file( $output['icon_id'] );
        $uploads = wp_get_upload_dir();
        foreach ( array( 180, 192, 512 ) as $size ) {
            $editor = wp_get_image_editor( $source );
            if ( is_wp_error( $editor ) || is_wp_error( $editor->resize( $size, $size, true ) ) ) {
                continue;
            }
            $filename = 'pezeshket-app-' . $output['icon_id'] . '-' . $size . '.png';
            $saved = $editor->save( trailingslashit( $uploads['path'] ) . $filename, 'image/png' );
            if ( ! is_wp_error( $saved ) ) {
                $output['custom_icons'][ $size ] = trailingslashit( $uploads['url'] ) . $filename;
            }
        }
        if ( count( $output['custom_icons'] ) !== 3 ) {
            $output['icon_id'] = 0;
            $output['custom_icons'] = array();
            add_settings_error( 'pezeshket_app_experience', 'icon_generation', 'ساخت اندازه‌های آیکون انجام نشد. لوگوی قالب استفاده شد.' );
        }
    }
    $output['items'] = array();
    foreach ( array_slice( (array) ( $input['items'] ?? array() ), 0, 5 ) as $i => $item ) {
        if ( ! is_array( $item ) || count( array_filter( $item, 'is_array' ) ) || empty( $item['enabled'] ) || empty( $item['label'] ) || empty( $item['url'] ) ) {
            continue;
        }
        $url = esc_url_raw( $item['url'], array( 'http', 'https' ) );
        if ( ! $url ) {
            continue;
        }
        $output['items'][] = array(
            'enabled' => true,
            'id' => sanitize_key( $item['id'] ?? 'item-' . $i ),
            'label' => sanitize_text_field( $item['label'] ),
            'url' => $url,
            'icon' => isset( pezeshket_app_icons()[ $item['icon'] ?? '' ] ) ? $item['icon'] : 'home',
        );
    }
    return $output;
}
add_action( 'admin_init', static function () {
    register_setting( 'pezeshket_app', 'pezeshket_app_experience', array( 'type' => 'array', 'sanitize_callback' => 'pezeshket_app_sanitize' ) );
} );
add_action( 'admin_menu', static function () {
    add_theme_page( 'تجربه اپلیکیشن پزشکت', 'تجربه اپلیکیشن پزشکت', 'manage_options', 'pezeshket-app', 'pezeshket_app_admin' );
} );
function pezeshket_app_admin() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $options = pezeshket_app_options();
    ?>
    <div class="wrap" dir="rtl">
        <h1>تجربه اپلیکیشن پزشکت</h1>
        <p>مسیرهای مجاز و استثنا برای منو و پیشنهاد نصب اعمال می‌شوند. هر مسیر شامل زیرمسیرهای خودش هم می‌شود. در قوانین پیشنهاد نصب، / یعنی فقط صفحهٔ اصلی. دستگاه و مسیرهای پیشنهاد نصب فقط روی نمایش خودکار کارت اثر دارند. صفحات پرداخت و حساب ووکامرس به‌صورت خودکار مستثنا هستند.</p>
        <?php settings_errors(); ?>
        <form method="post" action="options.php">
            <?php settings_fields( 'pezeshket_app' ); ?>
            <?php foreach ( pezeshket_app_schema() as $section ) : ?>
                <details open style="background:#fff;padding:16px 24px;margin:16px 0;border:1px solid #dce5ec;border-radius:12px">
                    <summary style="cursor:pointer;font-size:18px;font-weight:600"><?php echo esc_html( $section[0] ); ?></summary>
                    <table class="form-table" role="presentation">
                        <?php foreach ( $section[1] as $key => $field ) : ?>
                            <?php $name = 'pezeshket_app_experience[' . $key . ']'; ?>
                            <?php if ( in_array( $key, array( 'ai_enabled', 'ai_placement', 'ai_title', 'ai_subtitle', 'ai_icon', 'ai_color', 'ai_side', 'ai_compact' ), true ) ) : ?>
                                <input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $options[ $key ] ); ?>">
                                <?php continue; ?>
                            <?php endif; ?>
                            <tr>
                                <th><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
                                <td>
                                    <?php if ( 'checkbox' === $field[1] ) : ?>
                                        <input id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" type="checkbox" value="1" <?php checked( $options[ $key ] ); ?>>
                                    <?php elseif ( 'textarea' === $field[1] ) : ?>
                                        <textarea id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3" class="large-text"><?php echo esc_textarea( $options[ $key ] ); ?></textarea>
                                    <?php elseif ( in_array( $field[1], array( 'select', 'icon' ), true ) ) : ?>
                                        <select id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>">
                                            <?php foreach ( 'icon' === $field[1] ? array_combine( array_keys( pezeshket_app_icons() ), array_keys( pezeshket_app_icons() ) ) : $field[3] as $value => $label ) : ?>
                                                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $options[ $key ], $value ); ?>><?php echo esc_html( $label ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else : ?>
                                        <input id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( $field[1] ); ?>" value="<?php echo esc_attr( $options[ $key ] ); ?>" <?php if ( 'number' === $field[1] ) : ?>min="<?php echo esc_attr( $field[3] ); ?>" max="<?php echo esc_attr( $field[4] ); ?>"<?php endif; ?> class="regular-text">
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </details>
            <?php endforeach; ?>
            <h2>آیتم‌های منو</h2>
            <p>تا پنج آیتم. برای حذف تیک فعال را بردارید. برای افزودن از ردیف خالی استفاده کنید. در عرض‌های کوچک، چهار آیتم خوانایی بیشتری دارند.</p>
            <div data-pz-app-items>
                <?php foreach ( array_pad( $options['items'], 5, array( 'id' => '', 'label' => '', 'url' => '', 'icon' => 'home' ) ) as $i => $item ) : ?>
                    <div data-pz-app-row style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;background:#fff;padding:16px;margin-bottom:8px">
                        <label>فعال <input type="checkbox" data-field="enabled" name="pezeshket_app_experience[items][<?php echo esc_attr( $i ); ?>][enabled]" value="1" <?php checked( '' !== $item['label'] ); ?>></label>
                        <?php foreach ( array( 'id' => 'شناسه رویداد، مانند consult', 'label' => 'عنوان', 'url' => 'لینک' ) as $key => $label ) : ?>
                            <label><?php echo esc_html( $label ); ?> <input data-field="<?php echo esc_attr( $key ); ?>" name="pezeshket_app_experience[items][<?php echo esc_attr( $i ); ?>][<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $item[ $key ] ); ?>" type="<?php echo 'url' === $key ? 'url' : 'text'; ?>"></label>
                        <?php endforeach; ?>
                        <label>آیکون <select data-field="icon" name="pezeshket_app_experience[items][<?php echo esc_attr( $i ); ?>][icon]">
                            <?php foreach ( array_keys( pezeshket_app_icons() ) as $icon ) : ?>
                                <option <?php selected( $icon, $item['icon'] ); ?>><?php echo esc_html( $icon ); ?></option>
                            <?php endforeach; ?>
                        </select></label>
                        <button class="button" type="button" data-move="-1" aria-label="انتقال به بالا">↑</button>
                        <button class="button" type="button" data-move="1" aria-label="انتقال به پایین">↓</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php submit_button(); ?>
        </form>
        <h2>پیش‌نمایش و آزمون محلی</h2>
        <p>در همان مرورگر، برای پیش‌نمایش طرح‌ها و پاک کردن زمان بستن پیشنهاد نصب، صفحهٔ زیر را باز کنید. این ابزار فقط برای مدیر واردشده در دسترس است. پیش‌نمایش نصب، حالت مستقل واقعی سیستم‌عامل را شبیه‌سازی نمی‌کند.</p>
        <a class="button" href="<?php echo esc_url( add_query_arg( 'pezeshket_app_preview', '1', home_url( '/' ) ) ); ?>">باز کردن صفحهٔ آزمایش</a>
    </div>
    <?php
}
add_action( 'admin_enqueue_scripts', static function ( $hook ) {
    if ( 'appearance_page_pezeshket-app' === $hook ) {
        wp_enqueue_script( 'pezeshket-app-admin', get_theme_file_uri( 'assets/app/admin.js' ), array(), (string) filemtime( get_theme_file_path( 'assets/app/admin.js' ) ), true );
    }
} );
