<?php
defined( 'ABSPATH' ) || exit;
?>

<?php if ( 'inline' === $args['position'] && $args['campaign'] ) : ?>
    <aside class="pezeshket-article__banner pezeshket-article__banner--consultation" data-pezeshket-article-banner aria-label="مشاورهٔ زنان و زایمان">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/midwifery-doctors.png' ) ); ?>" width="200" height="56" alt="" loading="lazy" decoding="async">
        <div>
            <h2>درگیر این مشکلی یا سؤالی داری؟</h2>
            <p>همین حالا آنلاین با متخصص زنان و زایمان مشورت کن.</p>
        </div>
        <a class="pezeshket-article__button" href="<?php echo esc_url( $args['campaign']['inline_url'] ); ?>">دریافت مشاوره</a>
    </aside>
<?php elseif ( 'shop' === $args['position'] ) : ?>
    <aside class="pezeshket-article__banner pezeshket-article__banner--shop" aria-label="فروشگاه سلامتی پزشکت">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/pharmacy.webp' ) ); ?>" width="228" height="152" alt="" loading="lazy" decoding="async">
        <p>برای آشنایی با محصولات سلامت و مراقبت، فروشگاه سلامتی پزشکت را ببینید.</p>
        <a class="pezeshket-article__button" href="https://pezeshket.com/فروشگاه-سلامتی/">مشاهدهٔ محصولات</a>
    </aside>
<?php elseif ( 'support' === $args['position'] ) : ?>
    <aside class="pezeshket-article__support" aria-label="راهنمایی و مشاوره">
        <h2>نیاز به مشاوره و راهنمایی دارید؟</h2>
        <p>کارشناسان ما در سریع‌ترین زمان ممکن پاسخگو و راهنمای شما هستند.</p>
        <a class="pezeshket-article__button" href="https://pezeshket.com/pages/contact/">درخواست راهنمایی</a>
    </aside>
    <a class="pezeshket-article__mobile-consultation" href="https://web.pezeshket.com/app/advisers/?custom=Site-TmashunderP">
        <strong>همین حالا با پزشکت مشورت کن!</strong>
        <span>شروع گفتگو ←</span>
    </a>
<?php endif; ?>
