<?php
defined( 'ABSPATH' ) || exit;

get_header();

$term = get_queried_object();
$campaign = pezeshket_magazine_category_campaign( $term );
$description = get_the_archive_description();
?>
<main id="content" class="pezeshket-magazine pezeshket-magazine--category" dir="rtl">
    <div class="pezeshket-shell__inner">
        <?php get_template_part( 'template-parts/magazine/topics' ); ?>

        <div class="pezeshket-magazine__archive-layout">
            <div class="pezeshket-magazine__archive">
                <nav class="pezeshket-magazine__breadcrumbs" aria-label="مسیر دسته‌بندی">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
                    <span aria-hidden="true">›</span>
                    <a href="<?php echo esc_url( pezeshket_magazine_url() ); ?>">مجله سلامتی</a>
                    <?php foreach ( array_reverse( get_ancestors( $term->term_id, 'category' ) ) as $ancestor_id ) : ?>
                        <span aria-hidden="true">›</span>
                        <a href="<?php echo esc_url( get_category_link( $ancestor_id ) ); ?>"><?php echo esc_html( get_cat_name( $ancestor_id ) ); ?></a>
                    <?php endforeach; ?>
                    <span aria-hidden="true">›</span>
                    <span aria-current="page"><?php echo esc_html( $term->name ); ?></span>
                </nav>
                <header class="pezeshket-magazine__archive-heading">
                    <h1>مقالات <?php echo esc_html( $term->name ); ?></h1>
                    <?php if ( $description ) : ?>
                        <?php echo wp_kses_post( $description ); ?>
                    <?php endif; ?>
                    <?php if ( ! empty( $campaign['archive_url'] ) ) : ?>
                        <a class="pezeshket-magazine__more" href="<?php echo esc_url( $campaign['archive_url'] ); ?>"><?php echo esc_html( $campaign['archive_label'] ); ?></a>
                    <?php endif; ?>
                </header>

                <?php if ( have_posts() ) : ?>
                    <div class="pezeshket-magazine__cards pezeshket-magazine__cards--archive">
                        <?php while ( have_posts() ) : ?>
                            <?php
                            the_post();
                            get_template_part( 'template-parts/magazine/card', null, array( 'post' => get_post(), 'variant' => 'archive', 'eager' => 0 === $GLOBALS['wp_query']->current_post ) );
                            ?>
                        <?php endwhile; ?>
                    </div>
                    <?php the_posts_pagination( array( 'prev_text' => 'صفحهٔ قبل', 'next_text' => 'صفحهٔ بعد', 'screen_reader_text' => 'صفحه‌بندی دسته‌بندی' ) ); ?>
                <?php else : ?>
                    <p class="pezeshket-magazine__empty">هنوز مقاله‌ای در این دسته منتشر نشده است.</p>
                <?php endif; ?>
            </div>

            <?php get_template_part( 'template-parts/article/sidebar', null, array(
                'post_id' => 0,
                'categories' => array( $term ),
                'campaign' => $campaign,
            ) ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
