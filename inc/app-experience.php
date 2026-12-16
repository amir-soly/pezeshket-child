<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_app_schema() {
    return array(
        'navigation' => array( 'منوی موبایل', array(
            'nav_enabled' => array( 'فعال‌سازی منوی شناور', 'checkbox', true ),
            'breakpoint' => array( 'حداکثر عرض نمایش', 'number', 767, 320, 1100 ),
            'active_color' => array( 'رنگ فعال', 'color', '#0870ad' ),
            'nav_background' => array( 'پس‌زمینه', 'color', '#ffffff' ),
            'blur' => array( 'محو کردن پس‌زمینه', 'number', 12, 0, 24 ),
            'shadow' => array( 'شدت سایه', 'number', 16, 0, 40 ),
            'bottom_gap' => array( 'فاصله از پایین', 'number', 12, 8, 32 ),
            'allowed_paths' => array( 'مسیرهای مجاز، هر خط یک مسیر؛ خالی یعنی همه', 'textarea', '' ),
            'excluded_paths' => array( 'مسیرهای استثنا، هر خط یک مسیر', 'textarea', "/checkout/\n/cart/\n/payment/\n/my-account/\n/wp-login.php" ),
        ) ),
        'integrations' => array( 'گفتینو و دستیار', array(
            'chat_enabled' => array( 'دکمه گفتینو موجود', 'checkbox', true ),
            'chat_color' => array( 'رنگ گفتینو', 'color', '#30acff' ),
            'chat_icon' => array( 'آیکون گفتینو', 'icon', 'chat' ),
            'chat_size' => array( 'قطر گفتینو', 'number', 56, 44, 60 ),
            'chat_side' => array( 'موقعیت گفتینو', 'select', 'left', array( 'left' => 'چپ', 'right' => 'راست' ) ),
            'ai_enabled' => array( 'ساماندهی دکمه دستیار موجود', 'checkbox', true ),
            'ai_placement' => array( 'محل دسترسی به دستیار', 'select', 'floating', array( 'floating' => 'کپسول بالای منو', 'menu' => 'داخل منوی پایین' ) ),
            'ai_title' => array( 'عنوان دستیار', 'text', 'دستیار پزشکت' ),
            'ai_subtitle' => array( 'زیرعنوان دستیار', 'text', 'راهنمای هوشمند' ),
            'ai_icon' => array( 'آیکون دستیار', 'icon', 'heart' ),
            'ai_color' => array( 'رنگ دستیار', 'color', '#0870ad' ),
            'ai_side' => array( 'موقعیت دستیار', 'select', 'right', array( 'right' => 'راست', 'left' => 'چپ' ) ),
            'ai_compact' => array( 'جمع شدن دستیار هنگام اسکرول', 'checkbox', true ),
        ) ),
        'pwa' => array( 'PWA', array(
            'pwa_enabled' => array( 'فعال‌سازی PWA', 'checkbox', true ),
            'app_name' => array( 'نام برنامه', 'text', 'پزشکت' ),
            'short_name' => array( 'نام کوتاه', 'text', 'پزشکت' ),
            'description' => array( 'توضیحات برنامه', 'textarea', 'دسترسی سریع به پزشکان و مشاوره آنلاین پزشکت' ),
            'icon_id' => array( 'شناسه تصویر مربعی کتابخانه رسانه، حداقل ۵۱۲ پیکسل؛ صفر برای لوگوی قالب', 'number', 0, 0, PHP_INT_MAX ),
            'theme_color' => array( 'رنگ محیط برنامه', 'color', '#0870ad' ),
            'background_color' => array( 'رنگ پس‌زمینه', 'color', '#ffffff' ),
            'start_path' => array( 'مسیر شروع در همین سایت', 'text', '/' ),
            'offline_message' => array( 'متن قطع اتصال', 'textarea', 'اتصال اینترنت برقرار نیست. لطفاً اتصال خود را بررسی کرده و دوباره تلاش کنید.' ),
            'cache_version' => array( 'نسخه کش؛ با تغییر آن فایل‌های قبلی این قابلیت پاک می‌شوند', 'text', '1' ),
        ) ),
        'install' => array( 'پیشنهاد نصب', array(
            'install_enabled' => array( 'فعال‌سازی پیشنهاد نصب', 'checkbox', true ),
            'install_mode' => array( 'نوع پیشنهاد', 'select', 'sheet', array( 'sheet' => 'پنجره پایین', 'top' => 'بنر بالا', 'floating' => 'کارت شناور' ) ),
            'trigger_logic' => array( 'ترکیب شروط غیرصفر', 'select', 'or', array( 'or' => 'OR؛ رسیدن به یکی از شروط', 'and' => 'AND؛ رسیدن به همه شروط' ) ),
            'delay' => array( 'ثانیه حضور؛ صفر یعنی حذف این شرط', 'number', 20, 0, 600 ),
            'scroll' => array( 'درصد اسکرول؛ صفر یعنی حذف این شرط', 'number', 30, 0, 100 ),
            'visits' => array( 'تعداد نشست‌ها؛ صفر یعنی حذف این شرط', 'number', 2, 0, 100 ),
            'cooldown' => array( 'فاصله پیشنهاد دوباره پس از بستن، روز', 'number', 7, 1, 365 ),
            'install_paths' => array( 'مسیرهای مجاز پیشنهاد نصب؛ خالی یعنی همه مسیرهای مجاز منو', 'textarea', '' ),
            'install_title' => array( 'عنوان نصب', 'text', 'پزشکت، همیشه همراه شما' ),
            'install_description' => array( 'توضیح نصب', 'textarea', 'پزشکت را به صفحه اصلی گوشی خود اضافه کنید و سریع‌تر به خدمات پزشکی و مشاوره آنلاین دسترسی داشته باشید.' ),
            'install_button' => array( 'عنوان دکمه نصب', 'text', 'نصب رایگان پزشکت' ),
            'dismiss_button' => array( 'عنوان ادامه در مرورگر', 'text', 'فعلاً نه، ادامه در مرورگر' ),
        ) ),
    );
}

function pezeshket_app_options() {
    $defaults = array();
    foreach ( pezeshket_app_schema() as $section ) {
        foreach ( $section[1] as $key => $field ) {
            $defaults[ $key ] = $field[2];
        }
    }
    $defaults['items'] = array(
        array( 'id' => 'home', 'label' => 'خانه', 'url' => home_url( '/' ), 'icon' => 'home' ),
        array( 'id' => 'doctors', 'label' => 'پزشکان', 'url' => home_url( '/doctors-online/' ), 'icon' => 'doctors' ),
        array( 'id' => 'consult', 'label' => 'مشاوره فوری', 'url' => 'https://web.pezeshket.com/app/categories/?custom=site-sticky-btn', 'icon' => 'consult' ),
        array( 'id' => 'account', 'label' => 'حساب من', 'url' => 'https://web.pezeshket.com/user/login/?custom=Site-header-login', 'icon' => 'account' ),
    );
    return array_replace( $defaults, (array) get_option( 'pezeshket_app_experience', array() ) );
}

function pezeshket_app_icons() {
    return array(
        'home' => '<path d="m3 10 9-7 9 7v10H3Z"/><path d="M9 20v-7h6v7"/>',
        'doctors' => '<path d="M6 3v5a5 5 0 0 0 10 0V3M4 3h4m6 0h4M11 13v3a5 5 0 0 0 10 0v-2"/><circle cx="21" cy="12" r="2"/>',
        'consult' => '<path d="m13 2-8 12h6l-1 8 9-12h-6Z"/>',
        'account' => '<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        'chat' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/><circle cx="8" cy="11" r="1" fill="currentColor" stroke="none"/><circle cx="12" cy="11" r="1" fill="currentColor" stroke="none"/><circle cx="16" cy="11" r="1" fill="currentColor" stroke="none"/>',
        'heart' => '<path d="M20 5a5 5 0 0 0-8 1 5 5 0 0 0-8-1c-6 6 8 15 8 15S26 11 20 5Z"/><path d="M5 12h4l2-4 2 8 2-4h4"/>',
        'download' => '<path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/>',
        'offline' => '<path d="m3 3 18 18M8 8a8 8 0 0 1 12 2M4 10l1-1m3 5a6 6 0 0 1 5-1m-2 5 1-1 1 1"/>',
    );
}
function pezeshket_app_icon( $name ) {
    $icons = pezeshket_app_icons();
    return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $icons[ $name ] ?? $icons['home'] ) . '</svg>';
}

function pezeshket_app_path_allowed( $paths ) {
    if ( ! trim( $paths ) ) {
        return true;
    }
    $path = rawurldecode( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ) );
    foreach ( preg_split( '/\R/', trim( $paths ) ) as $candidate ) {
        if ( ! trim( $candidate ) ) {
            continue;
        }
        $candidate = '/' . trim( rawurldecode( $candidate ), "/ \t" );
        if ( $path === $candidate || str_starts_with( $path, trailingslashit( $candidate ) ) ) {
            return true;
        }
    }
    return false;
}
function pezeshket_app_surface_allowed( $options ) {
    return ! is_404() && ! is_feed() && ! is_embed() && ! is_preview() && ! pezeshket_is_elementor_preview()
        && ! ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_account_page() ) )
        && ! preg_match( '~/(?:wp-admin|wp-login\.php|checkout|payment|cart)(?:/|$)~i', (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ) )
        && pezeshket_app_path_allowed( $options['allowed_paths'] )
        && ( ! trim( $options['excluded_paths'] ) || ! pezeshket_app_path_allowed( $options['excluded_paths'] ) );
}
function pezeshket_app_icon_url( $size = 192 ) {
    $id = (int) pezeshket_app_options()['icon_id'];
    $custom = get_option( 'pezeshket_app_experience', array() );
    $image = $id && isset( $custom['custom_icons'][ $size ] ) ? $custom['custom_icons'][ $size ] : false;
    return $image ?: get_theme_file_uri( 'assets/app/icon-' . $size . '.png' );
}

function pezeshket_app_assets() {
    $options = pezeshket_app_options();
    if ( is_feed() || is_embed() || pezeshket_is_elementor_preview() ) {
        return;
    }
    $surface = pezeshket_app_surface_allowed( $options );
    if ( ! $options['pwa_enabled'] && ( ! $options['nav_enabled'] || ! $surface ) ) {
        return;
    }
    $css = 'assets/app/experience.css';
    $js = 'assets/app/experience.js';
    wp_enqueue_style( 'pezeshket-app-experience', get_theme_file_uri( $css ), array( 'pezeshket-site-shell' ), (string) filemtime( get_theme_file_path( $css ) ) );
    wp_enqueue_script( 'pezeshket-app-experience', get_theme_file_uri( $js ), array(), (string) filemtime( get_theme_file_path( $js ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
    $data = array(
        'preview' => isset( $_GET['pezeshket_app_preview'] ) && current_user_can( 'manage_options' ),
        'pwa' => (bool) $options['pwa_enabled'], 'nav' => (bool) $options['nav_enabled'] && ! empty( $options['items'] ) && $surface,
        'surface' => $surface, 'installAllowed' => $surface && pezeshket_app_path_allowed( $options['install_paths'] ),
        'breakpoint' => $options['breakpoint'], 'delay' => $options['delay'], 'scroll' => $options['scroll'],
        'visits' => $options['visits'], 'logic' => $options['trigger_logic'], 'cooldown' => $options['cooldown'],
        'install' => (bool) $options['install_enabled'], 'mode' => $options['install_mode'],
        'chat' => (bool) $options['chat_enabled'], 'ai' => (bool) $options['ai_enabled'],
        'compact' => (bool) $options['ai_compact'], 'aiSide' => $options['ai_side'], 'aiPlacement' => $options['ai_placement'], 'aiIcon' => pezeshket_app_icon( $options['ai_icon'] ), 'aiTitle' => $options['ai_title'], 'aiSubtitle' => $options['ai_subtitle'],
        'worker' => add_query_arg( 'pezeshket_app', 'worker', home_url( '/' ) ), 'scope' => trailingslashit( home_url( '/' ) ),
        'pageType' => is_front_page() ? 'home' : ( is_singular( 'post' ) ? 'article' : ( is_category() ? 'category' : 'page' ) ),
    );
    wp_add_inline_script( 'pezeshket-app-experience', 'window.pezeshketApp=' . wp_json_encode( $data ) . ';', 'before' );
    $vars = sprintf( '--pz-app-active:%s;--pz-app-bg:%s;--pz-app-blur:%dpx;--pz-app-shadow:%s;--pz-app-gap:%dpx;--pz-app-chat:%s;--pz-app-chat-size:%dpx;--pz-app-ai:%s;',
        $options['active_color'], $options['nav_background'], $options['blur'], $options['shadow'] / 100,
        $options['bottom_gap'], $options['chat_color'], $options['chat_size'], $options['ai_color'] );
    wp_add_inline_style( 'pezeshket-app-experience', ':root{' . $vars . '}' );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_app_assets', 120 );

function pezeshket_app_head() {
    $o = pezeshket_app_options();
    if ( ! $o['pwa_enabled'] || is_feed() || is_embed() || pezeshket_is_elementor_preview() ) {
        return;
    }
    echo '<link rel="manifest" href="' . esc_url( add_query_arg( 'pezeshket_app', 'manifest', home_url( '/' ) ) ) . '">';
    echo '<meta name="theme-color" content="' . esc_attr( $o['theme_color'] ) . '">';
    echo '<meta name="apple-mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-title" content="' . esc_attr( $o['short_name'] ) . '">';
    echo '<link rel="apple-touch-icon" href="' . esc_url( pezeshket_app_icon_url( 180 ) ) . '">';
}
add_action( 'wp_head', 'pezeshket_app_head', 2 );
function pezeshket_app_render() {
    if ( ! pezeshket_app_surface_allowed( pezeshket_app_options() ) ) {
        return;
    }
    get_template_part( 'template-parts/app-experience' );
}
add_action( 'wp_footer', 'pezeshket_app_render', 12 );

require_once __DIR__ . '/app-settings.php';
require_once __DIR__ . '/app-pwa.php';

add_filter( 'hello_elementor_viewport_content', static function ( $viewport ) {
    $o = pezeshket_app_options();
    return ( $o['nav_enabled'] || $o['pwa_enabled'] ) && ! str_contains( $viewport, 'viewport-fit' ) ? $viewport . ', viewport-fit=cover' : $viewport;
} );

// Retire only this theme's registration when PWA is turned off.
add_action( 'wp_footer', static function () {
    if ( pezeshket_app_options()['pwa_enabled'] ) {
        return;
    }
    echo '<script>if("serviceWorker" in navigator){navigator.serviceWorker.getRegistrations().then(rs=>rs.forEach(r=>{const w=r.active||r.waiting||r.installing;if(w&&new URL(w.scriptURL).searchParams.get("pezeshket_app")==="worker"){r.unregister();caches.keys().then(ks=>ks.filter(k=>k.startsWith("pezeshket-app-")).forEach(k=>caches.delete(k)));}}));}</script>';
}, 20 );

// منو برای مهمان هم باید بدون انتظار برای اولین کلیک آماده باشد.
add_filter( 'script_loader_tag', static function ( $tag, $handle ) {
    if ( ! in_array( $handle, array( 'pezeshket-app-experience', 'pza-chat' ), true ) ) {
        return $tag;
    }
    return str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" ', $tag );
}, 20, 2 );

add_filter( 'wp_inline_script_attributes', static function ( $attributes ) {
    if ( in_array( $attributes['id'] ?? '', array( 'pezeshket-app-experience-js-before', 'pza-chat-js-extra' ), true ) ) {
        $attributes['data-no-optimize'] = '1';
        $attributes['data-no-defer'] = '1';
        $attributes['data-cfasync'] = 'false';
    }
    return $attributes;
} );
