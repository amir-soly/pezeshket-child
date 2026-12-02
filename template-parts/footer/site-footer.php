<?php
defined( 'ABSPATH' ) || exit;

$settings = array();
foreach ( pezeshket_footer_settings() as $key => $setting ) {
    $settings[ $key ] = get_theme_mod( 'pezeshket_footer_' . $key, $setting[1] );
}

$links = array(
    'footer-medical' => array(
        'تخصص‌های پزشکی' => home_url( '/doctors-online/' ),
        'پزشکان آنلاین' => 'https://web.pezeshket.com/app/advisers/?custom=footerSite',
        'پزشکان برتر' => home_url( '/team/' ),
        'پزشکگرام' => 'https://social.pezeshket.com/app/social/social',
    ),
    'footer-services' => array(
        'مشاوره روانشناسی' => home_url( '/بهترین-مشاوره-روانشناسی/' ),
        'آزمایش در محل' => home_url( '/آزمایش-در-محل/' ),
        'ویزیت در منزل' => home_url( '/ویزیت-در-منزل/' ),
        'خدمات داروخانه' => home_url( '/فروشگاه-سلامتی/' ),
    ),
    'footer-guide' => array(
        'راهنمای اپلیکیشن' => home_url( '/آموزش-اپ-پزشکت/' ),
        'قوانین و مقررات' => home_url( '/terms-and-conditions/' ),
        'سوالات متداول' => home_url( '/faq/' ),
        'ثبت‌نام پزشک' => home_url( '/ثبت-نام-پزشکت/' ),
    ),
    'footer-links' => array(
        'مجله سلامتی' => home_url( '/magazine/' ),
        'همکاری سازمانی' => home_url( '/همکاری-با-ما/' ),
        'درباره پزشکت' => home_url( '/pages/about/' ),
        'تماس با ما' => home_url( '/pages/contact/' ),
    ),
    'footer-social' => array(
        'آپارات' => 'https://www.aparat.com/m.pezeshket',
        'یوتیوب' => 'https://www.youtube.com/@Pezeshketapplication',
        'لینکدین' => 'https://www.linkedin.com/company/pezeshket-app/',
        'اینستاگرام' => 'https://www.instagram.com/pezeshket',
        'تلگرام' => 'https://t.me/pezeshket',
    ),
);
$menu_titles = pezeshket_footer_menus();
$phone = strtr( $settings['phone'], array_combine( preg_split( '//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY ), str_split( '01234567890123456789' ) ) );
$phone_url = 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
$logo = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) ?: get_theme_file_uri( 'assets/images/pezeshket-logo.svg' );
?>

<footer class="pezeshket-footer" dir="rtl">
    <div class="pezeshket-footer__inner">
        <div class="pezeshket-footer__identity">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img class="pezeshket-footer__logo" src="<?php echo esc_url( $logo ); ?>" width="152" height="40" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy" decoding="async">
            </a>
            <p><?php echo esc_html( $settings['description'] ); ?></p>
            <?php if ( $settings['phone'] ) : ?>
                <a class="pezeshket-footer__contact" href="<?php echo esc_url( $phone_url ); ?>"><span>پاسخگو و راهنمای شما:</span> <bdi dir="ltr"><?php echo esc_html( strtr( $phone, array( '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹' ) ) ); ?></bdi></a>
            <?php endif; ?>
            <?php if ( $settings['email'] ) : ?>
                <a class="pezeshket-footer__contact" href="<?php echo esc_url( 'mailto:' . $settings['email'] ); ?>"><span>پست الکترونیک:</span> <bdi dir="ltr"><?php echo esc_html( $settings['email'] ); ?></bdi></a>
            <?php endif; ?>
        </div>

        <div class="pezeshket-footer__directory">
            <?php foreach ( $links as $location => $items ) : ?>
                <?php if ( 'footer-social' === $location ) { continue; } ?>
                <nav aria-label="<?php echo esc_attr( $menu_titles[ $location ] ); ?>">
                    <h2><?php echo esc_html( $menu_titles[ $location ] ); ?></h2>
                    <?php get_template_part( 'template-parts/footer/menu', null, compact( 'location', 'items' ) ); ?>
                </nav>
            <?php endforeach; ?>
            <?php get_template_part( 'template-parts/footer/app', null, $settings ); ?>

        </div>

        <nav class="pezeshket-footer__social" aria-label="شبکه‌های اجتماعی">
            <p>صفحات ما را دنبال کنید:</p>
            <?php get_template_part( 'template-parts/footer/menu', null, array( 'location' => 'footer-social', 'items' => $links['footer-social'] ) ); ?>
        </nav>

        <div class="pezeshket-footer__badges">
            <p>گواهی‌ها و تأییدیه‌های پزشکت:</p>
            <ul>
                <?php foreach ( pezeshket_footer_badges() as $index => list( $file, $label, $default_url ) ) : ?>
                    <?php
                    $id = (int) get_theme_mod( 'pezeshket_footer_badge_' . $index );
                    $url = get_theme_mod( 'pezeshket_footer_badge_' . $index . '_url', $default_url );
                    $image = $id ? wp_get_attachment_image( $id, 'thumbnail', false, array( 'loading' => 'lazy' ) ) : '';
                    if ( ! $image && $file ) {
                        $image = sprintf( '<img src="%s" width="71" height="71" alt="%s" loading="lazy" decoding="async">', esc_url( get_theme_file_uri( 'assets/images/footer/' . $file ) ), esc_attr( $label ) );
                    }
                    if ( ! $image ) { continue; }
                    ?>
                    <li>
                        <?php if ( $url ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $label ?: 'مشاهدهٔ گواهی پزشکت' ); ?>"><?php echo $image; ?></a>
                        <?php else : ?>
                            <?php echo $image; ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="pezeshket-footer__bar">
        <div class="pezeshket-footer__bar-inner">
            <span class="pezeshket-footer__support">نیاز به پشتیبانی دارید؟ <a href="<?php echo esc_url( $settings['phone'] ? $phone_url : home_url( '/pages/contact/' ) ); ?>">با ما در ارتباط باشید.</a></span>
            <span class="pezeshket-footer__copyright"><?php echo esc_html( $settings['copyright'] ); ?></span>
        </div>
    </div>
</footer>
