<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_enqueue_preview_assets() {
    if ( ! is_page_template( 'templates/custom-page.php' ) ) {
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
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_preview_assets' );

function pezeshket_is_unused_preview_asset( $src ) {
    $path = (string) wp_parse_url( $src, PHP_URL_PATH );

    if ( preg_match( '~/(?:plugins/(?:elementor|elementor-pro|bdthemes-element-pack(?:-lite)?|element-pack(?:-lite)?|rate-my-post)|uploads/elementor)/~i', $path ) ) {
        return true;
    }

    return (bool) preg_match(
        '~/(?:bdt-uikit(?:\.rtl)?(?:\.min)?|ep-helper(?:\.rtl)?(?:\.min)?|slick(?:-theme)?(?:\.min)?|pezeshket-slider(?:\.min)?|rate-my-post(?:\.min)?)\.(?:css|js)$~i',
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
