<?php
defined( 'ABSPATH' ) || exit;

// منطق و اطلاعات در افزونه می‌ماند؛ این فایل فقط ظاهر قالب پزشکت را وصل می‌کند.
function pezeshket_assistant_skin_assets() {
    if ( is_admin() || ! apply_filters( 'pezeshket_assistant_skin_enabled', true ) || ! wp_style_is( 'pza-chat', 'enqueued' ) || pezeshket_is_elementor_preview() ) {
        return;
    }
    foreach ( array( 'pza-chat', 'pza-refine', 'pza-premium', 'pza-luxury', 'pza-experience-312', 'pza-experience-313', 'pza-experience-314' ) as $handle ) {
        wp_dequeue_style( $handle );
    }
    wp_enqueue_style( 'pezeshket-assistant-skin', get_theme_file_uri( 'assets/app/assistant.css' ), array( 'pezeshket-site-shell' ), (string) filemtime( get_theme_file_path( 'assets/app/assistant.css' ) ) );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_assistant_skin_assets', 130 );

// تصویر سه‌بعدی سنگین در این پوسته با همان نشان سبک هدر جایگزین می‌شود.
add_filter( 'plugins_url', static function ( $url, $path, $plugin ) {
    if ( ! is_admin() && 'assets/medical-heart-3d.png' === $path && 'pezeshket-assistant.php' === basename( $plugin )
        && ( wp_style_is( 'pezeshket-assistant-skin', 'enqueued' ) || wp_style_is( 'pezeshket-assistant-skin', 'done' ) ) ) {
        return get_theme_file_uri( 'assets/images/pezeshket-logo.svg' );
    }
    return $url;
}, 10, 3 );
