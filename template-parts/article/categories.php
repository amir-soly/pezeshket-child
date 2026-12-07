<?php
defined( 'ABSPATH' ) || exit;

$categories = get_categories();
if ( ! $categories ) {
    return;
}

$by_parent = array();
foreach ( $categories as $category ) {
    $by_parent[ $category->parent ][] = $category;
}
?>

<section class="pezeshket-article__side-card" aria-labelledby="pezeshket-article-categories">
    <h2 id="pezeshket-article-categories">سایر مقالات کاربردی پزشکت</h2>
    <ul class="pezeshket-article__categories">
        <?php foreach ( $by_parent[0] ?? array() as $category ) : ?>
            <li>
                <?php if ( ! empty( $by_parent[ $category->term_id ] ) ) : ?>
                    <details>
                        <summary><?php echo esc_html( $category->name ); ?></summary>
                        <ul>
                            <li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>">همهٔ مطالب این دسته</a></li>
                            <?php foreach ( $by_parent[ $category->term_id ] as $child ) : ?>
                                <li><a href="<?php echo esc_url( get_category_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php else : ?>
                    <a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
