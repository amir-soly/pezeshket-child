<?php
defined( 'ABSPATH' ) || exit;

$topics = $args['topics'];
$selected = $topics[0]['term'] ?? null;
$requested = isset( $_GET['topic'] ) && is_string( $_GET['topic'] ) ? sanitize_title( wp_unslash( $_GET['topic'] ) ) : '';
foreach ( $topics as $topic ) {
    if ( $requested === $topic['term']->slug ) {
        $selected = $topic['term'];
        break;
    }
}

$posts = pezeshket_magazine_posts( 6, $selected );
?>
<section id="magazine-latest" class="pezeshket-magazine__latest" aria-labelledby="pezeshket-magazine-title"<?php echo $posts ? ' data-pezeshket-carousel' : ''; ?>>
    <h1 id="pezeshket-magazine-title">مجله سلامتی پزشکت</h1>
    <h2>آخرین اخبار و مطالب روز در حوزه سلامت و درمان</h2>
    <?php if ( $topics ) : ?>
        <nav class="pezeshket-magazine__filters" aria-label="فیلتر تازه‌ترین مطالب">
            <?php foreach ( $topics as $topic ) : ?>
                <a href="<?php echo esc_url( add_query_arg( 'topic', $topic['term']->slug, pezeshket_magazine_url() ) . '#magazine-latest' ); ?>"<?php echo $selected->term_id === $topic['term']->term_id ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $topic['label'] ); ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
    <?php if ( $posts ) : ?>
        <div id="pezeshket-magazine-latest" class="pezeshket-magazine__latest-track" data-pezeshket-track role="group" aria-label="اسلایدهای آخرین مطالب">
            <?php foreach ( $posts as $item ) : ?>
                <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item ) ); ?>
            <?php endforeach; ?>
        </div>
        <?php get_template_part( 'template-parts/home/carousel-controls', null, array( 'track' => 'pezeshket-magazine-latest' ) ); ?>
    <?php else : ?>
        <p class="pezeshket-magazine__latest-empty">هنوز مقاله‌ای در این بخش منتشر نشده است.</p>
    <?php endif; ?>
    <?php if ( $selected ) : ?>
        <a class="pezeshket-magazine__button pezeshket-magazine__latest-all" href="<?php echo esc_url( get_category_link( $selected ) ); ?>">مشاهده همه <span aria-hidden="true">←</span></a>
    <?php endif; ?>
</section>
