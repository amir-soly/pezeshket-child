<?php
defined( 'ABSPATH' ) || exit;

$specialties = pezeshket_home_specialties();
$assets = get_theme_file_uri( 'assets/images/home/' );
$services = array(
    array( 'مشاوره پزشکی', 'مشاهده پزشکان', 'https://web.pezeshket.com/app/categories/?custom=Site-Ticons-moshavere', 'medical.webp', 'medical-mobile.png' ),
    array( 'مشاوره روانشناسی', 'مشاهده مشاوران', 'https://web.pezeshket.com/app/advisers?skill=10&skill=11&&custom=site-Ravanmain', 'psychology.png', 'psychology-mobile.png' ),
    array( 'پکیج‌های مشاوره', 'مشاهده پکیج‌ها', 'https://web.pezeshket.com/app/package-list/?custom=site-packages', 'packages.png', 'packages-mobile.png' ),
    array( 'فروشگاه سلامتی', 'مشاهدهٔ محصولات', 'https://pezeshket.com/فروشگاه-سلامتی/', 'shop.png', 'shop-mobile.webp' ),
    array( 'خدمات دامپزشکی', 'مشاهده دامپزشکان', 'https://web.pezeshket.com/app/advisers?skill=41&custom=Site-hero-Dampez', 'vet.webp', 'vet-mobile.webp' ),
    array( 'ویزیت در منزل', 'ثبت درخواست', 'https://pezeshket.com/ویزیت-در-منزل/', 'home-visit.png', '' ),
    array( 'خدمات سازمانی', 'ثبت درخواست', 'https://pezeshket.com/همکاری-با-ما/', 'organization.webp', 'organization-mobile.webp' ),
);
?>

<nav class="pezeshket-shell__inner pezeshket-home__services" aria-label="خدمات پزشکت">
    <ul class="pezeshket-home__service-list">
        <?php foreach ( $services as list( $title, $action, $url, $image, $mobile ) ) : ?>
            <li class="<?php echo '' === $mobile ? 'pezeshket-home__service--desktop' : ''; ?>">
                <a class="pezeshket-home__service" href="<?php echo esc_url( $url ); ?>">
                    <picture>
                        <?php if ( '' !== $mobile ) : ?>
                            <source media="(max-width: 767px)" srcset="<?php echo esc_url( $assets . $mobile ); ?>">
                        <?php endif; ?>
                        <img src="<?php echo esc_url( $assets . $image ); ?>" width="75" height="75" alt="" decoding="async">
                    </picture>
                    <strong><?php echo esc_html( $title ); ?>
                        <?php if ( 'medical.webp' === $image ) : ?><small> (همراه نسخه)</small><?php endif; ?>
                    </strong>
                    <span><?php echo esc_html( $action ); ?> <span aria-hidden="true">‹</span></span>
                    <?php if ( 'organization.webp' === $image ) : ?><span class="pezeshket-home__badge">ویژه</span><?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li class="pezeshket-home__service--mobile">
            <a class="pezeshket-home__service" href="https://web.pezeshket.com/app/advisers?skill=15&amp;accepting=HOME_CARE&amp;custom=site-main">
                <img src="<?php echo esc_url( $assets . 'home-visit-mobile.webp' ); ?>" width="75" height="75" alt="" decoding="async">
                <strong>خدمات در منزل</strong>
            </a>
        </li>
    </ul>
</nav>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__campaign" data-pezeshket-carousel data-pezeshket-autoplay="5000" aria-label="پیشنهادهای پزشکت">
    <div class="pezeshket-home__track pezeshket-home__banner-track" id="pezeshket-campaigns" data-pezeshket-track tabindex="0" aria-label="بنرهای پزشکت" aria-describedby="pezeshket-campaign-help">
        <a href="https://web.pezeshket.com/app/advisers?custom=site-banner-shab" data-pezeshket-mobile-href="https://web.pezeshket.com/app/advisers?custom=site-banner-onyas">
            <picture>
                <source media="(max-width: 767px)" srcset="<?php echo esc_url( $assets . 'campaign-mobile-700.webp' ); ?> 700w, <?php echo esc_url( $assets . 'campaign-mobile.webp' ); ?> 1659w" sizes="calc(100vw - 40px)" width="700" height="400">
                <img src="<?php echo esc_url( $assets . 'campaign-compact.webp' ); ?>" width="1260" height="255" alt="مشاوره با پزشکان و روانشناسان پزشکت از ۱۲ شب تا ۸ صبح" loading="lazy" data-no-lazy="1" decoding="async">
            </picture>
        </a>
        <a href="https://pezeshket.com/فروشگاه-سلامتی/">
            <picture>
                <source media="(max-width: 767px)" srcset="<?php echo esc_url( $assets . 'campaign-shop-mobile.webp' ); ?>" width="700" height="400">
                <img src="<?php echo esc_url( $assets . 'campaign-shop-1280.webp' ); ?>" srcset="<?php echo esc_url( $assets . 'campaign-shop-1280.webp' ); ?> 1280w, <?php echo esc_url( $assets . 'campaign-shop.webp' ); ?> 2520w" sizes="(max-width: 1312px) calc(100vw - 32px), 1280px" width="1280" height="259" alt="پیشنهاد روز مادر در فروشگاه سلامتی پزشکت" loading="lazy" decoding="async">
            </picture>
        </a>
    </div>
    <?php get_template_part( 'template-parts/carousel-help', null, array( 'id' => 'pezeshket-campaign-help' ) ); ?>
</section>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__specialties" data-pezeshket-carousel aria-labelledby="pezeshket-specialties">
    <div class="pezeshket-home__section-heading">
        <p>بیش از ۸۰ تخصص درمانی</p>
        <h2 id="pezeshket-specialties">به چه تخصصی نیاز دارید؟</h2>
    </div>
    <ul class="pezeshket-home__track pezeshket-home__specialty-list" id="pezeshket-specialty-list" data-pezeshket-track aria-label="تخصص‌های پزشکی">
        <?php foreach ( $specialties as list( $title, $image, $skill, $campaign ) ) : ?>
            <?php $url = pezeshket_home_specialty_url( $skill, $campaign ); ?>
            <li>
                <a href="<?php echo esc_url( $url ); ?>">
                    <img src="<?php echo esc_url( $assets . $image ); ?>" width="110" height="110" alt="" loading="lazy" decoding="async">
                    <?php echo esc_html( $title ); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php get_template_part( 'template-parts/home/carousel-controls', null, array( 'track' => 'pezeshket-specialty-list' ) ); ?>
    <a class="pezeshket-home__all" href="https://pezeshket.com/doctors-online/">مشاهده همه <span aria-hidden="true">←</span></a>
</section>
