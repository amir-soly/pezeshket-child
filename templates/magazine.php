<?php
defined( 'ABSPATH' ) || exit;

get_header();

$topics = pezeshket_magazine_topics();
$spotlight = pezeshket_magazine_spotlight();
?>
<main id="content" class="pezeshket-magazine pezeshket-magazine--home" dir="rtl">
    <div class="pezeshket-shell__inner">
        <?php get_template_part( 'template-parts/magazine/topics', null, array( 'topics' => $topics ) ); ?>

        <?php if ( $spotlight ) : ?>
            <section class="pezeshket-magazine__spotlight" aria-label="مقالات برگزیده" data-pezeshket-carousel>
                <div id="pezeshket-magazine-spotlight" class="pezeshket-magazine__spotlight-track" data-pezeshket-track role="group" aria-label="گروه‌های مقالات برگزیده">
                    <?php foreach ( array_chunk( $spotlight, 3 ) as $group_index => $group ) : ?>
                        <div class="pezeshket-magazine__spotlight-group">
                            <?php foreach ( $group as $index => $item ) : ?>
                                <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item, 'variant' => 'spotlight', 'eager' => 0 === $group_index && 0 === $index ) ); ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php get_template_part( 'template-parts/home/carousel-controls', null, array( 'track' => 'pezeshket-magazine-spotlight', 'count' => (int) ceil( count( $spotlight ) / 3 ) ) ); ?>
            </section>
        <?php endif; ?>

        <?php get_template_part( 'template-parts/magazine/latest', null, array( 'topics' => $topics ) ); ?>

        <div class="pezeshket-magazine__content-layout">
            <div class="pezeshket-magazine__sections">
                <?php foreach ( pezeshket_magazine_sections() as $slug => list( $label, $picks ) ) : ?>
                    <?php
                    $term = get_category_by_slug( $slug );
                    if ( ! $term ) {
                        continue;
                    }
                    $posts = pezeshket_magazine_posts( 3, $term, $picks );
                    if ( ! $posts ) {
                        continue;
                    }
                    ?>
                    <section class="pezeshket-magazine__section" aria-labelledby="magazine-section-<?php echo esc_attr( $term->term_id ); ?>">
                        <h2 id="magazine-section-<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $label ); ?></h2>
                        <div class="pezeshket-magazine__section-cards">
                            <?php foreach ( $posts as $index => $item ) : ?>
                                <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item, 'variant' => 0 === $index ? 'featured' : 'compact' ) ); ?>
                            <?php endforeach; ?>
                        </div>
                        <a class="pezeshket-magazine__button pezeshket-magazine__section-all" href="<?php echo esc_url( get_category_link( $term ) ); ?>">مشاهده همه <span aria-hidden="true">←</span></a>
                    </section>
                <?php endforeach; ?>
            </div>

            <?php get_template_part( 'template-parts/magazine/sidebar', null, array( 'topics' => $topics ) ); ?>
        </div>

        <section class="pezeshket-magazine__support" aria-labelledby="pezeshket-magazine-support">
            <h2 id="pezeshket-magazine-support">نیاز به مشاوره و راهنمایی دارید؟</h2>
            <p>کارشناسان ما در سریع‌ترین زمان ممکن پاسخگو و راهنمای شما هستند.</p>
            <a class="pezeshket-magazine__button" href="<?php echo esc_url( home_url( '/pages/contact/' ) ); ?>">درخواست راهنمایی</a>
        </section>
    </div>
</main>
<?php get_footer(); ?>
