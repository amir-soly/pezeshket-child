<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_font_url( $filename, $upload_folders = array( '/pezeshket-fonts/' ) ) {
    $asset = 'assets/fonts/' . $filename;
    if ( is_readable( get_theme_file_path( $asset ) ) ) {
        return get_theme_file_uri( $asset );
    }

    $uploads = wp_get_upload_dir();
    foreach ( $upload_folders as $directory ) {
        $path = $directory . $filename;
        if ( is_readable( $uploads['basedir'] . $path ) ) {
            return $uploads['baseurl'] . $path;
        }
    }

    return '';
}

function pezeshket_enqueue_typography() {
    if ( ! pezeshket_font_url( 'IRANSansWeb.woff2' ) ) {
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
        $url = pezeshket_font_url( $filename );
        if ( ! $url ) {
            continue;
        }

        $css .= sprintf(
            '@font-face{font-family:PezeshketIRANSans;src:url(%s) format("woff2");font-weight:%d;font-style:normal;font-display:swap;}',
            wp_json_encode( esc_url_raw( $url ), JSON_UNESCAPED_SLASHES ),
            $weight
        );
    }

    $css .= '
        body {
            --pezeshket-font-family: PezeshketIRANSans, Tahoma, sans-serif;
        }
        :is(.pezeshket-header, .pezeshket-footer, .pezeshket-home, .pezeshket-article, .pezeshket-magazine, .pezeshket-consultation, .page-template-custom-page #main-content)
        :is(h1, h2, h3, h4, h5, h6, button, input, select, textarea) {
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
        return '' !== pezeshket_font_url( 'IRANSansWeb.woff2' );
    }

    return (bool) preg_match(
        '~/(?:bdt-uikit(?:\.rtl)?(?:\.min)?|ep-helper(?:\.rtl)?(?:\.min)?|slick(?:-theme)?(?:\.min)?|pezeshket-slider(?:\.min)?|rate-my-post(?:\.min)?|qa-accordion(?:\.min)?|instant_click(?:\.min)?)\.(?:css|js)$~i',
        $path
    );
}

function pezeshket_home_preloads( $resources ) {
    if ( 'homepage' !== pezeshket_page_asset_key() ) {
        return $resources;
    }

    $bold = pezeshket_font_url( 'IRANSansWeb_Bold.woff2' );
    if ( $bold ) {
        $resources[] = array( 'href' => $bold, 'as' => 'font', 'type' => 'font/woff2', 'crossorigin' => 'anonymous' );
    }

    // On desktop the first campaign is visible at the bottom of the initial viewport.
    $resources[] = array(
        'href' => get_theme_file_uri( 'assets/images/home/campaign-compact.webp' ),
        'as' => 'image',
        'type' => 'image/webp',
        'media' => '(min-width: 1025px) and (min-height: 880px)',
        'fetchpriority' => 'high',
    );

    return $resources;
}
add_filter( 'wp_preload_resources', 'pezeshket_home_preloads' );

function pezeshket_optimize_home_plugin_assets() {
    if ( 'homepage' !== pezeshket_page_asset_key() ) {
        return;
    }

    // The doctor archive filters have no markup on the native homepage.
    wp_dequeue_style( 'pezcat-front-style' );
    wp_dequeue_script( 'pezcat-front-script' );

    // Let WordPress keep the ordering for any scripts that depend on these.
    wp_script_add_data( 'pza-chat', 'strategy', 'defer' );
    wp_script_add_data( 'imagesloaded', 'strategy', 'defer' );
    wp_script_add_data( 'wp-sentry-browser-bundle', 'strategy', 'defer' );
    wp_script_add_data( 'wp-sentry-browser', 'strategy', 'defer' );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_optimize_home_plugin_assets', PHP_INT_MAX - 1 );

function pezeshket_litespeed_script_exclusions( $exclusions ) {
    // Keep inline configuration and locale data in order with the scripts that need them.
    return array_merge( $exclusions, array(
        'var rmp_frontend',
        'window.pezeshketApp=',
        '/assets/app/experience.js',
        'var PZA_CONFIG',
        '/pezeshket-assistant/assets/chat.js',
        '/rate-my-post/public/js/rate-my-post.min.js',
        '/wp-includes/js/dist/hooks.min.js',
        '/wp-includes/js/dist/i18n.min.js',
        'wp.i18n.setLocaleData',
    ) );
}
add_filter( 'litespeed_optm_js_defer_exc', 'pezeshket_litespeed_script_exclusions' );
add_filter( 'litespeed_optm_gm_js_exc', 'pezeshket_litespeed_script_exclusions' );
add_filter( 'litespeed_optimize_js_excludes', 'pezeshket_litespeed_script_exclusions' );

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
