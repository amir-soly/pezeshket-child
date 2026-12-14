<?php
defined( 'ABSPATH' ) || exit;

$assets = get_theme_file_uri( 'assets/images/home/' );
$benefits = array(
    array( 'خدمات شبانه‌روزی', 'در مشاوره‌های غیرحضوری', 'hours.svg' ),
    array( 'مقرون به صرفه', 'صرفه‌جویی در زمان و هزینه‌ها', 'wallet.svg' ),
    array( 'پشتیبانی ۲۴ ساعته', 'در دسترس پزشکان و کاربران', 'support-team.svg' ),
    array( 'حفظ محرمانگی', 'گفت‌وگوها و مدارک پزشکی', 'privacy.svg' ),
    array( 'بیمهٔ تکمیلی', 'امکان استفاده از بیمهٔ تکمیلی', 'insurance.svg' ),
);
$partnerships = array(
    array( 'join', 'ثبت‌نام پزشک و عضویت در جامعه پزشکان و مشاوران پزشکت', 'https://pezeshket.com/ثبت-نام-پزشکت/' ),
    array( 'business', 'همکاری با پزشکت و استفاده از خدمات سازمانی', 'https://pezeshket.com/همکاری-با-ما/' ),
);
?>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__mission" aria-labelledby="pezeshket-mission">
    <div class="pezeshket-home__mission-content">
        <p>در مسیر توسعه سلامتی</p>
        <h2 id="pezeshket-mission">رسالت پزشکت؛ برای ایرانیان جهان</h2>
        <div class="pezeshket-home__mission-copy">
            <p>مفتخریم که توانسته‌ایم این امکان را برای ایرانیان فراهم کنیم که در صورت نیاز به‌صورت ۲۴ ساعته و در لحظه با بیش از ۶ هزار پزشک، پیراپزشک، دامپزشک و هزاران مشاور متخصص در تمام زمینه‌های مربوط به حوزه سلامت، ارتباط مستقیم و آنلاین داشته باشند.</p>
        </div>
        <div class="pezeshket-home__actions">
            <a class="pezeshket-home__button pezeshket-home__button--white" href="https://pezeshket.com/pages/about/">آشنایی بیشتر با ما</a>
            <a class="pezeshket-home__button pezeshket-home__button--outline" href="https://web.pezeshket.com/app/?custom=Site-midpage-download">دانلود اپلیکیشن</a>
        </div>
    </div>
    <picture class="pezeshket-home__mission-art">
        <source media="(max-width: 767px)" srcset="<?php echo esc_url( $assets . 'app-mobile.webp' ); ?>" width="700" height="536">
        <img src="<?php echo esc_url( $assets . 'app-optimized.webp' ); ?>" width="623" height="495" alt="نمای اپلیکیشن پزشکت" loading="lazy" decoding="async">
    </picture>
</section>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__benefits" aria-labelledby="pezeshket-benefits">
    <div class="pezeshket-home__section-heading">
        <p>چرا پزشکت؟</p>
        <h2 id="pezeshket-benefits">برای انتخاب ما تردیدی نیست!</h2>
    </div>
    <p>سلامتی مهم‌ترین دارایی هر انسانی‌ست و باید برای حفظ و ارتقای آن بهترین امکانات را انتخاب کرد. می‌کوشیم برای شما بهترین باشیم.</p>
    <ul class="pezeshket-home__benefit-list">
        <?php foreach ( $benefits as list( $title, $description, $icon ) ) : ?>
            <li>
                <img src="<?php echo esc_url( $assets . $icon ); ?>" width="24" height="24" alt="" loading="lazy" decoding="async">
                <strong><?php echo esc_html( $title ); ?></strong>
                <span><?php echo esc_html( $description ); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__partnership" data-pezeshket-carousel data-pezeshket-autoplay="3000" aria-label="همکاری با پزشکت">
    <div class="pezeshket-home__track pezeshket-home__banner-track" id="pezeshket-partnerships" data-pezeshket-track tabindex="0" aria-label="فرصت‌های همکاری" aria-describedby="pezeshket-partnership-help">
        <?php foreach ( $partnerships as list( $asset, $label, $url ) ) : ?>
            <a href="<?php echo esc_url( $url ); ?>">
                <picture>
                    <source media="(max-width: 767px)" srcset="<?php echo esc_url( $assets . $asset . '-mobile.webp' ); ?>" width="913" height="356">
                    <img src="<?php echo esc_url( $assets . $asset . '.webp' ); ?>" width="2402" height="424" alt="<?php echo esc_attr( $label ); ?>" loading="lazy" decoding="async">
                </picture>
            </a>
        <?php endforeach; ?>
    </div>
    <?php get_template_part( 'template-parts/carousel-help', null, array( 'id' => 'pezeshket-partnership-help' ) ); ?>
</section>
