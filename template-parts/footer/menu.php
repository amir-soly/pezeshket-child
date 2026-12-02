<?php
defined( 'ABSPATH' ) || exit;

if ( has_nav_menu( $args['location'] ) ) {
    wp_nav_menu( array(
        'theme_location' => $args['location'],
        'container' => false,
        'depth' => 1,
        'fallback_cb' => false,
    ) );
    return;
}
?>
<ul>
    <?php foreach ( $args['items'] as $label => $url ) : ?>
        <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
    <?php endforeach; ?>
</ul>
