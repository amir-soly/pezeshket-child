<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_magazine_view() {
    if ( is_embed() || is_feed() || is_preview() || pezeshket_is_elementor_preview() ) {
        return '';
    }
    if ( is_category() ) {
        return 'category';
    }
    return is_home() || is_page( 'magazine' ) ? 'magazine' : '';
}

function pezeshket_magazine_url() {
    $magazine = get_page_by_path( 'magazine' );
    if ( $magazine && 'publish' === $magazine->post_status ) {
        return get_permalink( $magazine );
    }

    $posts_page = (int) get_option( 'page_for_posts' );
    return $posts_page ? get_permalink( $posts_page ) : home_url( '/magazine/' );
}

function pezeshket_magazine_template( $template ) {
    $view = pezeshket_magazine_view();
    if ( 'category' === $view ) {
        return get_theme_file_path( 'templates/magazine-category.php' );
    }
    return 'magazine' === $view ? get_theme_file_path( 'templates/magazine.php' ) : $template;
}
add_filter( 'template_include', 'pezeshket_magazine_template', 110 );

function pezeshket_magazine_assets() {
    $view = pezeshket_magazine_view();
    if ( ! $view ) {
        return;
    }

    $dependencies = array( 'pezeshket-site-shell' );
    if ( 'category' === $view ) {
        pezeshket_enqueue_article_sidebar();
        $dependencies[] = 'pezeshket-article-sidebar';
        pezeshket_article_doctors_html();
    }

    $style = 'assets/css/magazine.css';
    wp_enqueue_style( 'pezeshket-magazine', get_theme_file_uri( $style ), $dependencies, (string) filemtime( get_theme_file_path( $style ) ) );
    pezeshket_enqueue_article_fonts( 'pezeshket-magazine' );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_magazine_assets' );

function pezeshket_magazine_topics() {
    $topics = array();
    foreach ( array(
        'salamat_jesm' => array( 'سلامت جسم', 'physical' ),
        'salamat_ravan' => array( 'سلامت روان', 'mental' ),
        'salamat_jensi' => array( 'سلامت جنسی', 'sexual' ),
        'درمان' => array( 'درمان', 'treatment' ),
        'midwifery' => array( 'زنان و زایمان', 'midwifery' ),
        'دامپزشکی' => array( 'دامپزشکی', 'pet' ),
        'nutrition' => array( 'زندگی سالم', 'nutrition' ),
        'respiratory-problems' => array( 'بیماری‌های تنفسی', 'respiratory' ),
    ) as $slug => list( $label, $icon ) ) {
        $term = get_category_by_slug( $slug );
        if ( $term ) {
            $topics[] = compact( 'term', 'label', 'icon' );
        }
    }
    return $topics;
}

function pezeshket_magazine_spotlight() {
    $slugs = array(
        'گلودرد-در-بارداری', 'خارش-واژن-بعد-از-قاعدگی', 'استروژن-کم-در-زنان',
        'شیاف-اسید-بوریک-برای-واژن', 'لرزش-واژن-چیست؟', 'ectopic-pregnancy-surgery',
    );
    $posts = get_posts( array(
        'numberposts' => count( $slugs ),
        'post_name__in' => $slugs,
        'orderby' => 'post_name__in',
        'has_password' => false,
    ) );
    if ( count( $posts ) < count( $slugs ) ) {
        $posts = array_merge( $posts, get_posts( array(
            'numberposts' => count( $slugs ) - count( $posts ),
            'exclude' => wp_list_pluck( $posts, 'ID' ),
            'has_password' => false,
        ) ) );
    }
    return $posts;
}

function pezeshket_magazine_category_campaign( $term ) {
    if ( 'midwifery' !== $term->slug ) {
        return array();
    }
    return array(
        'sidebar_url' => 'https://web.pezeshket.com/app/advisers?skill=9&custom=Site-sidebar-banner-daste',
        'archive_url' => 'https://web.pezeshket.com/public/advisers?skill=9&custom=site-dasteMag',
        'archive_label' => 'متخصصان زنان و زایمان',
    );
}
