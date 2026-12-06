<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_is_elementor_preview() {
    $post_id = get_queried_object_id();

    return $post_id && isset( $_GET['elementor-preview'] ) && current_user_can( 'edit_post', $post_id );
}

function pezeshket_header_search_html() {
    static $search;
    if ( null === $search ) {
        $search = shortcode_exists( 'pezeshket_advanced_search' )
            ? trim( do_shortcode( '[pezeshket_advanced_search]' ) )
            : '';
    }

    return $search;
}

function pezeshket_render_site_header() {
    if ( pezeshket_is_elementor_preview() ) {
        return;
    }

    $search = pezeshket_header_search_html();
    get_template_part( 'template-parts/header/site-header', null, array(
        'search' => $search,
        'native_search' => '' === $search,
    ) );
}
add_action( 'elementor/page_templates/canvas/before_content', 'pezeshket_render_site_header' );

function pezeshket_render_site_footer() {
    if ( ! pezeshket_is_elementor_preview() ) {
        get_template_part( 'template-parts/footer/site-footer' );
    }
}
add_action( 'elementor/page_templates/canvas/after_content', 'pezeshket_render_site_footer' );
