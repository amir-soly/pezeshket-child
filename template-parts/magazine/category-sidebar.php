<?php
defined( 'ABSPATH' ) || exit;
$topics = pezeshket_magazine_topics();
$images = get_theme_file_uri( 'assets/images/magazine/' );
?>
<aside class="pezeshket-category-sidebar" aria-label="مشاوره و دسته‌بندی مقالات">
    <?php $doctors = pezeshket_article_doctors_html(); ?>
    <?php if ( $doctors ) : ?>
        <div class="pezeshket-category-doctors">
            <?php echo $doctors; // Rendered by the site's doctors shortcode. ?>
        </div>
    <?php endif; ?>
    <a href="<?php echo esc_url( 'https://web.pezeshket.com/app/questions/?custom=questionSite' ); ?>">
        <img src="<?php echo esc_url( $images . 'category-questions.webp' ); ?>" width="1024" height="250" alt="مشاوره رایگان پزشکی؛ پرسش و پاسخ" loading="lazy" decoding="async">
    </a>
    <a class="pezeshket-category-online" href="https://web.pezeshket.com/app/advisers?custom=Site-sidebar-doctors">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pezeshket-logo.svg' ) ); ?>" width="54" height="54" alt="" loading="lazy">
        <span>گفتگو با پزشکان برتر</span><span aria-hidden="true">‹</span>
    </a>
    <?php get_template_part( 'template-parts/magazine/directory', null, compact( 'topics' ) ); ?>
</aside>
