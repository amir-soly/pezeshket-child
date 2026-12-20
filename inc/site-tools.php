<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_link_popup_settings() {
    return wp_parse_args( get_option( 'pezeshket_link_popup', array() ), array( 'enabled' => false, 'url' => '' ) );
}

function pezeshket_sanitize_link_popup( $input ) {
    $input = is_array( $input ) ? $input : array();
    $url = esc_url_raw( is_string( $input['url'] ?? null ) ? $input['url'] : '', array( 'http', 'https' ) );
    if ( ! in_array( wp_parse_url( $url, PHP_URL_SCHEME ), array( 'http', 'https' ), true ) || ! wp_parse_url( $url, PHP_URL_HOST ) ) {
        $url = '';
    }
    if ( ! $url && ( ! empty( $input['enabled'] ) || ! empty( $input['url'] ) ) ) {
        add_settings_error( 'pezeshket_link_popup', 'invalid_url', 'یک آدرس کامل با https:// یا http:// وارد کنید.' );
    }
    return array( 'enabled' => (bool) $url && ! empty( $input['enabled'] ), 'url' => $url );
}

add_action( 'admin_init', static function () {
    register_setting( 'pezeshket_link_popup', 'pezeshket_link_popup', array( 'sanitize_callback' => 'pezeshket_sanitize_link_popup' ) );
} );

add_action( 'admin_menu', static function () {
    add_theme_page( 'ابزارهای سایت پزشکت', 'ابزارهای سایت پزشکت', 'manage_options', 'pezeshket-site-tools', 'pezeshket_site_tools_page' );
} );

function pezeshket_site_tools_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $popup = pezeshket_link_popup_settings();
    $cache_result = isset( $_GET['pezeshket_cache'] ) && is_string( $_GET['pezeshket_cache'] )
        ? sanitize_key( wp_unslash( $_GET['pezeshket_cache'] ) ) : '';
    ?>
    <div class="wrap" dir="rtl">
        <h1>ابزارهای سایت پزشکت</h1>
        <?php settings_errors( 'pezeshket_link_popup' ); ?>
        <?php if ( in_array( $cache_result, array( 'done', 'object_failed' ), true ) ) : ?>
            <div class="notice <?php echo 'done' === $cache_result ? 'notice-success' : 'notice-warning'; ?>"><p>
                نسخه کش فایل‌های قالب و وب‌اپ تازه شد.
                <?php if ( 'object_failed' === $cache_result ) : ?> پاک‌سازی کش آبجکت وردپرس موفق نبود.<?php endif; ?>
            </p></div>
        <?php endif; ?>
        <?php if ( 'failed' === $cache_result ) : ?>
            <div class="notice notice-error"><p>نسخه تازه کش ذخیره نشد. دوباره تلاش کنید.</p></div>
        <?php endif; ?>
        <h2>پاپ‌آپ لینک</h2>
        <p>با اولین کلیک معمولی کاربر روی محتوای صفحه، لینک در تب یا پنجره جدید باز می‌شود. برای هر لینک، حداکثر یک بار در ساعت در هر مرورگر تلاش می‌شود. مرورگر ممکن است بازشدن پنجره را مسدود کند.</p>
        <form action="options.php" method="post">
            <?php settings_fields( 'pezeshket_link_popup' ); ?>
            <p><label>آدرس لینک <input type="url" name="pezeshket_link_popup[url]" class="regular-text" dir="ltr" placeholder="https://example.com/" value="<?php echo esc_attr( $popup['url'] ); ?>"></label></p>
            <p><label><input type="checkbox" name="pezeshket_link_popup[enabled]" value="1" <?php checked( $popup['enabled'] ); ?>> فعال‌سازی پاپ‌آپ لینک</label></p>
            <?php submit_button( 'ذخیره تنظیمات پاپ‌آپ' ); ?>
        </form>
        <hr>
        <h2>پاک‌سازی دستی کش</h2>
        <p>نسخه فایل‌های قالب و کش آفلاین وب‌اپ را تازه می‌کند. در سایت تک‌سایته، کش آبجکت وردپرس هم در صورت فعال بودن پاک می‌شود.</p>
        <p>اگر صفحه هنوز قدیمی است، کش صفحه را از پنل هاست یا CDN پاک کنید. پس از آماده‌شدن نسخه تازه وب‌اپ، دکمه به‌روزرسانی را در مرورگر بزنید.</p>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="pezeshket_refresh_cache">
            <?php wp_nonce_field( 'pezeshket_refresh_cache' ); ?>
            <?php submit_button( 'پاک‌سازی کش', 'secondary', 'submit', false ); ?>
        </form>
    </div>
    <?php
}

add_action( 'admin_post_pezeshket_refresh_cache', static function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'دسترسی ندارید.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'pezeshket_refresh_cache' );
    $result = update_option( 'pezeshket_cache_revision', wp_generate_uuid4(), false ) ? 'done' : 'failed';
    if ( 'done' === $result && ! is_multisite() && wp_using_ext_object_cache() && ! wp_cache_flush() ) {
        $result = 'object_failed';
    }
    wp_safe_redirect( add_query_arg( array( 'page' => 'pezeshket-site-tools', 'pezeshket_cache' => $result ), admin_url( 'themes.php' ) ) );
    exit;
} );

function pezeshket_cache_url( $url ) {
    $revision = get_option( 'pezeshket_cache_revision', '' );
    return $revision ? add_query_arg( 'pz_cache', $revision, $url ) : $url;
}

function pezeshket_version_theme_asset( $url, $handle ) {
    if ( str_starts_with( $handle, 'pezeshket-' ) ) {
        return pezeshket_cache_url( $url );
    }
    return $url;
}
add_filter( 'script_loader_src', 'pezeshket_version_theme_asset', 10, 2 );
add_filter( 'style_loader_src', 'pezeshket_version_theme_asset', 10, 2 );

add_action( 'wp_enqueue_scripts', static function () {
    $popup = pezeshket_link_popup_settings();
    if ( ! $popup['enabled'] || ! $popup['url'] || is_feed() || is_embed() || is_preview()
        || pezeshket_is_elementor_preview()
        || ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_account_page() ) ) ) {
        return;
    }

    $asset = 'assets/js/link-popup.js';
    wp_enqueue_script( 'pezeshket-link-popup', get_theme_file_uri( $asset ), array(), wp_get_theme()->get( 'Version' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
    $config = array( 'url' => $popup['url'], 'cookie' => 'pz_link_' . substr( md5( $popup['url'] ), 0, 12 ) );
    wp_add_inline_script( 'pezeshket-link-popup', 'window.pezeshketLinkPopup = ' . wp_json_encode( $config, JSON_HEX_TAG ) . ';', 'before' );
} );
