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
    $category = pezeshket_article_primary_category( $post_id, $categories );
    if ( $category ) {
        $categories = array( $category );
    }
    $restricted = post_password_required();
    $sections = array(
        'post_id' => $post_id,
        'categories' => $categories,
        'campaign' => pezeshket_article_midwifery_campaign( $post_id ),
    );
    ?>

    <main id="content" class="pezeshket-article" dir="rtl">
        <div class="pezeshket-shell__inner">
            <div class="pezeshket-article__layout">
                <article <?php post_class( 'pezeshket-article__card' ); ?>>
                    <?php get_template_part( 'template-parts/article/header', null, compact( 'category', 'restricted' ) ); ?>
                    <?php if ( apply_filters( 'pezeshket_article_show_toc', false, $post_id ) ) : ?>
                        <details class="pezeshket-article__toc" data-pezeshket-article-toc open hidden>
                            <summary>فهرست موضوعی</summary>
                            <ol></ol>
                        </details>
                    <?php endif; ?>
                    <div class="pezeshket-article__body" data-pezeshket-article-body>
                        <?php
                        ob_start();
                        the_content();
                        $body = ob_get_clean();
                        echo $body; // Already rendered by WordPress and the post's content filters.
                        ?>
                        <?php wp_link_pages(); ?>
                    </div>
                    <?php if ( ! $restricted ) : ?>
                        <?php if ( ! pezeshket_article_ad_inserter_active() ) : ?>
                            <?php if ( $sections['campaign'] && false === strpos( $body, 'zananmidmagsite' ) && false === strpos( $body, 'pezeshket-article__banner--consultation' ) ) : ?>
                                <?php get_template_part( 'template-parts/article/banners', null, array( 'position' => 'inline', 'campaign' => $sections['campaign'], 'fallback' => true ) ); ?>
                            <?php endif; ?>
                            <?php if ( pezeshket_article_show_shop_ctas( $post_id ) && false === strpos( $body, 'pezeshket-article__banner--shop' ) ) : ?>
                                <?php if ( '' !== pezeshket_article_shop_lead_token() ) : ?>
                                    <?php get_template_part( 'template-parts/article/banners', null, array( 'position' => 'shop-contact', 'fallback' => true ) ); ?>
                                <?php endif; ?>
                                <?php get_template_part( 'template-parts/article/banners', null, array( 'position' => 'shop', 'fallback' => true ) ); ?>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php the_tags( '<div class="pezeshket-article__tags">', ' ', '</div>' ); ?>
                        <?php if ( ! pezeshket_article_ad_inserter_active() && false === strpos( $body, 'pezeshket-article__ending-banner' ) ) : ?>
                            <?php get_template_part( 'template-parts/article/banners', null, array( 'position' => 'before-faq' ) ); ?>
                        <?php endif; ?>
                        <?php get_template_part( 'template-parts/article/resources', null, array( 'post_id' => $post_id, 'body' => $body ) ); ?>
                        <?php do_action( 'pezeshket_article_after_content', $post_id ); ?>
                        <div class="pezeshket-article__actions">
                            <?php get_template_part( 'template-parts/article/share' ); ?>
                            <?php if ( shortcode_exists( 'ratemypost' ) && false === strpos( $body, 'rmp-widgets-container' ) ) : ?>
                                <div class="pezeshket-article__rating">
                                    <strong>امتیاز شما به این مقاله</strong>
                                    <?php echo do_shortcode( '[ratemypost]' ); // Rendered by the active rating plugin. ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>

                <?php get_template_part( 'template-parts/article/sidebar', null, $sections ); ?>
            </div>

            <?php get_template_part( 'template-parts/article/related', null, $sections ); ?>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <section id="pezeshket-article-comments" class="pezeshket-article__comments" aria-label="دیدگاه‌ها">
                    <?php comments_template( '/template-parts/article/comments.php' ); ?>
                </section>
            <?php endif; ?>

            <?php get_template_part( 'template-parts/article/banners', null, array( 'position' => 'support' ) ); ?>
        </div>
    </main>
    <?php
endwhile;

get_footer();
