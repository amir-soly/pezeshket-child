<?php
defined( 'ABSPATH' ) || exit;

$reviews = array(
    array( '۵.۰', 'نصفه شب برای دخترم به دکتر نیاز داشتم با یه دکتر عمومی در پزشکت صحبت کردم. اقای دکتر خیلی سریع راهنماییم کردن ممنون از سایت خوبتون.', 'محسن.الف', 'مرداد ۱۴۰۵' ),
    array( '۴.۵', 'من برای مشکل معده‌م چند بار مشاوره گرفتم. اینکه نیاز نبود تو اون شلوغی‌ها برم مطب و اینکه جواب‌دهی سریع بود، تجربه خوبی داشتم ...', 'نیلوفر', 'مرداد ۱۴۰۵' ),
    array( '۵.۰', 'برای مشاوره قبل از ازدواج از خدمات پزشکت استفاده کردیم. خیلی خوب بود که تونستیم هر دو آنلاین صحبت کنیم با مشاور.', 'ناشناس', 'تیر ۱۴۰۵' ),
    array( '۴.۳', 'به‌عنوان مادر دو تا پسر شیطون، واقعاً مشاوره روانشناسی کودک برام نجات‌دهنده بود. با کمک مشاور فهمیدم چجوری با پسرم بهتر ارتباط برقرار کنم. ممنون از تیم دلسوزتون.', 'سارا ادهمی', 'اردیبهشت ۱۴۰۵' ),
    array( '۴.۸', 'سلام ممنون از پزشکان خوبی که دارید برای بیماری پدرم تشخیص به موقع دادند و خداروشکر توانستیم به موقع اقدام کنیم', 'جواد', 'مرداد ۱۴۰۵' ),
);
?>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__reviews" data-pezeshket-carousel data-pezeshket-autoplay="5000" aria-labelledby="pezeshket-reviews">
    <div class="pezeshket-home__section-heading">
        <p>پزشکت در کنار شما ...</p>
        <h2 id="pezeshket-reviews">گوشه‌ای از دیدگاه کاربران</h2>
    </div>
    <div class="pezeshket-home__track pezeshket-home__review-list" id="pezeshket-review-list" data-pezeshket-track tabindex="0" aria-label="دیدگاه کاربران پزشکت" aria-describedby="pezeshket-review-help">
        <?php foreach ( $reviews as list( $rating, $review, $author, $date ) ) : ?>
            <figure class="pezeshket-home__review">
                <p class="pezeshket-home__rating">
                    <span><?php echo esc_html( $rating ); ?> <span class="screen-reader-text">از ۵</span></span>
                    <span class="pezeshket-home__stars" aria-hidden="true"><?php echo '۵.۰' === $rating ? '★★★★★' : '★★★★☆'; ?></span>
                </p>
                <blockquote><p><?php echo esc_html( $review ); ?></p></blockquote>
                <figcaption><strong><?php echo esc_html( $author ); ?></strong><span><?php echo esc_html( $date ); ?></span></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <?php get_template_part( 'template-parts/carousel-help', null, array( 'id' => 'pezeshket-review-help' ) ); ?>
    <?php get_template_part( 'template-parts/home/carousel-controls', null, array( 'track' => 'pezeshket-review-list', 'count' => count( $reviews ) ) ); ?>
</section>

<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__support" aria-labelledby="pezeshket-support">
    <h2 id="pezeshket-support">نیاز به مشاوره و راهنمایی دارید؟</h2>
    <p>کارشناسان ما در سریع‌ترین زمان ممکن پاسخگو و راهنمای شما هستند.</p>
    <a class="pezeshket-home__button pezeshket-home__button--pink" href="https://pezeshket.com/pages/contact/">درخواست راهنمایی</a>
</section>
