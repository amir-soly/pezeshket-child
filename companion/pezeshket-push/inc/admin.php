<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', static function () {
    $parent = function_exists( 'pezeshket_register_admin_menu' ) ? 'pezeshket-theme' : null;
    if ( $parent ) {
        add_submenu_page( $parent, 'اعلان‌های پزشکت', 'پوش نوتیفیکیشن', 'manage_options', 'pezeshket-push', 'pz_push_admin_page' );
    } else {
        add_menu_page( 'اعلان‌های پزشکت', 'پوش پزشکت', 'manage_options', 'pezeshket-push', 'pz_push_admin_page', 'dashicons-bell', 60 );
    }
}, 20 );

function pz_push_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    global $wpdb;
    $count = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . pz_push_table( 'subscriptions' ) );
    $campaigns = $wpdb->get_results( 'SELECT id,kind,title,status,sent,failed,created_at FROM ' . pz_push_table( 'campaigns' ) . ' ORDER BY id DESC LIMIT 15' );
    $notice = isset( $_GET['pz_push_notice'] ) ? sanitize_key( wp_unslash( $_GET['pz_push_notice'] ) ) : '';
    ?>
    <div class="wrap" dir="rtl">
        <h1>اعلان‌های پزشکت</h1>
        <p>مشترکان فعال: <strong><?php echo (int) $count; ?></strong>. پیام‌ها در دسته‌های ۲۰تایی و با فاصله ارسال می‌شوند.</p>
        <?php if ( 'queued' === $notice ) : ?><div class="notice notice-success"><p>اعلان در صف ارسال قرار گرفت.</p></div><?php endif; ?>
        <?php if ( 'saved' === $notice ) : ?><div class="notice notice-success"><p>تنظیمات ذخیره شد.</p></div><?php endif; ?>
        <?php if ( 'invalid' === $notice ) : ?><div class="notice notice-error"><p>عنوان، متن، لینک یا شناسهٔ کاربر معتبر نیست.</p></div><?php endif; ?>
        <div style="max-width:760px;background:#fff;border:1px solid #dce5ec;padding:20px;border-radius:12px;margin:20px 0">
            <h2>ارسال اعلان</h2>
            <p>اعلان مقاله و کمپین برای مشترکانی ارسال می‌شود که همان موضوع را انتخاب کرده‌اند. برای اعلان مشاوره، کد گیرنده را از تنظیم اعلان‌ها روی دستگاه او بگیرید. عنوان و متن این اعلان همیشه عمومی است.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="pz_push_send">
                <?php wp_nonce_field( 'pz_push_send' ); ?>
                <table class="form-table" role="presentation">
                    <tr><th><label for="pz-kind">نوع</label></th><td><select id="pz-kind" name="kind"><option value="article">مقاله</option><option value="promo">کمپین</option><option value="consultation">پیام مشاوره به یک کاربر</option></select></td></tr>
                    <tr><th><label for="pz-title">عنوان</label></th><td><input id="pz-title" name="title" class="regular-text" maxlength="100" value="پیام جدید مشاوره" required></td></tr>
                    <tr><th><label for="pz-body">متن</label></th><td><textarea id="pz-body" name="body" class="large-text" rows="3" maxlength="200" required>برای دیدن پیام، وارد حساب پزشکت شوید.</textarea></td></tr>
                    <tr><th><label for="pz-url">لینک مقصد</label></th><td><input id="pz-url" name="url" type="url" class="large-text" dir="ltr" placeholder="https://pezeshket.com/..." required></td></tr>
                    <tr><th><label for="pz-recipient">کد گیرنده</label></th><td><input id="pz-recipient" name="recipient_code" type="text" maxlength="20" class="regular-text" dir="ltr"> <span class="description">فقط برای پیام مشاوره</span></td></tr>
                </table>
                <?php submit_button( 'قرار دادن در صف ارسال' ); ?>
            </form>
        </div>
        <div style="max-width:760px;background:#fff;border:1px solid #dce5ec;padding:20px;border-radius:12px;margin:20px 0">
            <h2>مقاله‌های جدید</h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="pz_push_settings">
                <?php wp_nonce_field( 'pz_push_settings' ); ?>
                <label><input type="checkbox" name="auto_articles" value="1" <?php checked( get_option( 'pz_push_auto_articles', false ) ); ?>> هنگام انتشار نخستین‌بارِ نوشته، اعلان مقاله به مشترکان این موضوع ارسال شود.</label>
                <?php submit_button( 'ذخیره تنظیمات', 'secondary' ); ?>
            </form>
        </div>
        <h2>ارسال‌های اخیر</h2>
        <table class="widefat striped" style="max-width:1000px"><thead><tr><th>شناسه</th><th>نوع</th><th>عنوان</th><th>وضعیت</th><th>موفق</th><th>ناموفق</th><th>تاریخ</th><th>اقدام</th></tr></thead><tbody>
        <?php foreach ( $campaigns as $campaign ) : ?>
            <tr><td><?php echo (int) $campaign->id; ?></td><td><?php echo esc_html( $campaign->kind ); ?></td><td><?php echo esc_html( $campaign->title ); ?></td><td><?php echo esc_html( $campaign->status ); ?></td><td><?php echo (int) $campaign->sent; ?></td><td><?php echo (int) $campaign->failed; ?></td><td><?php echo esc_html( $campaign->created_at ); ?></td><td>
                <?php if ( 'pending' === $campaign->status ) : ?>
                    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="pz_push_cancel"><input type="hidden" name="campaign_id" value="<?php echo (int) $campaign->id; ?>">
                        <?php wp_nonce_field( 'pz_push_cancel_' . $campaign->id ); ?>
                        <button class="button" type="submit">توقف</button>
                    </form>
                <?php endif; ?>
            </td></tr>
        <?php endforeach; ?>
        </tbody></table>
        <p>برای اتصال خودکار پیام‌های مشاوره در آینده، سامانهٔ مشاوره پس از شناسایی کد گیرنده تابع <code>pz_push_enqueue_consultation( $recipient_code, $url )</code> را در سمت سرور فراخوانی می‌کند.</p>
    </div>
    <?php
}

add_action( 'admin_post_pz_push_send', static function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'دسترسی ندارید.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'pz_push_send' );
    $kind = isset( $_POST['kind'] ) ? sanitize_key( wp_unslash( $_POST['kind'] ) ) : '';
    $title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
    $body = isset( $_POST['body'] ) ? sanitize_text_field( wp_unslash( $_POST['body'] ) ) : '';
    $url = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
    $code = isset( $_POST['recipient_code'] ) ? sanitize_text_field( wp_unslash( $_POST['recipient_code'] ) ) : '';
    global $wpdb;
    $recipient_id = 'consultation' === $kind && $code ? (int) $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE recipient_code=%s', $code ) ) : 0;
    if ( ! $title || ! $body || ( 'consultation' === $kind && ! $recipient_id ) ) {
        $result = false;
    } else {
        $result = pz_push_enqueue( $kind, $title, $body, $url, $recipient_id );
    }
    wp_safe_redirect( add_query_arg( array( 'page' => 'pezeshket-push', 'pz_push_notice' => $result ? 'queued' : 'invalid' ), admin_url( 'admin.php' ) ) );
    exit;
} );

add_action( 'admin_post_pz_push_settings', static function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'دسترسی ندارید.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'pz_push_settings' );
    update_option( 'pz_push_auto_articles', ! empty( $_POST['auto_articles'] ), false );
    wp_safe_redirect( add_query_arg( array( 'page' => 'pezeshket-push', 'pz_push_notice' => 'saved' ), admin_url( 'admin.php' ) ) );
    exit;
} );

add_action( 'admin_post_pz_push_cancel', static function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'دسترسی ندارید.', '', array( 'response' => 403 ) );
    }
    $id = isset( $_POST['campaign_id'] ) ? absint( $_POST['campaign_id'] ) : 0;
    check_admin_referer( 'pz_push_cancel_' . $id );
    global $wpdb;
    $wpdb->query( $wpdb->prepare( 'UPDATE ' . pz_push_table( 'campaigns' ) . " SET status='cancelled' WHERE id=%d AND status='pending'", $id ) );
    wp_safe_redirect( add_query_arg( array( 'page' => 'pezeshket-push' ), admin_url( 'admin.php' ) ) );
    exit;
} );
