<?php
defined( 'ABSPATH' ) || exit;

$topics = $args['topics'] ?? pezeshket_magazine_topics();
if ( ! $topics ) {
    return;
}
?>
<nav class="pezeshket-magazine__topics" aria-label="دسته‌بندی‌های پرمخاطب مقالات">
    <strong>دسته‌بندی‌های<br> پرمخاطب مقالات</strong>
    <ul>
        <?php foreach ( $topics as $topic ) : ?>
            <li>
                <a href="<?php echo esc_url( get_category_link( $topic['term'] ) ); ?>"<?php echo is_category( $topic['term']->term_id ) ? ' aria-current="page"' : ''; ?>>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/magazine/' . $topic['icon'] . '.webp' ) ); ?>" alt="" width="94" height="94" decoding="async">
                    <span><?php echo esc_html( $topic['label'] ); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
