<?php
defined( 'ABSPATH' ) || exit;

function pz_push_available() {
    return get_option( 'pz_push_vapid_public' ) && function_exists( 'pezeshket_app_options' ) && pezeshket_app_options()['pwa_enabled'];
}

function pz_push_button( $mobile = false ) {
    if ( ! pz_push_available() ) {
        return;
    }
    $class = $mobile ? 'pz-push-trigger pz-push-trigger--mobile' : 'pz-push-trigger';
    echo '<button type="button" class="' . esc_attr( $class ) . '" data-pz-push-open aria-haspopup="dialog" aria-controls="pz-push-dialog" aria-label="تنظیم اعلان‌ها" title="تنظیم اعلان‌ها">';
    echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>';
    if ( $mobile ) {
        echo '<span>اعلان‌های پزشکت</span>';
    }
    echo '</button>';
}
add_action( 'pezeshket_header_actions', 'pz_push_button' );
add_action( 'pezeshket_mobile_drawer_actions', static function () { pz_push_button( true ); } );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! pz_push_available() || is_feed() || is_embed() ) {
        return;
    }
    wp_enqueue_style( 'pz-push', PZ_PUSH_URL . 'assets/push.css', array(), '0.1.0' );
    wp_enqueue_script( 'pz-push', PZ_PUSH_URL . 'assets/push.js', array(), '0.1.0', array( 'in_footer' => true, 'strategy' => 'defer' ) );
    wp_add_inline_script( 'pz-push', 'window.pzPush=' . wp_json_encode( array(
        'key' => get_option( 'pz_push_vapid_public' ),
        'endpoint' => rest_url( 'pezeshket-push/v1/subscription' ),
        'nonce' => wp_create_nonce( 'wp_rest' ),
        'loggedIn' => is_user_logged_in(),
    ) ) . ';', 'before' );
} );

add_filter( 'script_loader_tag', static function ( $tag, $handle ) {
    return 'pz-push' === $handle ? str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" ', $tag ) : $tag;
}, 20, 2 );

add_action( 'wp_footer', static function () {
    if ( ! pz_push_available() || is_feed() || is_embed() ) {
        return;
    }
    ?>
    <dialog id="pz-push-dialog" class="pz-push-dialog" dir="rtl" aria-labelledby="pz-push-title">
        <form method="dialog"><button class="pz-push-close" aria-label="بستن">×</button></form>
        <div class="pz-push-mark" aria-hidden="true">🔔</div>
        <h2 id="pz-push-title">اعلان‌های پزشکت</h2>
        <p>موضوع‌های دلخواهتان را انتخاب کنید. هر زمان بخواهید می‌توانید اعلان‌ها را خاموش کنید.</p>
        <label><input type="checkbox" value="article" checked> مقاله‌های جدید</label>
        <label><input type="checkbox" value="promo"> پیشنهادها و کمپین‌ها</label>
        <label><input type="checkbox" value="consultation" checked> پیام‌های مشاورهٔ من</label>
        <small>برای دریافت اعلان شخصی، کد گیرندهٔ دستگاهتان را به پشتیبانی بدهید.</small>
        <p class="pz-push-code" data-pz-push-code hidden></p>
        <div class="pz-push-actions">
            <button type="button" data-pz-push-save>فعال‌سازی اعلان‌ها</button>
            <button type="button" data-pz-push-off hidden>خاموش کردن</button>
        </div>
        <p class="pz-push-status" role="status" aria-live="polite"></p>
    </dialog>
    <?php
}, 25 );
