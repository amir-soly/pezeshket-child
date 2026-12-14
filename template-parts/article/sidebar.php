<?php
defined( 'ABSPATH' ) || exit;

$doctors = pezeshket_article_doctors_html();
$campaign = $args['campaign'];
?>

<aside class="pezeshket-article__sidebar" aria-label="بخش‌های تکمیلی مقاله">
    <?php if ( '' !== $doctors ) : ?>
        <div class="pezeshket-article__doctors">
            <?php echo $doctors; // Rendered by the existing doctors shortcode. ?>
        </div>
    <?php else : ?>
        <div class="pezeshket-article__side-card pezeshket-article__doctors-fallback">
            <h2>پزشکان آنلاین</h2>
            <a class="pezeshket-article__button" href="<?php echo esc_url( $campaign['sidebar_url'] ?? 'https://web.pezeshket.com/app/advisers/' ); ?>">دریافت مشاوره</a>
        </div>
    <?php endif; ?>

    <?php if ( $campaign ) : ?>
        <a class="pezeshket-article__sidebar-banner" href="<?php echo esc_url( $campaign['sidebar_url'] ); ?>">
            <img
                src="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/midwifery.webp' ) ); ?>"
                srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/midwifery-360.webp' ) ); ?> 360w, <?php echo esc_url( get_theme_file_uri( 'assets/images/article/midwifery-720.webp' ) ); ?> 720w, <?php echo esc_url( get_theme_file_uri( 'assets/images/article/midwifery.webp' ) ); ?> 880w"
                sizes="(max-width: 740px) calc(100vw - 40px), (max-width: 1024px) 700px, (max-width: 1300px) 300px, 357px"
                width="880"
                height="394"
                alt="مشاوره با متخصص زنان و زایمان"
                loading="lazy"
                decoding="async"
            >
        </a>
    <?php endif; ?>

    <?php get_template_part( 'template-parts/article/featured', null, $args ); ?>
    <?php get_template_part( 'template-parts/article/categories' ); ?>
</aside>
