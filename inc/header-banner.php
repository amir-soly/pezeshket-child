<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_header_banner_defaults() {
    return array(
        'weekend' => array(
            'label' => 'مشاوره آنلاین با پزشک و روانشناس',
            'url' => 'https://web.pezeshket.com/app/advisers?custom=site-top-banner-pc',
            'mobile_url' => 'https://web.pezeshket.com/app/advisers?custom=site-top-banner',
            'mobile_size' => array( 975, 125 ),
            'background' => '#bce6ff',
        ),
        'veterinary' => array(
            'label' => 'مشاوره دامپزشکی با بیمه تکمیلی',
            'url' => 'https://web.pezeshket.com/app/advisers?skill=41&custom=Site-banner-top-dampezeshki',
            'mobile_url' => '',
            'mobile_size' => array( 975, 125 ),
            'background' => '#181b42',
        ),
        'night' => array(
            'label' => 'شیفت شب پزشکان و روانشناسان از ۱۲ شب تا ۸ صبح',
            'url' => 'https://web.pezeshket.com/app/advisers?custom=site-top-banner-pc-shab',
            'mobile_url' => 'https://web.pezeshket.com/app/advisers?custom=site-top-banner-shab',
            'mobile_size' => array( 780, 100 ),
            'background' => '#282a50',
        ),
    );
}

function pezeshket_header_banner_attachment( $id ) {
    $image = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
    if ( ! $image ) {
        return null;
    }

    list( $url, $width, $height ) = $image;
    return array( $url, $width, $height, wp_get_attachment_image_srcset( $id, 'full' ) ?: $url );
}

function pezeshket_header_banner_slides() {
    return pezeshket_slider_slides( 'header' );
}
