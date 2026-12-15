<?php
defined( 'ABSPATH' ) || exit;

get_header();

$term = get_queried_object();
$campaign = pezeshket_magazine_category_campaign( $term );
$description = get_the_archive_description();
$children = get_categories( array( 'parent' => $term->term_id, 'hide_empty' => false ) );
?>
<main id="content" class="pezeshket-magazine pezeshket-magazine--category" dir="rtl">
    <div class="pezeshket-shell__inner">
        <?php get_template_part( 'template-parts/magazine/topics' ); ?>

        <div class="pezeshket-magazine__archive-layout">
            <form class="pezeshket-category-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label class="screen-reader-text" for="category-article-search">جستجو در مقالات این دسته</label>
                <input id="category-article-search" type="search" name="s" placeholder="جستجو در مقالات ..." value="<?php echo esc_attr( get_search_query() ); ?>">
                <input type="hidden" name="cat" value="<?php echo esc_attr( $term->term_id ); ?>">
                <input type="hidden" name="post_type" value="post">
                <button type="submit" aria-label="جستجوی مقاله">⌕</button>
            </form>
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
                    <a class="pezeshket-category-magazine-link" href="<?php echo esc_url( pezeshket_magazine_url() ); ?>">مجله سلامتی پزشکت</a>
                    <h1>مقالات <?php echo esc_html( $term->name ); ?></h1>
                    <?php if ( $description ) : ?>
                        <?php echo wp_kses_post( $description ); ?>
                    <?php endif; ?>
                    <?php if ( $children ) : ?>
                        <nav class="pezeshket-category-children" aria-label="زیرشاخه‌های دسته">
                            <span>زیرشاخه‌ها:</span>
                            <?php foreach ( $children as $child ) : ?>
                                <a href="<?php echo esc_url( get_category_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a>
                            <?php endforeach; ?>
                        </nav>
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
                    <?php the_posts_pagination( array( 'prev_text' => '<span aria-label="صفحهٔ قبل">‹</span>', 'next_text' => '<span aria-label="صفحهٔ بعد">›</span>', 'mid_size' => 1, 'screen_reader_text' => 'صفحه‌بندی دسته‌بندی' ) ); ?>
                <?php else : ?>
                    <p class="pezeshket-magazine__empty">هنوز مقاله‌ای در این دسته منتشر نشده است.</p>
                <?php endif; ?>
            </div>

            <?php get_template_part( 'template-parts/magazine/category-sidebar', null, compact( 'term', 'campaign' ) ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
