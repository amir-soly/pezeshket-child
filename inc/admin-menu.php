<?php
defined( 'ABSPATH' ) || exit;

/** Keep the theme's controls in one WordPress admin menu. */
function pezeshket_register_admin_menu() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    add_menu_page( 'مدیریت قالب پزشکت', 'پزشکت', 'manage_options', 'pezeshket-theme', 'pezeshket_theme_admin_dashboard', 'dashicons-heart', 59 );
    add_submenu_page( 'pezeshket-theme', 'مدیریت قالب پزشکت', 'نمای کلی', 'manage_options', 'pezeshket-theme', 'pezeshket_theme_admin_dashboard' );

    $GLOBALS['pezeshket_admin_page_hooks'] = array(
        'sliders' => add_submenu_page( 'pezeshket-theme', 'اسلایدرهای پزشکت', 'اسلایدرها و بنرها', 'manage_options', 'pezeshket-sliders', 'pezeshket_slider_admin' ),
        'app' => add_submenu_page( 'pezeshket-theme', 'تجربه اپلیکیشن پزشکت', 'وب‌اپ و منوی موبایل', 'manage_options', 'pezeshket-app', 'pezeshket_app_admin' ),
    );

    // These controls already use the native WordPress Customizer and theme mods.
    add_submenu_page( 'pezeshket-theme', 'پاپ‌آپ مشاوره پزشکت', 'پاپ‌آپ مشاوره', 'customize', 'customize.php?autofocus%5Bsection%5D=pezeshket_consultation_popup' );
    add_submenu_page( 'pezeshket-theme', 'فوتر پزشکت', 'فوتر', 'customize', 'customize.php?autofocus%5Bsection%5D=pezeshket_footer' );

    if ( current_user_can( 'unfiltered_html' ) ) {
        $GLOBALS['pezeshket_admin_page_hooks']['snippets'] = add_submenu_page( 'pezeshket-theme', 'کدهای اختصاصی پزشکت', 'کدهای اختصاصی', 'manage_options', 'pezeshket-custom-snippets', 'pezeshket_custom_snippets_page' );
    }
    $GLOBALS['pezeshket_admin_page_hooks']['tools'] = add_submenu_page( 'pezeshket-theme', 'ابزارهای سایت پزشکت', 'ابزارها و کش', 'manage_options', 'pezeshket-site-tools', 'pezeshket_site_tools_page' );
}
add_action( 'admin_menu', 'pezeshket_register_admin_menu' );

function pezeshket_theme_admin_dashboard() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $pages = array(
        array( 'اسلایدرها و بنرها', 'مدیریت بنرهای بالای هدر و زیر بخش اصلی صفحهٔ نخست.', 'admin.php?page=pezeshket-sliders' ),
        array( 'وب‌اپ و منوی موبایل', 'تنظیم منوی پایین، پیشنهاد نصب و تجربهٔ وب‌اپ.', 'admin.php?page=pezeshket-app' ),
        array( 'پاپ‌آپ مشاوره', 'تنظیم نمایش و لینک‌های پاپ‌آپ در سفارشی‌ساز.', 'customize.php?autofocus%5Bsection%5D=pezeshket_consultation_popup' ),
        array( 'فوتر', 'ویرایش اطلاعات تماس، لینک‌ها و تصاویر فوتر در سفارشی‌ساز.', 'customize.php?autofocus%5Bsection%5D=pezeshket_footer' ),
    );
    if ( current_user_can( 'unfiltered_html' ) ) {
        $pages[] = array( 'کدهای اختصاصی', 'مدیریت اسکریپت‌ها، HTML و CSS اختصاصی.', 'admin.php?page=pezeshket-custom-snippets' );
    }
    if ( function_exists( 'pz_push_admin_page' ) ) {
        $pages[] = array( 'پوش نوتیفیکیشن', 'مدیریت اعلان‌های مقاله، کمپین و مشاوره.', 'admin.php?page=pezeshket-push' );
    }
    $pages[] = array( 'ابزارها و کش', 'تنظیم پاپ‌آپ لینک و تازه‌سازی دستی کش قالب.', 'admin.php?page=pezeshket-site-tools' );
    ?>
    <div class="wrap" dir="rtl">
        <h1>مدیریت قالب پزشکت</h1>
        <p>تنظیمات قالب را از بخش‌های زیر مدیریت کنید.</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;max-width:1100px;margin-top:24px">
            <?php foreach ( $pages as list( $title, $description, $path ) ) : ?>
                <div style="background:#fff;border:1px solid #dce5ec;border-radius:12px;padding:20px">
                    <h2 style="margin-top:0"><?php echo esc_html( $title ); ?></h2>
                    <p><?php echo esc_html( $description ); ?></p>
                    <a class="button button-primary" href="<?php echo esc_url( admin_url( $path ) ); ?>">باز کردن</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
