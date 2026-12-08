<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_article_ad_inserter_active() {
    return defined( 'AD_INSERTER_VERSION' ) || function_exists( 'adinserter' );
}

function pezeshket_article_banner_shortcode( $attributes ) {
    if ( ! pezeshket_uses_article_template() || post_password_required( get_queried_object_id() ) ) {
        return '';
    }

    $attributes = shortcode_atts( array(
        'type' => 'image',
        'id' => 0,
        'href' => '',
        'alt' => '',
    ), $attributes, 'pezeshket_article_banner' );
    $type = sanitize_key( $attributes['type'] );
    $href = esc_url( $attributes['href'] );

    if ( 'image' === $type ) {
        $attachment = absint( $attributes['id'] );
        $alt = sanitize_text_field( $attributes['alt'] );
        if ( '' === $alt && $href ) {
            $alt = sanitize_text_field( get_post_meta( $attachment, '_wp_attachment_image_alt', true ) );
            $alt = '' !== $alt ? $alt : get_the_title( $attachment );
        }
        $image = wp_get_attachment_image( $attachment, 'full', false, ( '' !== $alt ? array( 'alt' => $alt ) : array() ) + array(
            'loading' => 'lazy',
            'sizes' => '(max-width: 390px) calc(100vw - 40px), (max-width: 767px) 350px, (max-width: 1024px) 660px, (max-width: 1300px) 560px, 846px',
        ) );
        if ( ! $image ) {
            return '';
        }

        return '<div class="pezeshket-article__picture-banner">' . ( $href ? '<a href="' . $href . '">' . $image . '</a>' : $image ) . '</div>';
    }

    $position = array(
        'consultation' => 'inline',
        'shop' => 'shop',
        'shop-contact' => 'shop-contact',
        'before-faq' => 'before-faq',
    )[ $type ] ?? '';
    if ( ! $position ) {
        return '';
    }

    $campaign = 'inline' === $position ? pezeshket_article_midwifery_campaign( get_queried_object_id() ) : array();
    if ( 'inline' === $position && $href ) {
        $campaign['inline_url'] = $href;
    }

    ob_start();
    get_template_part( 'template-parts/article/banners', null, compact( 'position', 'campaign' ) );
    return ob_get_clean();
}
add_shortcode( 'pezeshket_article_banner', 'pezeshket_article_banner_shortcode' );
