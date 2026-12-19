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
                <a href="<?php echo esc_url( $item['url'] ); ?>" data-app-item="<?php echo esc_attr( $item['id'] ); ?>" class="<?php echo 'consult' === $item['id'] ? 'pz-app-consult' : ''; ?>" aria-label="<?php echo esc_attr( $item['label'] ); ?>" title="<?php echo esc_attr( $item['label'] ); ?>" <?php if ( $active ) : ?>aria-current="page"<?php endif; ?>>
                    <span class="pz-app-nav-icon"><?php echo pezeshket_app_icon( $item['icon'] ); ?></span>
                    <span class="pz-app-item-label"><?php echo esc_html( $item['label'] ); ?></span>
                </a>
            <?php endforeach; ?>
            <button type="button" class="pz-app-assistant-item" data-pezeshket-assistant hidden aria-label="باز کردن دستیار پزشکت">
                <span class="pz-app-nav-icon"><?php echo pezeshket_app_icon( 'heart' ); ?></span>
                <span class="pz-app-item-label">دستیار</span>
            </button>
            <button class="pz-app-chat pz-app-chat--menu" type="button" aria-label="گفتگو با پشتیبانی در گفتینو" title="پشتیبانی" <?php if ( ! $o['chat_enabled'] ) : ?>hidden<?php endif; ?>>
                <span class="pz-app-nav-icon"><?php echo pezeshket_app_icon( 'headset' ); ?></span>
                <span class="pz-app-item-label pz-app-chat-label">پشتیبانی</span>
            </button>
        </nav>
        <span class="pz-app-assistant-slot" aria-hidden="true" hidden></span>
        <p class="pz-app-chat-status" data-app-chat-status role="status" hidden></p>
    </div>
<?php endif; ?>
<?php if ( $o['pwa_enabled'] ) : ?>
    <button class="pz-app-manual" type="button" data-app-install aria-label="نصب پزشکت" title="نصب پزشکت" hidden><?php echo pezeshket_app_icon( 'download' ); ?> <span>نصب پزشکت</span></button>
    <aside class="pz-app-install" id="pz-app-install" dir="rtl" role="region" popover="manual" hidden aria-labelledby="pz-app-install-title" aria-describedby="pz-app-install-description">
        <button type="button" class="pz-app-close" aria-label="بستن پیشنهاد نصب" data-app-dismiss>×</button>
        <img class="pz-app-install-logo" src="<?php echo esc_url( pezeshket_app_icon_url( 192 ) ); ?>" width="64" height="64" alt="" loading="lazy">
        <div class="pz-app-install-copy">
            <h2 id="pz-app-install-title"><?php echo esc_html( $o['install_title'] ); ?></h2>
            <p id="pz-app-install-description"><?php echo esc_html( $o['install_description'] ); ?></p>
        </div>
        <div class="pz-app-install-guide" id="pz-app-install-guide" hidden>
            <p data-app-platform-guide></p>
            <ol>
                <li>منوی اشتراک‌گذاری <?php echo pezeshket_app_icon( 'download' ); ?> یا منوی مرورگر را باز کنید.</li>
                <li>«افزودن به صفحه اصلی» یا Add to Home Screen را انتخاب کنید.</li>
                <li>با انتخاب «افزودن»، پزشکت را روی صفحهٔ اصلی قرار دهید.</li>
            </ol>
        </div>
        <div class="pz-app-install-actions">
        <button class="pz-app-install-primary" type="button" data-app-prompt aria-controls="pz-app-install-guide" aria-expanded="false"><?php echo esc_html( $o['install_button'] ); ?></button>
        <button class="pz-app-install-dismiss" type="button" data-app-dismiss><?php echo esc_html( $o['dismiss_button'] ); ?></button>
        </div>
        <p class="pz-app-install-status" role="status" aria-live="polite"></p>
    </aside>
    <div class="pz-app-update" hidden role="status">نسخهٔ جدید پزشکت آماده است. <button type="button">به‌روزرسانی</button></div>
<?php endif; ?>
<?php if ( $preview ) : ?>
    <div class="pz-app-test" dir="rtl">
        <strong>آزمایش نصب</strong>
        <?php foreach ( array( 'compact' => 'پیش‌نمایش کارت نصب' ) as $mode => $label ) : ?>
            <button type="button" data-app-preview="<?php echo esc_attr( $mode ); ?>"><?php echo esc_html( $label ); ?></button>
        <?php endforeach; ?>
        <button type="button" data-app-reset>پاک کردن وضعیت محلی نصب</button>
        <span role="status"></span>
    </div>
<?php endif; ?>
