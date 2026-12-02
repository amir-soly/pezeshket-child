<?php
defined( 'ABSPATH' ) || exit;

$desktop = wp_get_attachment_image_url( (int) get_theme_mod( 'pezeshket_footer_app_image' ), 'large' );
$mobile = wp_get_attachment_image_url( (int) get_theme_mod( 'pezeshket_footer_app_mobile_image' ), 'large' );
?>

<div class="pezeshket-footer__app">
    <h2><span class="pezeshket-footer__app-desktop">نصب اپلیکیشن</span><span class="pezeshket-footer__app-mobile">دریافت اپلیکیشن</span></h2>
    <a class="pezeshket-footer__app-desktop" href="<?php echo esc_url( $args['app_url'] ); ?>">
        <img src="<?php echo esc_url( $desktop ?: get_theme_file_uri( 'assets/images/footer/download-qrcode-pezeshket.webp' ) ); ?>" width="500" height="263" alt="دانلود اپلیکیشن پزشکت" loading="lazy" decoding="async">
    </a>
    <a class="pezeshket-footer__app-mobile" href="<?php echo esc_url( $args['app_mobile_url'] ); ?>">
        <img src="<?php echo esc_url( $mobile ?: get_theme_file_uri( 'assets/images/footer/download-qrcode-pezeshket-mobile.webp' ) ); ?>" width="700" height="153" alt="دانلود اپلیکیشن پزشکت" loading="lazy" decoding="async">
    </a>
</div>
