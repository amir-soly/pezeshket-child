<?php
defined( 'ABSPATH' ) || exit;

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

$specialties = array(
    array( 'داخلی', 'internal.webp', 15, 'intsite' ),
    array( 'روانشناسی', 'mental-health.png', 10, 'psysite' ),
    array( 'پوست و مو', 'skin.webp', 21, 'postvamosite' ),
    array( 'زنان و زایمان', 'obgyn.webp', 9, 'zananvazaymansite' ),
    array( 'تغذیه', 'nutrition.webp', 20, 'taghziyesite' ),
    array( 'کودکان', 'children.webp', 3, 'kodakansite' ),
    array( 'مغز و اعصاب', 'neurology.webp', 25, 'magzoasabsite' ),
    array( 'دامپزشکی', 'veterinary.webp', 41, 'dampezsite' ),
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

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__campaign" aria-label="پیشنهادهای پزشکت">
    <a class="pezeshket-home__campaign-desktop" href="https://web.pezeshket.com/app/advisers?custom=site-banner-shab">
        <img src="<?php echo esc_url( $assets . 'campaign.webp' ); ?>" width="1260" height="255" alt="مشاوره با پزشکان و روانشناسان پزشکت از ۱۲ شب تا ۸ صبح" loading="lazy" decoding="async">
    </a>
    <div class="pezeshket-home__campaign-mobile" data-home-carousel>
        <div class="pezeshket-home__track" id="pezeshket-campaigns" data-home-track tabindex="0" aria-label="بنرهای پزشکت">
            <a href="https://web.pezeshket.com/app/advisers?custom=site-banner-onyas">
                <img src="<?php echo esc_url( $assets . 'campaign-mobile.webp' ); ?>" width="1659" height="948" alt="مشاوره با پزشکان و روانشناسان پزشکت از ۱۲ شب تا ۸ صبح" loading="lazy" decoding="async">
            </a>
            <a href="https://pezeshket.com/فروشگاه-سلامتی/">
                <img src="<?php echo esc_url( $assets . 'campaign-shop-mobile.webp' ); ?>" width="700" height="400" alt="پیشنهاد فروشگاه سلامتی پزشکت" loading="lazy" decoding="async">
            </a>
        </div>
        <?php get_template_part( 'template-parts/home/dots', null, array( 'track' => 'pezeshket-campaigns', 'count' => 2 ) ); ?>
    </div>
</section>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__specialties" aria-labelledby="pezeshket-specialties">
    <div class="pezeshket-home__section-heading">
        <p>بیش از ۸۰ تخصص درمانی</p>
        <h2 id="pezeshket-specialties">به چه تخصصی نیاز دارید؟</h2>
    </div>
    <ul class="pezeshket-home__specialty-list">
        <?php foreach ( $specialties as list( $title, $image, $skill, $campaign ) ) : ?>
            <?php $url = add_query_arg( array( 'skill' => $skill, 'custom' => $campaign ), 'https://web.pezeshket.com/app/advisers' ); ?>
            <li>
                <a href="<?php echo esc_url( $url ); ?>">
                    <img src="<?php echo esc_url( $assets . $image ); ?>" width="110" height="110" alt="" loading="lazy" decoding="async">
                    <?php echo esc_html( $title ); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="pezeshket-home__all" href="https://pezeshket.com/doctors-online/">مشاهده همه <span aria-hidden="true">←</span></a>
</section>
