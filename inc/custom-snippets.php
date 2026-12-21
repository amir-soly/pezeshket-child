<?php
defined( 'ABSPATH' ) || exit;

/**
 * Custom front-end code supplied by a trusted site administrator.
 * The HTML option is deliberately unfiltered so complete vendor tags work.
 */
function pezeshket_custom_snippets() {
    $snippets = get_option( 'pezeshket_custom_snippets', array() );
    return is_array( $snippets ) ? $snippets : array();
}

function pezeshket_sanitize_custom_snippets( $input ) {
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
        add_settings_error( 'pezeshket_custom_snippets', 'access_denied', 'برای ذخیره کدهای اختصاصی دسترسی ویرایش HTML لازم است.' );
        return pezeshket_custom_snippets();
    }

    $input = is_array( $input ) ? wp_unslash( $input ) : array();
    $saved = array();
    $locations = array( 'head', 'body', 'footer' );
    $types = array( 'html', 'js', 'css' );

    foreach ( $input as $item ) {
        if ( ! is_array( $item ) || count( $saved ) >= 50 ) {
            continue;
        }
        $code = isset( $item['code'] ) && is_string( $item['code'] ) ? $item['code'] : '';
        if ( '' === trim( $code ) ) {
            continue;
        }
        if ( strlen( $code ) > 200000 ) {
            add_settings_error( 'pezeshket_custom_snippets', 'code_too_large', 'هر قطعه کد باید کمتر از ۲۰۰ کیلوبایت باشد.' );
            return pezeshket_custom_snippets();
        }

        $type = isset( $item['type'] ) && is_string( $item['type'] ) ? sanitize_key( $item['type'] ) : 'html';
        $location = isset( $item['location'] ) && is_string( $item['location'] ) ? sanitize_key( $item['location'] ) : 'head';
        $saved[] = array(
            'name'     => isset( $item['name'] ) && is_string( $item['name'] ) ? sanitize_text_field( $item['name'] ) : '',
            'type'     => in_array( $type, $types, true ) ? $type : 'html',
            'location' => in_array( $location, $locations, true ) ? $location : 'head',
            'enabled'  => ! empty( $item['enabled'] ),
            'code'     => $code,
        );
    }

    return $saved;
}

add_action( 'admin_init', static function () {
    register_setting( 'pezeshket_custom_snippets', 'pezeshket_custom_snippets', array(
        'sanitize_callback' => 'pezeshket_sanitize_custom_snippets',
        'default' => array(),
    ) );
} );

add_action( 'admin_menu', static function () {
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
        return;
    }
    add_theme_page( 'کدهای اختصاصی پزشکت', 'کدهای اختصاصی پزشکت', 'manage_options', 'pezeshket-custom-snippets', 'pezeshket_custom_snippets_page' );
} );

add_action( 'admin_enqueue_scripts', static function ( $hook ) {
    if ( 'appearance_page_pezeshket-custom-snippets' !== $hook ) {
        return;
    }
    $editor = wp_enqueue_code_editor( array( 'type' => 'text/html' ) );
    wp_enqueue_style( 'pezeshket-custom-snippets-admin', get_theme_file_uri( 'assets/css/custom-snippets-admin.css' ), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'pezeshket-custom-snippets-admin', get_theme_file_uri( 'assets/js/custom-snippets-admin.js' ), array(), wp_get_theme()->get( 'Version' ), true );
    wp_add_inline_script( 'pezeshket-custom-snippets-admin', 'window.pezeshketSnippetEditorSettings = ' . wp_json_encode( $editor ? $editor : array() ) . ';', 'before' );
} );

function pezeshket_custom_snippet_row( $item, $index ) {
    $item = wp_parse_args( $item, array( 'name' => '', 'type' => 'html', 'location' => 'head', 'enabled' => false, 'code' => '' ) );
    $prefix = 'pezeshket_custom_snippets[' . $index . ']';
    $name = $item['name'] ? $item['name'] : 'قطعه کد جدید';
    ?>
    <details class="pezeshket-snippet-card" data-snippet-row <?php echo '__INDEX__' === (string) $index ? 'open' : ''; ?>>
        <summary><strong data-snippet-title><?php echo esc_html( $name ); ?></strong><span data-snippet-description></span></summary>
        <div class="pezeshket-snippet-fields">
            <div class="pezeshket-snippet-grid">
                <label>نام قطعه کد
                    <input type="text" name="<?php echo esc_attr( $prefix . '[name]' ); ?>" value="<?php echo esc_attr( $item['name'] ); ?>" data-snippet-name placeholder="مثلاً Google Analytics" maxlength="120">
                </label>
                <label>نوع کد
                    <select name="<?php echo esc_attr( $prefix . '[type]' ); ?>" data-snippet-type>
                        <option value="html" <?php selected( $item['type'], 'html' ); ?>>HTML / تگ کامل</option>
                        <option value="js" <?php selected( $item['type'], 'js' ); ?>>JavaScript خام</option>
                        <option value="css" <?php selected( $item['type'], 'css' ); ?>>CSS خام</option>
                    </select>
                </label>
                <label>جایگاه نمایش
                    <select name="<?php echo esc_attr( $prefix . '[location]' ); ?>" data-snippet-location>
                        <option value="head" <?php selected( $item['location'], 'head' ); ?>>داخل هدر (head)</option>
                        <option value="body" <?php selected( $item['location'], 'body' ); ?>>ابتدای بدنه (body)</option>
                        <option value="footer" <?php selected( $item['location'], 'footer' ); ?>>انتهای صفحه (footer)</option>
                    </select>
                </label>
                <label class="pezeshket-snippet-enable"><input type="checkbox" name="<?php echo esc_attr( $prefix . '[enabled]' ); ?>" value="1" <?php checked( $item['enabled'] ); ?> data-snippet-enabled> فعال</label>
            </div>
            <label class="pezeshket-snippet-code-label" for="pezeshket-snippet-code-<?php echo esc_attr( $index ); ?>">کد</label>
            <textarea id="pezeshket-snippet-code-<?php echo esc_attr( $index ); ?>" name="<?php echo esc_attr( $prefix . '[code]' ); ?>" class="large-text code" rows="12" dir="ltr" spellcheck="false" data-snippet-code><?php echo esc_textarea( $item['code'] ); ?></textarea>
            <p class="description">در حالت HTML تگ‌ها را کامل وارد کنید؛ در حالت JavaScript و CSS فقط خود کد را بنویسید. برای کدهایی مثل Google Tag Manager می‌توانید یک قطعه برای هدر و یک قطعه جدا برای ابتدای بدنه بسازید.</p>
            <div class="pezeshket-snippet-actions">
                <button type="button" class="button" data-snippet-move="-1">بالاتر</button>
                <button type="button" class="button" data-snippet-move="1">پایین‌تر</button>
                <button type="button" class="button button-link-delete" data-snippet-remove>حذف قطعه کد</button>
            </div>
        </div>
    </details>
    <?php
}

function pezeshket_custom_snippets_page() {
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
        wp_die( 'برای مدیریت کدهای اختصاصی دسترسی ویرایش HTML لازم است.', '', array( 'response' => 403 ) );
    }
    $snippets = pezeshket_custom_snippets();
    ?>
    <div class="wrap pezeshket-snippets-admin" dir="rtl">
        <h1>کدهای اختصاصی پزشکت</h1>
        <p>کدهای آنالیتیکس، تگ منیجر، سرویس‌های سنجش و استایل‌های اختصاصی را اینجا مدیریت کنید. نام هر قطعه در کد خروجی صفحه به‌صورت کامنت نوشته می‌شود.</p>
        <p>کدی را که از افزونه یا سرویس دیگری هم اضافه شده است، دوباره در اینجا فعال نکنید تا آمار تکراری نشود.</p>
        <?php settings_errors( 'pezeshket_custom_snippets' ); ?>
        <form action="options.php" method="post" id="pezeshket-snippets-form">
            <?php settings_fields( 'pezeshket_custom_snippets' ); ?>
            <input type="hidden" name="pezeshket_custom_snippets[__empty]" value="1">
            <div id="pezeshket-snippets-list">
                <?php foreach ( $snippets as $index => $item ) : ?>
                    <?php pezeshket_custom_snippet_row( $item, $index ); ?>
                <?php endforeach; ?>
            </div>
            <p><button type="button" class="button button-secondary" id="pezeshket-snippet-add">افزودن قطعه کد</button></p>
            <?php submit_button( 'ذخیره کدها' ); ?>
        </form>
        <template id="pezeshket-snippet-template"><?php pezeshket_custom_snippet_row( array(), '__INDEX__' ); ?></template>
    </div>
    <?php
}

function pezeshket_print_custom_snippets( $location ) {
    foreach ( pezeshket_custom_snippets() as $item ) {
        if ( ! is_array( $item ) || empty( $item['enabled'] ) || $location !== ( $item['location'] ?? '' ) || empty( $item['code'] ) ) {
            continue;
        }
        $type = $item['type'] ?? 'html';
        $name = trim( (string) ( $item['name'] ?? '' ) );
        $name = str_replace( array( '--', '<', '>' ), array( '- -', '', '' ), $name ? $name : 'بدون نام' );
        echo "\n<!-- Pezeshket custom code: " . esc_html( $name ) . " -->\n";
        if ( 'js' === $type ) {
            echo '<script>' . "\n" . str_ireplace( '</script', '<\\/script', $item['code'] ) . "\n" . '</script>' . "\n";
        } elseif ( 'css' === $type ) {
            echo '<style>' . "\n" . str_ireplace( '</style', '<\\/style', $item['code'] ) . "\n" . '</style>' . "\n";
        } else {
            echo $item['code'] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted unfiltered_html only.
        }
        echo "<!-- /Pezeshket custom code: " . esc_html( $name ) . " -->\n";
    }
}

add_action( 'wp_head', static function () { pezeshket_print_custom_snippets( 'head' ); }, 100 );
add_action( 'wp_body_open', static function () { pezeshket_print_custom_snippets( 'body' ); }, 20 );
add_action( 'wp_footer', static function () { pezeshket_print_custom_snippets( 'footer' ); }, 100 );
