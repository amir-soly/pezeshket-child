<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_consultation_popup_visible() {
    if ( ! get_theme_mod( 'pezeshket_consultation_popup_enabled', true )
        || is_404() || is_feed() || is_embed() || is_customize_preview() ) {
        return false;
    }

    return ! is_singular() || ! get_post_meta( get_queried_object_id(), '_pezeshket_hide_consultation_popup', true );
}

function pezeshket_customize_consultation_popup( $customizer ) {
    $section = 'pezeshket_consultation_popup';
    $customizer->add_section( $section, array( 'title' => 'پاپ‌آپ مشاوره پزشکت' ) );
    $customizer->add_setting( $section . '_enabled', array(
        'default' => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $customizer->add_control( $section . '_enabled', array(
        'section' => $section,
        'label' => 'فعال‌سازی نمایش پاپ‌آپ مشاوره',
        'type' => 'checkbox',
    ) );

    foreach ( array(
        'medical' => array( 'لینک مشاوره پزشکی', 'https://web.pezeshket.com/app/advisers?skill=15&skill=34&custom=Site-popup-dakheli-omomi' ),
        'psychology' => array( 'لینک مشاوره روانشناسی', 'https://web.pezeshket.com/app/advisers?skill=11&skill=10&custom=Site-popup-ravanshenasi' ),
    ) as $key => list( $label, $url ) ) {
        $setting = $section . '_' . $key;
        $customizer->add_setting( $setting, array( 'default' => $url, 'sanitize_callback' => 'esc_url_raw' ) );
        $customizer->add_control( $setting, array( 'section' => $section, 'label' => $label, 'type' => 'url' ) );
    }
}
add_action( 'customize_register', 'pezeshket_customize_consultation_popup' );

function pezeshket_add_consultation_popup_metabox( $post_type ) {
    if ( ! is_post_type_viewable( $post_type ) || 'attachment' === $post_type ) {
        return;
    }

    add_meta_box( 'pezeshket-consultation-popup', 'پاپ‌آپ مشاوره پزشکت', 'pezeshket_consultation_popup_metabox', $post_type, 'side' );
}
add_action( 'add_meta_boxes', 'pezeshket_add_consultation_popup_metabox' );

function pezeshket_consultation_popup_metabox( $post ) {
    wp_nonce_field( 'pezeshket_save_consultation_popup', 'pezeshket_consultation_popup_nonce' );
    ?>
    <label>
        <input type="checkbox" name="pezeshket_hide_consultation_popup" value="1" <?php checked( (bool) get_post_meta( $post->ID, '_pezeshket_hide_consultation_popup', true ) ); ?>>
        پاپ‌آپ مشاوره در این صفحه نمایش داده نشود
    </label>
    <?php
}

function pezeshket_save_consultation_popup( $post_id ) {
    if ( ! isset( $_POST['pezeshket_consultation_popup_nonce'] )
        || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pezeshket_consultation_popup_nonce'] ) ), 'pezeshket_save_consultation_popup' )
        || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id )
        || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['pezeshket_hide_consultation_popup'] ) ) {
        update_post_meta( $post_id, '_pezeshket_hide_consultation_popup', '1' );
    } else {
        delete_post_meta( $post_id, '_pezeshket_hide_consultation_popup' );
    }
}
add_action( 'save_post', 'pezeshket_save_consultation_popup' );

function pezeshket_consultation_popup_assets() {
    if ( ! pezeshket_consultation_popup_visible() ) {
        return;
    }

    $style = 'assets/css/consultation-popup.css';
    $script = 'assets/js/consultation-popup.js';

    wp_enqueue_style( 'pezeshket-consultation-popup', get_theme_file_uri( $style ), array(), (string) filemtime( get_theme_file_path( $style ) ) );
    wp_enqueue_script( 'pezeshket-consultation-popup', get_theme_file_uri( $script ), array(), (string) filemtime( get_theme_file_path( $script ) ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'pezeshket_consultation_popup_assets' );

function pezeshket_render_consultation_popup() {
    if ( pezeshket_consultation_popup_visible() ) {
        get_template_part( 'template-parts/consultation-popup' );
    }
}
add_action( 'wp_footer', 'pezeshket_render_consultation_popup' );
