<?php
defined( 'ABSPATH' ) || exit;

get_header();

$spotlight = pezeshket_magazine_spotlight();
$latest = get_posts( array(
    'numberposts' => 6,
    'exclude' => wp_list_pluck( $spotlight, 'ID' ),
    'has_password' => false,
) );
?>
<main id="content" class="pezeshket-magazine" dir="rtl">
    <div class="pezeshket-shell__inner">
        <?php get_template_part( 'template-parts/magazine/topics' ); ?>

        <?php if ( $spotlight ) : ?>
            <section class="pezeshket-magazine__spotlight" aria-label="مقالات برگزیده">
                <?php foreach ( $spotlight as $index => $item ) : ?>
                    <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item, 'variant' => 'spotlight', 'eager' => $index < 2 ) ); ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <section class="pezeshket-magazine__latest" aria-labelledby="pezeshket-magazine-title">
            <h1 id="pezeshket-magazine-title">مجله سلامتی پزشکت</h1>
            <h2>آخرین اخبار و مطالب روز در حوزه سلامت و درمان</h2>
            <?php if ( $latest ) : ?>
                <div class="pezeshket-magazine__cards">
                    <?php foreach ( $latest as $item ) : ?>
                        <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item ) ); ?>
                    <?php endforeach; ?>
                </div>
            <?php elseif ( ! $spotlight ) : ?>
                <p>هنوز مقاله‌ای منتشر نشده است.</p>
            <?php endif; ?>
        </section>

        <?php foreach ( array(
            'اخبار' => 'اخبار پربازدید پزشکت',
            'skin-hair-beauty' => 'مقالات پوست و مو',
            'midwifery' => 'مقالات سلامت بانوان',
        ) as $slug => $label ) : ?>
            <?php
            $term = get_category_by_slug( $slug );
            if ( ! $term ) {
                continue;
            }

            $posts = get_posts( array( 'numberposts' => 3, 'cat' => $term->term_id, 'has_password' => false ) );
            if ( ! $posts ) {
                continue;
            }
            ?>
            <section class="pezeshket-magazine__section" aria-labelledby="pezeshket-magazine-section-<?php echo esc_attr( $term->term_id ); ?>">
                <div class="pezeshket-magazine__section-heading">
                    <h2 id="pezeshket-magazine-section-<?php echo esc_attr( $term->term_id ); ?>"><?php echo esc_html( $label ); ?></h2>
                    <a href="<?php echo esc_url( get_category_link( $term ) ); ?>">مشاهدهٔ همه <span aria-hidden="true">←</span></a>
                </div>
                <div class="pezeshket-magazine__cards">
                    <?php foreach ( $posts as $item ) : ?>
                        <?php get_template_part( 'template-parts/magazine/card', null, array( 'post' => $item ) ); ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

        <?php $categories = get_categories(); ?>
        <?php if ( $categories ) : ?>
            <nav class="pezeshket-magazine__directory" aria-labelledby="pezeshket-magazine-directory">
                <h2 id="pezeshket-magazine-directory">سایر مقالات کاربردی پزشکت</h2>
                <ul>
                    <?php foreach ( $categories as $term ) : ?>
                        <li><a href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
