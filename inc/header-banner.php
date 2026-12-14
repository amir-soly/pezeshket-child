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
    static $slides;
    if ( null !== $slides ) {
        return $slides;
    }

    $slides = array();
    if ( ! get_theme_mod( 'pezeshket_header_banner_enabled', true ) ) {
        return $slides;
    }

    foreach ( pezeshket_header_banner_defaults() as $key => $defaults ) {
        $setting = 'pezeshket_header_banner_' . $key . '_';
        if ( ! get_theme_mod( $setting . 'enabled', true ) ) {
            continue;
        }

        $desktop = pezeshket_header_banner_attachment( (int) get_theme_mod( $setting . 'desktop' ) );
        $mobile = pezeshket_header_banner_attachment( (int) get_theme_mod( $setting . 'mobile' ) );
        if ( ! $desktop ) {
            $url = get_theme_file_uri( 'assets/images/header/' . $key . '.webp' );
            $small = get_theme_file_uri( 'assets/images/header/' . $key . '-1440.webp' );
            $desktop = array( $url, 2560, 100, $small . ' 1440w, ' . $url . ' 2560w' );

            if ( ! $mobile ) {
                $mobile_url = get_theme_file_uri( 'assets/images/header/' . $key . '-mobile.webp' );
                list( $width, $height ) = $defaults['mobile_size'];
                $small_mobile = get_theme_file_uri( 'assets/images/header/' . $key . '-mobile-740.webp' );
                $mobile = array( $mobile_url, $width, $height, $small_mobile . ' 740w, ' . $mobile_url . ' ' . $width . 'w' );
            }
        }

        $slides[] = array(
            'desktop' => $desktop,
            'mobile' => $mobile,
            'label' => get_theme_mod( $setting . 'label', $defaults['label'] ) ?: $defaults['label'],
            'url' => get_theme_mod( $setting . 'url', $defaults['url'] ),
            'mobile_url' => get_theme_mod( $setting . 'mobile_url', $defaults['mobile_url'] ),
            'background' => $defaults['background'],
        );
    }

    return $slides;
}

function pezeshket_customize_header_banner( $customizer ) {
    $section = 'pezeshket_header_banner';
    $customizer->add_section( $section, array(
        'title' => 'بنر بالای هدر پزشکت',
        'description' => 'اسلایدهای فعال در همهٔ صفحات نمایش داده می‌شوند. اندازهٔ تصاویر نمونه برای دسکتاپ ۲۵۶۰×۱۰۰ و برای موبایل ۹۷۵×۱۲۵ پیکسل است.',
    ) );

    $customizer->add_setting( $section . '_enabled', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
    $customizer->add_control( $section . '_enabled', array(
        'section' => $section,
        'label' => 'نمایش بنر بالای هدر',
        'type' => 'checkbox',
    ) );

    foreach ( pezeshket_header_banner_defaults() as $key => $defaults ) {
        $setting = $section . '_' . $key . '_';
        $label = $defaults['label'];

        $customizer->add_setting( $setting . 'enabled', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
        $customizer->add_control( $setting . 'enabled', array( 'section' => $section, 'label' => 'نمایش اسلاید «' . $label . '»', 'type' => 'checkbox' ) );

        foreach ( array( 'desktop' => 'تصویر دسکتاپ', 'mobile' => 'تصویر موبایل' ) as $device => $name ) {
            $customizer->add_setting( $setting . $device, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
            $customizer->add_control( new WP_Customize_Media_Control( $customizer, $setting . $device, array(
                'section' => $section,
                'label' => $name . ' — ' . $label,
                'mime_type' => 'image',
            ) ) );
        }

        foreach ( array(
            'label' => array( 'متن جایگزین تصویر', 'text', 'sanitize_text_field' ),
            'url' => array( 'لینک دسکتاپ', 'url', 'esc_url_raw' ),
            'mobile_url' => array( 'لینک موبایل', 'url', 'esc_url_raw' ),
        ) as $field => list( $name, $type, $sanitize ) ) {
            $customizer->add_setting( $setting . $field, array( 'default' => $defaults[ $field ], 'sanitize_callback' => $sanitize ) );
            $customizer->add_control( $setting . $field, array( 'section' => $section, 'label' => $name . ' — ' . $label, 'type' => $type ) );
        }
    }
}
add_action( 'customize_register', 'pezeshket_customize_header_banner' );
