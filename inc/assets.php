<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_enqueue_typography() {
    $uploads = wp_get_upload_dir();
    $directory = '/pezeshket-fonts/';

    if ( ! is_readable( $uploads['basedir'] . $directory . 'IRANSansWeb.woff2' ) ) {
        return;
    }

    $weights = array(
        200 => 'IRANSansWeb_UltraLight.woff2',
        300 => 'IRANSansWeb_Light.woff2',
        400 => 'IRANSansWeb.woff2',
        500 => 'IRANSansWeb_Medium.woff2',
        700 => 'IRANSansWeb_Bold.woff2',
        900 => 'IRANSansWeb_Black.woff2',
    );
    $css = '';

    foreach ( $weights as $weight => $filename ) {
        if ( ! is_readable( $uploads['basedir'] . $directory . $filename ) ) {
            continue;
        }

        $url = esc_url_raw( $uploads['baseurl'] . $directory . $filename );
        $css .= sprintf(
            '@font-face{font-family:PezeshketIRANSans;src:url(%s) format("woff2");font-weight:%d;font-style:normal;font-display:swap;}',
            wp_json_encode( $url, JSON_UNESCAPED_SLASHES ),
            $weight
        );
    }

    $css .= '
        body {
            --pezeshket-font-family: PezeshketIRANSans, Tahoma, sans-serif;
        }
        body,
        body[class*="elementor-kit-"],
        .pezeshket-header,
        .pezeshket-header dialog {
            font-family: var(--pezeshket-font-family);
        }
        body[class*="elementor-kit-"] {
            --e-global-typography-primary-font-family: PezeshketIRANSans;
            --e-global-typography-secondary-font-family: PezeshketIRANSans;
            --e-global-typography-text-font-family: PezeshketIRANSans;
            --e-global-typography-accent-font-family: PezeshketIRANSans;
        }
        h1, h2, h3, h4, h5, h6, button, input, select, textarea {
            font-family: inherit;
        }
    ';

    wp_register_style( 'pezeshket-typography', false, array(), null );
    wp_enqueue_style( 'pezeshket-typography' );
    wp_add_inline_style( 'pezeshket-typography', $css );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_typography', 100 );

function pezeshket_enqueue_shell_assets() {
    $asset = 'assets/css/site-shell.css';

    wp_enqueue_style(
        'pezeshket-site-shell',
        get_theme_file_uri( $asset ),
        array(),
        (string) filemtime( get_theme_file_path( $asset ) )
    );

    $script = 'assets/js/site-header.js';

    wp_enqueue_script(
        'pezeshket-site-header',
        get_theme_file_uri( $script ),
        array(),
        (string) filemtime( get_theme_file_path( $script ) ),
        array( 'in_footer' => true, 'strategy' => 'defer' )
    );
}

function pezeshket_enqueue_home_assets() {
    if ( ! is_page_template( 'templates/homepage.php' ) ) {
        return;
    }

    $style = 'assets/css/homepage.css';
    $script = 'assets/js/homepage.js';

    wp_enqueue_style(
        'pezeshket-homepage',
        get_theme_file_uri( $style ),
        array( 'pezeshket-site-shell' ),
        (string) filemtime( get_theme_file_path( $style ) )
    );
    wp_enqueue_script(
        'pezeshket-homepage',
        get_theme_file_uri( $script ),
        array(),
        (string) filemtime( get_theme_file_path( $script ) ),
        array( 'in_footer' => true, 'strategy' => 'defer' )
    );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_home_assets' );

function pezeshket_is_unused_preview_asset( $src ) {
    $path = (string) wp_parse_url( $src, PHP_URL_PATH );

    if ( preg_match( '~/(?:plugins/(?:elementor|elementor-pro|bdthemes-element-pack(?:-lite)?|element-pack(?:-lite)?|rate-my-post)|uploads/elementor)/~i', $path ) ) {
        return true;
    }

    if ( preg_match( '~/Vazirmatn-font-face\.css$~i', $path ) ) {
        $uploads = wp_get_upload_dir();
        return is_readable( $uploads['basedir'] . '/pezeshket-fonts/IRANSansWeb.woff2' );
    }

    return (bool) preg_match(
        '~/(?:bdt-uikit(?:\.rtl)?(?:\.min)?|ep-helper(?:\.rtl)?(?:\.min)?|slick(?:-theme)?(?:\.min)?|pezeshket-slider(?:\.min)?|rate-my-post(?:\.min)?|qa-accordion(?:\.min)?|instant_click(?:\.min)?)\.(?:css|js)$~i',
        $path
    );
}

function pezeshket_trim_preview_assets() {
    if ( ! is_page_template( 'templates/custom-page.php' ) ) {
        return;
    }

    foreach ( array( wp_styles(), wp_scripts() ) as $assets ) {
        foreach ( $assets->queue as $handle ) {
            $asset = $assets->registered[ $handle ] ?? null;

            if ( $asset && $asset->src && pezeshket_is_unused_preview_asset( $asset->src ) ) {
                $assets->dequeue( $handle );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'pezeshket_trim_preview_assets', PHP_INT_MAX );
add_action( 'wp_print_footer_scripts', 'pezeshket_trim_preview_assets', 0 );

function pezeshket_skip_unused_preview_asset_tag( $tag, $handle, $src ) {
    // WordPress can pull a dequeued file back in as a dependency.
    if ( is_page_template( 'templates/custom-page.php' ) && pezeshket_is_unused_preview_asset( $src ) ) {
        return '';
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'pezeshket_skip_unused_preview_asset_tag', PHP_INT_MAX, 3 );
add_filter( 'style_loader_tag', 'pezeshket_skip_unused_preview_asset_tag', PHP_INT_MAX, 3 );
