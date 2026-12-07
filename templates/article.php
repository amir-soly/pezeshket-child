<?php
/**
 * Template Name: مقاله پزشکت
 * Template Post Type: post
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();
    $post_id = get_the_ID();
    $categories = get_the_category( $post_id );
    $category = reset( $categories );
    $magazine = get_option( 'page_for_posts' );
    $magazine_url = $magazine ? get_permalink( $magazine ) : home_url( '/magazine/' );
    ?>

    <main id="content" class="pezeshket-article" dir="rtl">
        <div class="pezeshket-shell__inner">
            <div class="pezeshket-article__top">
                <nav aria-label="مسیر مقاله">
                    <ol class="pezeshket-article__breadcrumbs">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">صفحه اصلی</a></li>
                        <li><a href="<?php echo esc_url( $magazine_url ); ?>">مجله سلامتی</a></li>
                        <?php if ( $category ) : ?>
                            <li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
                        <?php endif; ?>
                        <li aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>
                <form class="pezeshket-article__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label class="screen-reader-text" for="pezeshket-article-search">جستجو در مقالات</label>
                    <input id="pezeshket-article-search" type="search" name="s" placeholder="جستجو در مقالات…">
                    <input type="hidden" name="post_type" value="post">
                    <button type="submit">جستجو</button>
                </form>
            </div>

            <div class="pezeshket-article__layout">
                <article <?php post_class( 'pezeshket-article__card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large', array( 'class' => 'pezeshket-article__cover', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
                    <?php endif; ?>
                    <ul class="pezeshket-article__meta">
                        <?php if ( ! post_password_required() ) : ?>
                            <li>مدت مطالعه: <?php echo esc_html( pezeshket_article_reading_time( get_post() ) ); ?> دقیقه</li>
                        <?php endif; ?>
                        <li>انتشار: <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></li>
                        <?php if ( comments_open() || get_comments_number() ) : ?>
                            <li><a href="#pezeshket-article-comments"><?php comments_number( 'بدون دیدگاه', '۱ دیدگاه', '% دیدگاه' ); ?></a></li>
                        <?php endif; ?>
                        <?php if ( (int) get_the_author_meta( 'ID' ) ) : ?>
                            <li>نویسنده: <?php the_author_posts_link(); ?></li>
                        <?php endif; ?>
                    </ul>
                    <?php the_title( '<h1 class="pezeshket-article__title">', '</h1>' ); ?>
                    <details class="pezeshket-article__toc" data-pezeshket-article-toc open hidden>
                        <summary>فهرست موضوعی</summary>
                        <ol></ol>
                    </details>
                    <div class="pezeshket-article__body" data-pezeshket-article-body>
                        <?php the_content(); ?>
                        <?php wp_link_pages(); ?>
                    </div>
                    <?php the_tags( '<div class="pezeshket-article__tags">', ' ', '</div>' ); ?>
                    <?php get_template_part( 'template-parts/article/share' ); ?>
                </article>

                <?php get_template_part( 'template-parts/article/categories' ); ?>
            </div>

            <?php get_template_part( 'template-parts/article/related', null, array( 'post_id' => $post_id, 'categories' => $categories ) ); ?>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <section id="pezeshket-article-comments" class="pezeshket-article__comments" aria-label="دیدگاه‌ها">
                    <?php comments_template(); ?>
                </section>
            <?php endif; ?>
        </div>
    </main>
    <?php
endwhile;

get_footer();
