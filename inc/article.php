<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_uses_article_template() {
    return is_singular( 'post' )
        && ! is_embed()
        && ! is_feed()
        && ! pezeshket_is_elementor_preview();
}

function pezeshket_use_article_template( $template ) {
    // Keep the post body and replace the Theme Builder wrapper.
    return pezeshket_uses_article_template() ? get_theme_file_path( 'templates/article.php' ) : $template;
}
add_filter( 'template_include', 'pezeshket_use_article_template', 100 );

function pezeshket_enqueue_article_assets() {
    if ( ! pezeshket_uses_article_template() ) {
        return;
    }

    pezeshket_enqueue_article_sidebar();
    $style = 'assets/css/article.css';
    $script = 'assets/js/article.js';

    wp_enqueue_style( 'pezeshket-article', get_theme_file_uri( $style ), array( 'pezeshket-site-shell', 'pezeshket-article-sidebar' ), (string) filemtime( get_theme_file_path( $style ) ) );
    pezeshket_enqueue_article_fonts();
    wp_enqueue_script( 'pezeshket-article', get_theme_file_uri( $script ), array(), (string) filemtime( get_theme_file_path( $script ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

    // Shortcodes can enqueue styles while they render.
    pezeshket_article_doctors_html();
}
add_action( 'wp_enqueue_scripts', 'pezeshket_enqueue_article_assets' );

function pezeshket_optimize_article_assets() {
    if ( ! pezeshket_uses_article_template() ) {
        return;
    }

    // Keep monitoring in order while letting the article render first.
    wp_script_add_data( 'wp-sentry-browser-bundle', 'strategy', 'defer' );
    wp_script_add_data( 'wp-sentry-browser', 'strategy', 'defer' );

    $post = get_queried_object();
    $content = $post->post_content;

    // Embedded layouts and shortcodes can load the old slider or doctor filters.
    if ( 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true )
        || ( str_contains( $content, '[' ) && $GLOBALS['shortcode_tags']
            && preg_match( '/' . get_shortcode_regex() . '/s', $content ) )
        || preg_match( '/pezeshket-slider|slick-|pezDropdownMulti|pezdoc|\bslider\b/i', $content ) ) {
        return;
    }

    foreach ( array( 'slick', 'slick-theme', 'pezeshket-slider-custom', 'pezcat-front-style' ) as $handle ) {
        wp_dequeue_style( $handle );
    }

    wp_dequeue_script( 'slick' );
    wp_dequeue_script( 'pezcat-front-script' );

    // Classic article markup uses the theme's styles. Keep block CSS for block content.
    if ( ! has_blocks( $content ) && ! preg_match( '/wp-block-|wp-element-button/i', $content ) ) {
        wp_dequeue_style( 'wp-block-library' );
        wp_dequeue_style( 'wp-block-library-theme' );
        wp_dequeue_style( 'classic-theme-styles' );
    }
}
add_action( 'wp_enqueue_scripts', 'pezeshket_optimize_article_assets', PHP_INT_MAX - 1 );

function pezeshket_exclude_article_cover_from_lazy_load( $excluded ) {
    $excluded[] = 'pezeshket-article__cover';
    return $excluded;
}
add_filter( 'perfmatters_lazyload_excluded_attributes', 'pezeshket_exclude_article_cover_from_lazy_load' );

function pezeshket_enqueue_article_sidebar() {
    $style = 'assets/css/article-sidebar.css';
    wp_enqueue_style( 'pezeshket-article-sidebar', get_theme_file_uri( $style ), array( 'pezeshket-site-shell' ), (string) filemtime( get_theme_file_path( $style ) ) );
}

function pezeshket_enqueue_article_fonts( $handle = 'pezeshket-article' ) {
    $faces = array(
        '300' => 'IRANSansX-Regular.woff2',
        '400 500' => 'IRANSansX-Medium-1.woff2',
        '700' => 'IRANSansX-Bold.woff2',
    );
    $css = '';
    $uploads = pezeshket_uses_article_template() ? wp_get_upload_dir() : null;

    foreach ( $faces as $weight => $file ) {
        $url = pezeshket_font_url( $file, array( '/pezeshket-fonts/', '/2024/12/' ) );
        if ( $uploads ) {
            // Share Elementor's URL when its uploaded font matches the bundled copy.
            $path = '/2024/12/' . $file;
            $uploaded = $uploads['basedir'] . $path;
            $bundled = get_theme_file_path( 'assets/fonts/' . $file );
            if ( is_readable( $uploaded ) && is_readable( $bundled ) ) {
                $bundled_hash = hash_file( 'sha256', $bundled );
                if ( false !== $bundled_hash && $bundled_hash === hash_file( 'sha256', $uploaded ) ) {
                    $url = $uploads['baseurl'] . $path;
                }
            }
        }
        if ( $url ) {
            $css .= sprintf( '@font-face{font-family:PezeshketArticleIRANSans;src:url(%s) format("woff2");font-style:normal;font-weight:%s;font-display:swap}', wp_json_encode( esc_url_raw( $url ) ), $weight );
        }
    }

    if ( $css ) {
        wp_add_inline_style( $handle, $css );
    }
}

function pezeshket_article_comment_form( $defaults ) {
    if ( pezeshket_uses_article_template() ) {
        $defaults['title_reply'] = 'دیدگاه یا پرسشتان را مطرح کنید';
        $defaults['label_submit'] = 'ارسال دیدگاه';
    }

    return $defaults;
}
add_filter( 'comment_form_defaults', 'pezeshket_article_comment_form' );

function pezeshket_article_comment_fields( $fields ) {
    if ( ! pezeshket_uses_article_template() ) {
        return $fields;
    }

    unset( $fields['url'] );
    foreach ( array( 'author' => 'نام', 'email' => 'ایمیل' ) as $key => $label ) {
        if ( isset( $fields[ $key ] ) ) {
            $field = new WP_HTML_Tag_Processor( $fields[ $key ] );
            if ( $field->next_tag( 'INPUT' ) ) {
                $field->set_attribute( 'placeholder', $label );
                $fields[ $key ] = $field->get_updated_html();
            }
        }
    }
    return $fields;
}
add_filter( 'comment_form_default_fields', 'pezeshket_article_comment_fields' );

function pezeshket_article_reading_time( $post ) {
    $details = pezeshket_article_editorial_details( $post );
    if ( ! empty( $details['reading_time'] ) ) {
        return number_format_i18n( $details['reading_time'] );
    }

    $text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
    $words = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
    return number_format_i18n( max( 1, (int) ceil( count( $words ?: array() ) / 200 ) ) );
}

function pezeshket_article_editorial_details( $post ) {
    // These labels and times already appear on the corresponding live articles.
    $verified = array(
        'هورمون-درمانی-یائسگی' => array( 'reviewed' => true, 'team' => true, 'reading_time' => 9 ),
        'گلودرد-در-بارداری' => array( 'reviewed' => true, 'reading_time' => 6 ),
        'خارش-واژن-بعد-از-قاعدگی' => array( 'reviewed' => true, 'reading_time' => 8 ),
        'استروژن-کم-در-زنان' => array( 'reviewed' => true, 'reading_time' => 8 ),
    );

    return apply_filters( 'pezeshket_article_editorial_details', $verified[ rawurldecode( $post->post_name ) ] ?? array(), $post );
}

function pezeshket_article_is_menopause_reference( $post_id ) {
    $post = get_post( $post_id );
    return $post && 'هورمون-درمانی-یائسگی' === rawurldecode( $post->post_name );
}

function pezeshket_article_show_shop_ctas( $post_id ) {
    return apply_filters( 'pezeshket_article_show_shop_ctas', pezeshket_article_is_menopause_reference( $post_id ), $post_id );
}

function pezeshket_article_primary_category( $post_id, $categories ) {
    $rank_math_category = (int) get_post_meta( $post_id, 'rank_math_primary_category', true );
    foreach ( $categories as $category ) {
        if ( $rank_math_category === $category->term_id ) {
            return $category;
        }
    }

    return reset( $categories ) ?: null;
}

function pezeshket_article_rank_math_faq( $post_id ) {
    $schema = get_post_meta( $post_id, 'rank_math_schema_FAQPage', true );
    if ( ! is_array( $schema ) || ! is_array( $schema['mainEntity'] ?? null ) ) {
        return array();
    }

    $items = array();
    foreach ( $schema['mainEntity'] as $entry ) {
        $question = $entry['name'] ?? '';
        $answer = $entry['acceptedAnswer']['text'] ?? '';
        if ( is_string( $question ) && '' !== trim( $question ) && is_string( $answer ) && '' !== trim( $answer ) ) {
            $items[] = array( 'question' => $question, 'answer' => $answer );
        }
    }
    return $items;
}

function pezeshket_article_faq_items( $post_id ) {
    $items = get_post_meta( $post_id, '_pezeshket_article_faq', true );
    if ( '' === $items ) {
        $items = pezeshket_article_rank_math_faq( $post_id );
        if ( ! $items && pezeshket_article_is_menopause_reference( $post_id ) ) {
            $items = wp_json_file_decode( get_theme_file_path( 'inc/article-data/menopause-faq.json' ), array( 'associative' => true ) );
        }
    }

    $items = apply_filters( 'pezeshket_article_faq', is_array( $items ) ? $items : array(), $post_id );
    return array_filter( (array) $items, static function ( $item ) {
        return is_array( $item ) && ! empty( $item['question'] ) && ! empty( $item['answer'] )
            && is_string( $item['question'] ) && is_string( $item['answer'] );
    } );
}

function pezeshket_article_doctors_html() {
    static $html;
    if ( null === $html ) {
        $html = ( ! is_singular() || ! post_password_required() ) && shortcode_exists( 'sidebar_doctors' )
            ? trim( do_shortcode( '[sidebar_doctors]' ) )
            : '';
    }

    return $html;
}

function pezeshket_article_midwifery_campaign( $post_id ) {
    if ( ! has_category( 'midwifery', $post_id ) || post_password_required( $post_id ) ) {
        return array();
    }

    // Keep the live campaign as a single example until banner rules have an editor.
    return array(
        'inline_url' => 'https://web.pezeshket.com/app/advisers?skill=9&custom=zananmidmagsite',
        'sidebar_url' => 'https://web.pezeshket.com/app/advisers?skill=9&custom=Site-sidebar-banner-daste',
    );
}

function pezeshket_article_posts_in_categories( $post_id, $categories, $limit, $orderby = 'date' ) {
    $category_ids = wp_list_pluck( $categories, 'term_id' );
    if ( ! $category_ids ) {
        return array();
    }

    return get_posts( array(
        'numberposts' => $limit,
        'category__in' => $category_ids,
        'exclude' => array( $post_id ),
        'has_password' => false,
        'orderby' => $orderby,
    ) );
}
