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
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_preview_assets' );
