<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_footer_menus() {
    return array(
        'footer-medical' => 'مشاوره پزشکی',
        'footer-services' => 'سایر خدمات',
        'footer-guide' => 'راهنمای کاربران',
        'footer-links' => 'لینک‌های مفید',
        'footer-social' => 'شبکه‌های اجتماعی',
    );
}

function pezeshket_register_footer_menus() {
    register_nav_menus( pezeshket_footer_menus() );
}
add_action( 'after_setup_theme', 'pezeshket_register_footer_menus' );

function pezeshket_footer_badges() {
    return array(
        array( 'Frame-9126.png', 'اینماد', 'https://trustseal.enamad.ir/?id=139648&Code=AOK28ceKFvbEsgh7uUAp' ),
        array( 'Frame-9129.png', 'گواهی پزشکت', '' ),
        array( 'Frame-9128-1.png', 'اتحادیه کسب‌وکارهای مجازی', 'https://ecunion.ir/verify/pezeshket.com?token=824635461bd8151a9a55' ),
        array( 'Frame-9130.png', 'گواهی پزشکت', '' ),
        array( 'Frame-9131-1.png', 'گواهی پزشکت', '' ),
        array( 'Frame-9132-1.png', 'گواهی پزشکت', '' ),
        array( '', '', '' ),
    );
}

function pezeshket_footer_settings() {
    return array(
        'description' => array( 'معرفی کوتاه', 'ارائه‌دهنده انواع خدمات مشاوره آنلاین، تلفنی و متنی پزشکی', 'sanitize_text_field', 'text' ),
        'phone' => array( 'تلفن پشتیبانی', '02191002055', 'sanitize_text_field', 'tel' ),
        'email' => array( 'ایمیل', 'info@pezeshket.com', 'sanitize_email', 'email' ),
        'app_url' => array( 'لینک اپلیکیشن دسکتاپ', 'https://web.pezeshket.com/app/?custom=Site-Footer-DL', 'esc_url_raw', 'url' ),
        'app_mobile_url' => array( 'لینک اپلیکیشن موبایل', 'https://web.pezeshket.com/app/?custom=Site-TFooter-DL', 'esc_url_raw', 'url' ),
        'copyright' => array( 'متن حقوق سایت', 'کلیه حقوق مادی و معنوی سایت پزشکت متعلق به شرکت تدبیر سلامت مرهم است.', 'sanitize_text_field', 'text' ),
    );
}

function pezeshket_customize_footer( $customizer ) {
    $section = 'pezeshket_footer';
    $customizer->add_section( $section, array( 'title' => 'فوتر پزشکت' ) );

    foreach ( pezeshket_footer_settings() as $key => list( $label, $default, $sanitize, $type ) ) {
        $setting = $section . '_' . $key;
        $customizer->add_setting( $setting, array( 'default' => $default, 'sanitize_callback' => $sanitize ) );
        $customizer->add_control( $setting, array( 'label' => $label, 'section' => $section, 'type' => $type ) );
    }

    $images = array( 'app_image' => 'تصویر دانلود اپلیکیشن', 'app_mobile_image' => 'تصویر دانلود اپلیکیشن موبایل' );

    foreach ( pezeshket_footer_badges() as $index => list( $file, $name, $url ) ) {
        $key = 'badge_' . $index;
        $images[ $key ] = 'تصویر گواهی ' . ( $index + 1 );
        $setting = $section . '_' . $key . '_url';
        $customizer->add_setting( $setting, array( 'default' => $url, 'sanitize_callback' => 'esc_url_raw' ) );
        $customizer->add_control( $setting, array( 'label' => 'لینک گواهی ' . ( $index + 1 ), 'section' => $section, 'type' => 'url' ) );
    }

    foreach ( $images as $key => $label ) {
        $setting = $section . '_' . $key;
        $customizer->add_setting( $setting, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
        $customizer->add_control( new WP_Customize_Media_Control( $customizer, $setting, array(
            'label' => $label,
            'section' => $section,
            'mime_type' => 'image',
        ) ) );
    }
}
add_action( 'customize_register', 'pezeshket_customize_footer' );
