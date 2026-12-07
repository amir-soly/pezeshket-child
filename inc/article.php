<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_uses_article_template() {
    return is_singular( 'post' )
        && 'templates/article.php' === get_page_template_slug( get_queried_object_id() )
        && ! pezeshket_is_elementor_preview();
}

function pezeshket_use_article_template( $template ) {
    // A selected post template takes precedence over the Theme Builder wrapper.
    return pezeshket_uses_article_template() ? get_theme_file_path( 'templates/article.php' ) : $template;
}
add_filter( 'template_include', 'pezeshket_use_article_template', 100 );

function pezeshket_enqueue_article_assets() {
    if ( ! pezeshket_uses_article_template() ) {
        return;
    }

    $style = 'assets/css/article.css';
    $script = 'assets/js/article.js';

    wp_enqueue_style( 'pezeshket-article', get_theme_file_uri( $style ), array( 'pezeshket-site-shell' ), (string) filemtime( get_theme_file_path( $style ) ) );
    wp_enqueue_script( 'pezeshket-article', get_theme_file_uri( $script ), array(), (string) filemtime( get_theme_file_path( $script ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_article_assets' );

function pezeshket_article_comment_form( $defaults ) {
    if ( pezeshket_uses_article_template() ) {
        $defaults['title_reply'] = 'دیدگاه یا پرسشتان را مطرح کنید';
        $defaults['label_submit'] = 'ارسال دیدگاه';
    }

    return $defaults;
}
add_filter( 'comment_form_defaults', 'pezeshket_article_comment_form' );

function pezeshket_article_reading_time( $post ) {
    $text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
    $words = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
    return number_format_i18n( max( 1, (int) ceil( count( $words ?: array() ) / 200 ) ) );
}
