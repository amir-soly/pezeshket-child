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

add_action( 'admin_enqueue_scripts', static function () {
    if ( ! isset( $_GET['page'] ) || 'pezeshket-push' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script( 'pz-push-admin', PZ_PUSH_URL . 'assets/admin.js', array( 'jquery' ), PZ_PUSH_VERSION, true );
} );

function pz_push_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    global $wpdb;
    $count = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . pz_push_table( 'subscriptions' ) );
    $campaigns = $wpdb->get_results( 'SELECT id,kind,title,status,sent,failed,created_at FROM ' . pz_push_table( 'campaigns' ) . ' ORDER BY id DESC LIMIT 15' );
    $page = max( 1, absint( $_GET['sub_page'] ?? 1 ) );
    $subscribers = $wpdb->get_results( $wpdb->prepare( 'SELECT id,recipient_code,topics,user_id,created_at,updated_at FROM ' . pz_push_table( 'subscriptions' ) . ' ORDER BY id DESC LIMIT 30 OFFSET %d', ( $page - 1 ) * 30 ) );
    $recipient_prefill = isset( $_GET['recipient_code'] ) ? sanitize_text_field( wp_unslash( $_GET['recipient_code'] ) ) : '';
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
            <p>اعلان مقاله و کمپین برای مشترکان همان موضوع، پیام سفارشی برای همهٔ مشترکان یا گیرندهٔ انتخابی ارسال می‌شود. پیام مشاوره همیشه متن عمومی دارد؛ جزئیات پزشکی را در اعلان ننویسید.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="pz_push_send">
                <?php wp_nonce_field( 'pz_push_send' ); ?>
                <table class="form-table" role="presentation">
                    <tr><th><label for="pz-kind">نوع</label></th><td><select id="pz-kind" name="kind"><option value="article">مقالهٔ جدید</option><option value="promo">کمپین</option><option value="custom">پیام سفارشی</option><option value="consultation">پیام مشاوره</option></select></td></tr>
                    <tr><th><label for="pz-audience">گیرنده</label></th><td><select id="pz-audience" name="audience"><option value="all">همهٔ مشترکان موضوع (پیام سفارشی: همه)</option><option value="device" <?php selected( $recipient_prefill !== '' ); ?>>یک دستگاه با کد گیرنده</option><option value="user">تمام دستگاه‌های یک کاربر وردپرس</option></select></td></tr>
                    <tr><th><label for="pz-title">عنوان</label></th><td><input id="pz-title" name="title" class="regular-text" maxlength="100" value="" required></td></tr>
                    <tr><th><label for="pz-body">متن</label></th><td><textarea id="pz-body" name="body" class="large-text" rows="3" maxlength="200" required></textarea></td></tr>
                    <tr><th><label for="pz-url">لینک مقصد</label></th><td><input id="pz-url" name="url" type="url" class="large-text" dir="ltr" placeholder="https://pezeshket.com/..." required></td></tr>
                    <tr><th><label for="pz-recipient">کد دستگاه</label></th><td><input id="pz-recipient" name="recipient_code" type="text" maxlength="20" class="regular-text" dir="ltr" value="<?php echo esc_attr( $recipient_prefill ); ?>"> <span class="description">از فهرست مشترکان یا خود کاربر بگیرید.</span></td></tr>
                    <tr><th><label for="pz-user">شناسهٔ کاربر وردپرس</label></th><td><input id="pz-user" name="recipient_user_id" type="number" min="1" class="small-text" dir="ltr"> <span class="description">اعلان به همهٔ دستگاه‌های متصل آن حساب می‌رود.</span></td></tr>
                    <tr><th>آیکون دلخواه</th><td><input type="hidden" name="icon_id" id="pz-icon-id"><button type="button" class="button" data-pz-media="pz-icon-id">انتخاب از رسانه‌ها</button> <span data-pz-media-label="pz-icon-id">لوگوی پیش‌فرض پزشکت</span></td></tr>
                    <tr><th>تصویر بزرگ اعلان</th><td><input type="hidden" name="image_id" id="pz-image-id"><button type="button" class="button" data-pz-media="pz-image-id">انتخاب از رسانه‌ها</button> <span data-pz-media-label="pz-image-id">اختیاری؛ بسته به پشتیبانی مرورگر نمایش داده می‌شود.</span></td></tr>
                </table>
                <?php submit_button( 'قرار دادن در صف ارسال' ); ?>
            </form>
        </div>
        <h2>فهرست مشترکان</h2>
        <p>هر ردیف یک دستگاه است. کاربرانی که وارد حساب شده‌اند ممکن است چند دستگاه داشته باشند. دادهٔ خام اشتراک در این صفحه نمایش داده نمی‌شود.</p>
        <table class="widefat striped" style="max-width:1000px"><thead><tr><th>شناسهٔ دستگاه</th><th>کد گیرنده</th><th>کاربر وردپرس</th><th>موضوع‌ها</th><th>عضویت</th><th>اقدام</th></tr></thead><tbody>
        <?php foreach ( $subscribers as $subscriber ) : $user = $subscriber->user_id ? get_userdata( $subscriber->user_id ) : false; ?>
            <tr><td><?php echo (int) $subscriber->id; ?></td><td><code dir="ltr"><?php echo esc_html( $subscriber->recipient_code ); ?></code></td><td><?php echo $user ? esc_html( $user->display_name . ' (#' . $user->ID . ')' ) : 'مهمان'; ?></td><td><?php echo esc_html( str_replace( array( 'article', 'promo', 'consultation' ), array( 'مقاله', 'کمپین', 'مشاوره' ), trim( $subscriber->topics, ',' ) ) ); ?></td><td><?php echo esc_html( $subscriber->created_at ); ?></td><td><a href="<?php echo esc_url( add_query_arg( array( 'page' => 'pezeshket-push', 'recipient_code' => $subscriber->recipient_code ), admin_url( 'admin.php' ) ) ); ?>">ارسال به این دستگاه</a></td></tr>
        <?php endforeach; ?>
        <?php if ( ! $subscribers ) : ?><tr><td colspan="6">هنوز مشترکی ثبت نشده است.</td></tr><?php endif; ?>
        </tbody></table>
        <p><?php if ( $page > 1 ) : ?><a class="button" href="<?php echo esc_url( add_query_arg( array( 'page' => 'pezeshket-push', 'sub_page' => $page - 1 ), admin_url( 'admin.php' ) ) ); ?>">صفحهٔ قبل</a><?php endif; ?>
        <?php if ( count( $subscribers ) === 30 ) : ?><a class="button" href="<?php echo esc_url( add_query_arg( array( 'page' => 'pezeshket-push', 'sub_page' => $page + 1 ), admin_url( 'admin.php' ) ) ); ?>">صفحهٔ بعد</a><?php endif; ?></p>
        <div style="max-width:760px;background:#fff;border:1px solid #dce5ec;padding:20px;border-radius:12px;margin:20px 0">
            <h2>تنظیمات نمایش و مقاله‌ها</h2>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="pz_push_settings">
                <?php wp_nonce_field( 'pz_push_settings' ); ?>
                <label><input type="checkbox" name="auto_articles" value="1" <?php checked( get_option( 'pz_push_auto_articles', false ) ); ?>> هنگام انتشار نخستین‌بارِ نوشته، اعلان مقاله به مشترکان این موضوع ارسال شود.</label>
                <p><label for="pz-prompt-repeat">نمایش دوبارهٔ دعوت پس از انتخاب «بعداً»</label><br>
                    <select id="pz-prompt-repeat" name="prompt_repeat">
                        <option value="day" <?php selected( get_option( 'pz_push_prompt_repeat', 'day' ), 'day' ); ?>>هر ۲۴ ساعت</option>
                        <option value="visit" <?php selected( get_option( 'pz_push_prompt_repeat', 'day' ), 'visit' ); ?>>در هر مراجعهٔ تازه</option>
                    </select></p>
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
    $audience = isset( $_POST['audience'] ) ? sanitize_key( wp_unslash( $_POST['audience'] ) ) : 'all';
    $user_id = isset( $_POST['recipient_user_id'] ) ? absint( $_POST['recipient_user_id'] ) : 0;
    $icon_id = isset( $_POST['icon_id'] ) ? absint( $_POST['icon_id'] ) : 0;
    $image_id = isset( $_POST['image_id'] ) ? absint( $_POST['image_id'] ) : 0;
    global $wpdb;
    $recipient_id = 'device' === $audience && $code ? (int) $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE recipient_code=%s', $code ) ) : 0;
    $target_user_id = 'user' === $audience && $user_id ? (int) $wpdb->get_var( $wpdb->prepare( 'SELECT user_id FROM ' . pz_push_table( 'subscriptions' ) . ' WHERE user_id=%d LIMIT 1', $user_id ) ) : 0;
    if ( ! $title || ! $body || ! in_array( $audience, array( 'all', 'device', 'user' ), true )
        || ( 'device' === $audience && ! $recipient_id ) || ( 'user' === $audience && ! $target_user_id )
        || ( 'consultation' === $kind && 'all' === $audience ) ) {
        $result = false;
    } else {
        $result = pz_push_enqueue( $kind, $title, $body, $url, $recipient_id, $icon_id, $image_id, $target_user_id );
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
    $repeat = isset( $_POST['prompt_repeat'] ) ? sanitize_key( wp_unslash( $_POST['prompt_repeat'] ) ) : 'day';
    update_option( 'pz_push_prompt_repeat', in_array( $repeat, array( 'day', 'visit' ), true ) ? $repeat : 'day', false );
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
