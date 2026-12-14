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
    if ( 'magazine' === $view ) {
        $landing_style = 'assets/css/magazine-home.css';
        wp_enqueue_style( 'pezeshket-magazine-home', get_theme_file_uri( $landing_style ), array( 'pezeshket-magazine' ), (string) filemtime( get_theme_file_path( $landing_style ) ) );
    }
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
        'روانپزشکی-سالمندی-چیست-و-در-چه-حیطه-ای-ف',
        'درد-دندان-در-شب-را-چگونه-درمان-کنیم؟',
        'نزدیک-بینی-در-کودکان-از-علل-تا-درمان',
        'عوارض-قرص-هالوپریدول-چیست؟',
        'پریود-یا-قاعدگی-دیررس-چیست؟',
        'اختلال-دوقطبی-در-کودکان',
    );
    return pezeshket_magazine_posts( count( $slugs ), null, $slugs );
}

function pezeshket_magazine_posts( $limit, $term = null, $slugs = array() ) {
    $query = array( 'has_password' => false );
    if ( $term ) {
        $query['cat'] = $term->term_id;
    }

    $posts = array();
    if ( $slugs ) {
        $posts = get_posts( $query + array(
            'numberposts' => min( count( $slugs ), $limit ),
            'post_name__in' => $slugs,
            'orderby' => 'post_name__in',
        ) );
    }

    // Fill the remaining cards if an editorial pick has been moved or unpublished.
    if ( count( $posts ) < $limit ) {
        $posts = array_merge( $posts, get_posts( $query + array(
            'numberposts' => $limit - count( $posts ),
            'exclude' => wp_list_pluck( $posts, 'ID' ),
        ) ) );
    }
    return $posts;
}

function pezeshket_magazine_sections() {
    return array(
        'اخبار' => array( 'اخبار پربازدید پزشکت', array( 'پزشکت-هفت-ساله-شد', 'جایزه-تاب-آوری', 'قرص-های-ضد-حساسیت-دیگه-جواب-نمیده' ) ),
        'skin-hair-beauty' => array( 'مقالات پوست و مو', array( 'شایع-ترین-علت-خارش-ساق-پا-چیست؟', 'جوش-صورت', 'ریزش-مو-در-زنان-و-مردان' ) ),
        'midwifery' => array( 'مقالات سلامت بانوان', array( 'هورمون-درمانی-یائسگی', 'تنبلی-تخمدان', 'فواید-سرکه-سیب-در-زنان' ) ),
    );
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
