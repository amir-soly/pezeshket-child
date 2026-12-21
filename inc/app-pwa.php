<?php
defined( 'ABSPATH' ) || exit;

// Query endpoints work with plain and pretty permalinks, including subdirectory installs.
function pezeshket_app_endpoint() {
    $route = isset( $_GET['pezeshket_app'] ) ? sanitize_key( wp_unslash( $_GET['pezeshket_app'] ) ) : '';
    if ( ! in_array( $route, array( 'manifest', 'worker', 'offline' ), true ) ) {
        return;
    }
    $o = pezeshket_app_options();
    do_action( 'litespeed_control_set_nocache', 'Pezeshket PWA endpoint' );
    nocache_headers();
    header( 'X-Content-Type-Options: nosniff' );
    if ( 'worker' === $route ) {
        header( 'Content-Type: application/javascript; charset=utf-8' );
        header( 'Service-Worker-Allowed: ' . trailingslashit( wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/' ) );
        $version = wp_get_theme()->get( 'Version' ) . '-' . $o['cache_version'] . '-' . get_option( 'pezeshket_cache_revision', '' );
        echo 'self.pezeshketWorker=' . wp_json_encode( array(
            'enabled' => (bool) $o['pwa_enabled'],
            'cache' => 'pezeshket-app-' . substr( hash( 'sha256', home_url( '/' ) . $version ), 0, 16 ),
            'prefix' => 'pezeshket-app-',
            'offline' => pezeshket_cache_url( add_query_arg( 'pezeshket_app', 'offline', home_url( '/' ) ) ),
            'icon' => pezeshket_app_icon_url( 192 ),
            'badge' => pezeshket_app_icon_url( 192 ),
            'assets' => array(
                pezeshket_cache_url( get_theme_file_uri( 'assets/app/offline.css' ) ),
                pezeshket_cache_url( get_theme_file_uri( 'assets/app/offline.js' ) ),
                pezeshket_app_icon_url( 192 ),
                pezeshket_app_icon_url( 512 ),
                pezeshket_app_icon_url( 180 ),
                get_theme_file_uri( 'assets/fonts/IRANSansWeb.woff2' ),
                pezeshket_cache_url( add_query_arg( 'ver', filemtime( get_theme_file_path( 'assets/app/experience.css' ) ), get_theme_file_uri( 'assets/app/experience.css' ) ) ),
                pezeshket_cache_url( add_query_arg( 'ver', filemtime( get_theme_file_path( 'assets/app/experience.js' ) ), get_theme_file_uri( 'assets/app/experience.js' ) ) ),
            ),
        ), JSON_UNESCAPED_SLASHES ) . ';' . "\n";
        readfile( get_theme_file_path( 'assets/app/worker.js' ) );
        exit;
    }
    if ( ! $o['pwa_enabled'] ) {
        status_header( 404 );
        exit;
    }
    if ( 'manifest' === $route ) {
        header( 'Content-Type: application/manifest+json; charset=utf-8' );
        echo wp_json_encode( array(
            'id' => home_url( '/' ), 'name' => $o['app_name'], 'short_name' => $o['short_name'],
            'description' => $o['description'], 'lang' => 'fa', 'dir' => 'rtl',
            'start_url' => home_url( $o['start_path'] ), 'scope' => trailingslashit( home_url( '/' ) ),
            'display' => 'standalone', 'theme_color' => $o['theme_color'], 'background_color' => $o['launch_enabled'] ? $o['launch_color'] : $o['background_color'],
            'icons' => array(
                array( 'src' => pezeshket_app_icon_url( 192 ), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any' ),
                array( 'src' => pezeshket_app_icon_url( 512 ), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any' ),
                array( 'src' => pezeshket_cache_url( add_query_arg( 'ver', wp_get_theme()->get( 'Version' ), get_theme_file_uri( 'assets/app/icon-maskable.png' ) ) ), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable' ),
            ),
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
        exit;
    }
    header( 'Content-Type: text/html; charset=utf-8' );
    ?>
    <!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title><?php echo esc_html( $o['app_name'] ); ?> — اتصال اینترنت</title>
    <link rel="stylesheet" href="<?php echo esc_url( pezeshket_cache_url( get_theme_file_uri( 'assets/app/offline.css' ) ) ); ?>">
    <main>
        <img src="<?php echo esc_url( pezeshket_app_icon_url( 192 ) ); ?>" width="96" height="96" alt="پزشکت">
        <?php echo pezeshket_app_icon( 'offline' ); ?>
        <h1>اتصال اینترنت برقرار نیست</h1>
        <p><?php echo esc_html( $o['offline_message'] ); ?></p>
        <button type="button" id="retry">تلاش مجدد</button>
    </main>
    <script src="<?php echo esc_url( pezeshket_cache_url( get_theme_file_uri( 'assets/app/offline.js' ) ) ); ?>" defer></script>
    </html>
    <?php
    exit;
}
add_action( 'template_redirect', 'pezeshket_app_endpoint', -10 );
