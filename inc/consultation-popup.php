<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_consultation_popup_post_rule( $post_id ) {
    if ( ! $post_id ) {
        return 'inherit';
    }

    $rule = get_post_meta( $post_id, '_pezeshket_consultation_popup_rule', true );
    if ( in_array( $rule, array( 'show', 'hide' ), true ) ) {
        return $rule;
    }

    // Keep exclusions saved by the old checkbox.
    return get_post_meta( $post_id, '_pezeshket_hide_consultation_popup', true ) ? 'hide' : 'inherit';
}

function pezeshket_consultation_popup_visible() {
    if ( ! get_theme_mod( 'pezeshket_consultation_popup_enabled', true )
        || is_404() || is_feed() || is_embed()
        || pezeshket_is_elementor_preview() ) {
        return false;
    }

    // The blog index can have a page selected under Reading settings.
    $post_id = ( is_singular() || is_home() ) ? get_queried_object_id() : 0;
    $rule = pezeshket_consultation_popup_post_rule( $post_id );

    return 'show' === $rule || ( 'inherit' === $rule
        && 'selected' !== get_theme_mod( 'pezeshket_consultation_popup_scope', 'sitewide' ) );
}

function pezeshket_sanitize_consultation_popup_delay( $delay ) {
    return is_numeric( $delay ) ? max( 0, min( 60, (int) $delay ) ) : 3;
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

    $choices = array(
        'scope' => array(
            'محدودهٔ نمایش',
            'برای نمایش یا استثنا کردن یک برگه یا نوشته، تنظیم پاپ‌آپ را در ویرایش همان مورد تغییر دهید.',
            'sitewide',
            array( 'sitewide' => 'سراسری', 'selected' => 'فقط موارد انتخاب‌شده' ),
        ),
        'frequency' => array(
            'تکرار نمایش',
            '',
            'session',
            array( 'session' => 'یک‌بار در هر نشست مرورگر', 'page' => 'در هر بار باز شدن صفحهٔ مجاز' ),
        ),
    );

    foreach ( $choices as $key => list( $label, $description, $default, $options ) ) {
        $setting = $section . '_' . $key;
        $customizer->add_setting( $setting, array(
            'default' => $default,
            'sanitize_callback' => static function ( $value ) use ( $options, $default ) {
                return is_string( $value ) && isset( $options[ $value ] ) ? $value : $default;
            },
        ) );
        $customizer->add_control( $setting, array(
            'section' => $section,
            'label' => $label,
            'description' => $description,
            'type' => 'select',
            'choices' => $options,
        ) );
    }

    $customizer->add_setting( $section . '_delay', array(
        'default' => 3,
        'sanitize_callback' => 'pezeshket_sanitize_consultation_popup_delay',
    ) );
    $customizer->add_control( $section . '_delay', array(
        'section' => $section,
        'label' => 'تأخیر نمایش (ثانیه)',
        'description' => 'در صفحهٔ اصلی، نمایش حداقل ۸ ثانیه پس از بارگذاری صفحه انجام می‌شود.',
        'type' => 'number',
        'input_attrs' => array( 'min' => 0, 'max' => 60, 'step' => 1 ),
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
    $rule = pezeshket_consultation_popup_post_rule( $post->ID );
    ?>
    <label for="pezeshket-consultation-popup-rule">نمایش در این مورد</label>
    <select name="pezeshket_consultation_popup_rule" id="pezeshket-consultation-popup-rule" class="widefat">
        <option value="inherit" <?php selected( $rule, 'inherit' ); ?>>پیروی از تنظیم سراسری</option>
        <option value="show" <?php selected( $rule, 'show' ); ?>>نمایش</option>
        <option value="hide" <?php selected( $rule, 'hide' ); ?>>عدم نمایش</option>
    </select>
    <?php
}

function pezeshket_save_consultation_popup( $post_id ) {
    if ( ! isset( $_POST['pezeshket_consultation_popup_nonce'], $_POST['pezeshket_consultation_popup_rule'] )
        || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pezeshket_consultation_popup_nonce'] ) ), 'pezeshket_save_consultation_popup' )
        || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id )
        || ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $rule = sanitize_key( wp_unslash( $_POST['pezeshket_consultation_popup_rule'] ) );
    if ( ! in_array( $rule, array( 'inherit', 'show', 'hide' ), true ) ) {
        return;
    }

    if ( 'inherit' === $rule ) {
        delete_post_meta( $post_id, '_pezeshket_consultation_popup_rule' );
    } else {
        update_post_meta( $post_id, '_pezeshket_consultation_popup_rule', $rule );
    }
    delete_post_meta( $post_id, '_pezeshket_hide_consultation_popup' );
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
add_action( 'wp_footer', 'pezeshket_render_consultation_popup', 5 );
