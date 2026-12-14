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
    if ( is_embed() || is_feed() || pezeshket_is_elementor_preview() ) {
        return;
    }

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

    if ( count( pezeshket_header_banner_slides() ) > 1 || 'homepage' === pezeshket_page_asset_key() || 'magazine' === pezeshket_magazine_view() || pezeshket_uses_article_template() ) {
        $carousel = 'assets/js/carousel.js';
        wp_enqueue_script(
            'pezeshket-carousel',
            get_theme_file_uri( $carousel ),
            array(),
            (string) filemtime( get_theme_file_path( $carousel ) ),
            array( 'in_footer' => true, 'strategy' => 'defer' )
        );
    }

    // Let the search shortcode register its styles before WordPress prints the head.
    pezeshket_header_search_html();
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_shell_assets' );

function pezeshket_page_asset_key() {
    if ( pezeshket_magazine_view() ) {
        return 'magazine';
    }
    if ( ! is_page() ) {
        return '';
    }

    $template = get_page_template_slug( get_queried_object_id() );

    if ( ( is_front_page() || 'templates/homepage.php' === $template ) && ! pezeshket_is_elementor_preview() ) {
        return 'homepage';
    }

    return 'templates/custom-page.php' === $template ? 'preview' : '';
}

function pezeshket_use_homepage_template( $template ) {
    if ( 'homepage' !== pezeshket_page_asset_key() ) {
        return $template;
    }

    return get_theme_file_path( 'templates/homepage.php' );
}
add_filter( 'template_include', 'pezeshket_use_homepage_template', 100 );

function pezeshket_enqueue_page_assets() {
    $bundles = array(
        'homepage' => array( 'homepage' ),
    );

    foreach ( $bundles[ pezeshket_page_asset_key() ] ?? array() as $name ) {
        $style = "assets/css/{$name}.css";

        wp_enqueue_style(
            "pezeshket-{$name}",
            get_theme_file_uri( $style ),
            array( 'pezeshket-site-shell' ),
            (string) filemtime( get_theme_file_path( $style ) )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_page_assets' );

function pezeshket_is_unused_home_asset( $handle, $src ) {
    if ( in_array( $handle, array(
        'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer', 'hello-theme-frontend',
        'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles',
        'swiper', 'swiper-core', 'e-swiper', 'e-animations', 'eicons',
    ), true ) || preg_match( '~^(?:elementor(?:[-_]|$)|eicons[-_]|wp-block-)~i', $handle ) ) {
        return true;
    }

    return pezeshket_is_unused_preview_asset( $src )
        || (bool) preg_match( '~/themes/hello-elementor/|/plugins/(?:elementor[^/]*|essential-addons-for-elementor[^/]*|premium-addons-for-elementor[^/]*|jet-elements[^/]*)/|/uploads/elementor/~i', (string) wp_parse_url( $src, PHP_URL_PATH ) );
}

function pezeshket_prepare_native_home() {
    if ( ! in_array( pezeshket_page_asset_key(), array( 'homepage', 'magazine' ), true ) ) {
        return;
    }

    if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->frontend ) ) {
        // A saved Elementor layout can still enqueue its CSS before the native template runs.
        remove_action( 'template_redirect', array( \Elementor\Plugin::$instance->frontend, 'init' ) );
    }

    add_filter( 'elementor/frontend/print_google_fonts', '__return_false', PHP_INT_MAX );
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
}
add_action( 'template_redirect', 'pezeshket_prepare_native_home', 0 );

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

function pezeshket_trim_page_assets() {
    $page = pezeshket_page_asset_key();

    if ( '' === $page ) {
        return;
    }

    foreach ( array( wp_styles(), wp_scripts() ) as $assets ) {
        foreach ( $assets->queue as $handle ) {
            $asset = $assets->registered[ $handle ] ?? null;

            if ( ! $asset ) {
                continue;
            }

            $remove = in_array( $page, array( 'homepage', 'magazine' ), true )
                ? pezeshket_is_unused_home_asset( $handle, $asset->src )
                : ( $asset->src && pezeshket_is_unused_preview_asset( $asset->src ) );

            if ( $remove ) {
                $assets->dequeue( $handle );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'pezeshket_trim_page_assets', PHP_INT_MAX );
add_action( 'wp_print_styles', 'pezeshket_trim_page_assets', PHP_INT_MAX );
add_action( 'wp_print_scripts', 'pezeshket_trim_page_assets', PHP_INT_MAX );
add_action( 'wp_print_footer_scripts', 'pezeshket_trim_page_assets', 9 );

function pezeshket_skip_unused_page_asset_tag( $tag, $handle, $src ) {
    // WordPress can pull a dequeued file back in as a dependency.
    $page = pezeshket_page_asset_key();

    if ( ( in_array( $page, array( 'homepage', 'magazine' ), true ) && pezeshket_is_unused_home_asset( $handle, $src ) )
        || ( 'preview' === $page && pezeshket_is_unused_preview_asset( $src ) ) ) {
        return '';
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'pezeshket_skip_unused_page_asset_tag', PHP_INT_MAX, 3 );
add_filter( 'style_loader_tag', 'pezeshket_skip_unused_page_asset_tag', PHP_INT_MAX, 3 );
