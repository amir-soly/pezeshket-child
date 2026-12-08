<?php
defined( 'ABSPATH' ) || exit;

$images = get_theme_file_uri( 'assets/images/article/' );
$position = $args['position'];
$fallback = ! empty( $args['fallback'] );
?>

<?php if ( 'inline' === $position && $args['campaign'] ) : ?>
    <div class="pezeshket-article__banner pezeshket-article__banner--consultation"<?php echo $fallback ? ' data-pezeshket-article-banner="consultation"' : ''; ?> role="complementary" aria-label="مشاورهٔ زنان و زایمان">
        <h2>درگیر این مشکلی یا سؤالی داری؟</h2>
        <div class="pezeshket-article__banner-copy">همین حالا، فوری و آنلاین، مشاورتو با متخصص زنان و زایمان بگیر.</div>
        <div class="pezeshket-article__consultation-footer">
            <img src="<?php echo esc_url( $images . 'midwifery-doctors.png' ); ?>" width="200" height="56" alt="" loading="lazy" decoding="async">
            <small>بیش از ۱۱۲ پزشک آنلاین و آماده پاسخگویی</small>
            <a class="pezeshket-article__button" href="<?php echo esc_url( $args['campaign']['inline_url'] ); ?>">دریافت مشاوره <span aria-hidden="true">←</span></a>
        </div>
    </div>
<?php elseif ( in_array( $position, array( 'shop', 'shop-contact' ), true ) ) : ?>
    <?php $contact = 'shop-contact' === $position && '' !== pezeshket_article_shop_lead_token(); ?>
    <div class="pezeshket-article__banner pezeshket-article__banner--shop"<?php if ( $fallback ) : ?> data-pezeshket-article-banner="<?php echo esc_attr( $position ); ?>"<?php endif; ?> role="complementary" aria-label="فروشگاه سلامتی پزشکت">
        <img src="<?php echo esc_url( $images . 'pharmacy.webp' ); ?>" width="228" height="152" alt="" loading="lazy" decoding="async">
        <div class="pezeshket-article__shop-content">
            <?php if ( $contact ) : ?>
                <div class="pezeshket-article__banner-copy">برای آشنایی با محصولات سلامت و مراقبت و دریافت راهنمایی، شماره‌تان را ثبت کنید تا با شما تماس بگیریم. برای اطلاعات بیشتر دربارهٔ <a href="https://5040.ir/product/%da%86%d8%a7%db%8c-%d8%b3%d8%a8%d8%b2-%d8%a7%d9%85%db%8c%d8%b1%d8%a7%d8%b9%d9%84%d9%85/">چای سبز</a> و سایر محصولات، روی لینک کلیک کنید.</div>
                <form class="pezeshket-article__shop-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-pezeshket-shop-form>
                    <input type="hidden" name="action" value="pezeshket_article_shop_lead">
                    <input type="hidden" name="_ajax_nonce" value="<?php echo esc_attr( wp_create_nonce( 'pezeshket_article_shop_lead' ) ); ?>">
                    <input type="tel" name="phone" aria-label="شماره تماس" autocomplete="tel-national" inputmode="numeric" placeholder="شماره تماس" required>
                    <button class="pezeshket-article__button" type="submit">ثبت شماره تماس</button>
                    <div role="status" data-pezeshket-shop-status hidden></div>
                </form>
            <?php else : ?>
                <div class="pezeshket-article__banner-copy">برای آشنایی با محصولات سلامت و مراقبت و دریافت راهنمایی، محصولات فروشگاه را ببینید.</div>
                <a class="pezeshket-article__button" href="<?php echo esc_url( pezeshket_article_shop_url() ); ?>">مشاهدهٔ محصولات <span aria-hidden="true">←</span></a>
            <?php endif; ?>
        </div>
    </div>
<?php elseif ( 'before-faq' === $position ) : ?>
    <a class="pezeshket-article__ending-banner" href="https://web.pezeshket.com/app/advisers/?custom=Site-TmashunderP">
        <img src="<?php echo esc_url( $images . 'consultation-before-faq.webp' ); ?>" width="2520" height="411" alt="ویزیت آنلاین ۲۴ ساعته پزشکت؛ دریافت مشاوره" loading="lazy" decoding="async">
    </a>
<?php elseif ( 'support' === $position ) : ?>
    <div class="pezeshket-article__support" aria-label="راهنمایی و مشاوره">
        <h2>نیاز به مشاوره و راهنمایی دارید؟</h2>
        <p>کارشناسان ما در سریع‌ترین زمان ممکن پاسخگو و راهنمای شما هستند.</p>
        <a class="pezeshket-article__button" href="https://pezeshket.com/pages/contact/">درخواست راهنمایی</a>
    </div>
    <a class="pezeshket-article__mobile-consultation" href="https://web.pezeshket.com/app/advisers/?custom=Site-TmashunderP">
        <strong>همین حالا با پزشکت مشورت کن!</strong>
        <span>شروع گفتگو ←</span>
    </a>
<?php endif; ?>
