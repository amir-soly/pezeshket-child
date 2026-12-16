<?php
defined( 'ABSPATH' ) || exit;
$o = pezeshket_app_options();
$preview = isset( $_GET['pezeshket_app_preview'] ) && current_user_can( 'manage_options' );
?>
<?php if ( $o['nav_enabled'] ) : ?>
    <div class="pz-app-dock" id="pz-app-dock" dir="rtl" data-chat-side="<?php echo esc_attr( $o['chat_side'] ); ?>" hidden>
        <nav class="pz-app-nav" aria-label="دسترسی سریع پزشکت">
            <?php foreach ( $o['items'] as $item ) : ?>
                <?php
                $current = untrailingslashit( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ) );
                $target = untrailingslashit( (string) wp_parse_url( $item['url'], PHP_URL_PATH ) );
                $active = wp_parse_url( $item['url'], PHP_URL_HOST ) === wp_parse_url( home_url(), PHP_URL_HOST ) && $target === $current;
                ?>
                <a href="<?php echo esc_url( $item['url'] ); ?>" data-app-item="<?php echo esc_attr( $item['id'] ); ?>" class="<?php echo 'consult' === $item['id'] ? 'pz-app-consult' : ''; ?>" <?php if ( $active ) : ?>aria-current="page"<?php endif; ?>>
                    <span class="pz-app-nav-icon"><?php echo pezeshket_app_icon( $item['icon'] ); ?></span>
                    <span><?php echo esc_html( $item['label'] ); ?></span>
                </a>
            <?php endforeach; ?>
            <button type="button" class="pz-app-assistant-item" data-pezeshket-assistant hidden aria-label="باز کردن دستیار پزشکت">
                <span class="pz-app-nav-icon"><?php echo pezeshket_app_icon( 'heart' ); ?></span>
                <span>دستیار</span>
            </button>
        </nav>
        <button class="pz-app-chat" type="button" aria-label="گفتگو با پشتیبانی" <?php if ( ! $o['chat_enabled'] ) : ?>hidden<?php endif; ?>><?php echo pezeshket_app_icon( $o['chat_icon'] ); ?></button>
        <p class="pz-app-chat-status" data-app-chat-status role="status" hidden></p>
    </div>
<?php endif; ?>
<?php if ( $o['pwa_enabled'] ) : ?>
    <button class="pz-app-manual" type="button" data-app-install hidden><?php echo pezeshket_app_icon( 'download' ); ?> نصب پزشکت</button>
    <dialog class="pz-app-install pz-app-install--<?php echo esc_attr( $o['install_mode'] ); ?>" id="pz-app-install" dir="rtl" aria-labelledby="pz-app-install-title" aria-describedby="pz-app-install-description">
        <button type="button" class="pz-app-close" aria-label="بستن پیشنهاد نصب" data-app-dismiss autofocus>×</button>
        <img class="pz-app-install-logo" src="<?php echo esc_url( pezeshket_app_icon_url( 192 ) ); ?>" width="64" height="64" alt="" loading="lazy">
        <div class="pz-app-install-copy">
            <h2 id="pz-app-install-title"><?php echo esc_html( $o['install_title'] ); ?></h2>
            <p id="pz-app-install-description"><?php echo esc_html( $o['install_description'] ); ?></p>
        </div>
        <ul class="pz-app-benefits">
            <li><?php echo pezeshket_app_icon( 'doctors' ); ?>دسترسی سریع به پزشکان</li>
            <li><?php echo pezeshket_app_icon( 'home' ); ?>دسترسی از صفحه اصلی گوشی</li>
            <li><?php echo pezeshket_app_icon( 'download' ); ?>بدون دانلود فایل APK</li>
        </ul>
        <div class="pz-app-install-guide" hidden>
            <p data-app-platform-guide></p>
            <ol>
                <li>منوی اشتراک‌گذاری <?php echo pezeshket_app_icon( 'download' ); ?> یا منوی مرورگر را باز کنید.</li>
                <li>«افزودن به صفحه اصلی» یا Add to Home Screen را انتخاب کنید.</li>
                <li>با انتخاب «افزودن»، پزشکت را روی صفحهٔ اصلی قرار دهید.</li>
            </ol>
        </div>
        <button class="pz-app-install-primary" type="button" data-app-prompt><?php echo esc_html( $o['install_button'] ); ?></button>
        <button class="pz-app-install-dismiss" type="button" data-app-dismiss><?php echo esc_html( $o['dismiss_button'] ); ?></button>
        <p class="pz-app-install-status" role="status" aria-live="polite"></p>
    </dialog>
    <div class="pz-app-update" hidden role="status">نسخهٔ جدید پزشکت آماده است. <button type="button">به‌روزرسانی</button></div>
<?php endif; ?>
<?php if ( $preview ) : ?>
    <div class="pz-app-test" dir="rtl">
        <strong>آزمایش نصب</strong>
        <?php foreach ( array( 'sheet' => 'پنجره پایین', 'top' => 'بنر بالا', 'floating' => 'کارت شناور' ) as $mode => $label ) : ?>
            <button type="button" data-app-preview="<?php echo esc_attr( $mode ); ?>"><?php echo esc_html( $label ); ?></button>
        <?php endforeach; ?>
        <button type="button" data-app-reset>پاک کردن وضعیت محلی نصب</button>
        <span role="status"></span>
    </div>
<?php endif; ?>
