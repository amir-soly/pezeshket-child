<?php
defined( 'ABSPATH' ) || exit;

$featured = array();
if ( $args['campaign'] ) {
    $slugs = array( 'گلودرد-در-بارداری', 'خارش-واژن-بعد-از-قاعدگی', 'استروژن-کم-در-زنان' );
    $featured = get_posts( array(
        'numberposts' => count( $slugs ),
        'post_name__in' => $slugs,
        'exclude' => array( $args['post_id'] ),
        'has_password' => false,
        'orderby' => 'post_name__in',
    ) );
}

if ( count( $featured ) < 3 ) {
    $in_category = pezeshket_article_posts_in_categories( $args['post_id'], $args['categories'], 3, array( 'comment_count' => 'DESC', 'date' => 'DESC' ) );
    $chosen = array_fill_keys( wp_list_pluck( $featured, 'ID' ), true );
    foreach ( $in_category as $item ) {
        if ( ! isset( $chosen[ $item->ID ] ) ) {
            $featured[] = $item;
        }
    }
}
if ( ! $featured ) {
    return;
}

$category = reset( $args['categories'] );
$more = $category ? get_category_link( $category ) : home_url( '/magazine/' );
$icons = get_theme_file_uri( 'assets/images/article/' );
?>

<section class="pezeshket-article__side-card pezeshket-article__featured" aria-labelledby="pezeshket-article-featured">
    <div class="pezeshket-article__featured-header">
        <h2 id="pezeshket-article-featured">مقالات برگزیده</h2>
        <a href="<?php echo esc_url( $more ); ?>" aria-label="مشاهدهٔ مقالات این دسته">←</a>
    </div>
    <ul>
        <?php foreach ( array_slice( $featured, 0, 3 ) as $item ) : ?>
            <?php $details = pezeshket_article_editorial_details( $item ); ?>
            <li>
                <a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
                <div class="pezeshket-article__featured-meta">
                    <?php if ( ! empty( $details['reviewed'] ) ) : ?>
                        <span class="pezeshket-article__reviewed">
                            <img src="<?php echo esc_url( $icons . 'verified.svg' ); ?>" width="14" height="14" alt="">
                            تأییدشده توسط پزشک
                        </span>
                    <?php endif; ?>
                    <span>
                        <img src="<?php echo esc_url( $icons . 'time.svg' ); ?>" width="14" height="14" alt="">
                        <?php echo esc_html( pezeshket_article_reading_time( $item ) ); ?> دقیقه
                    </span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
