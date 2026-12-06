<?php
defined( 'ABSPATH' ) || exit;

pezeshket_enqueue_shell_assets();

// Render before wp_head so the shortcode can enqueue its styles.
$search = shortcode_exists( 'pezeshket_advanced_search' )
    ? do_shortcode( '[pezeshket_advanced_search]' )
    : '';
$is_homepage = 'homepage' === pezeshket_page_asset_key();
$native_search = $is_homepage && '' === trim( $search );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( $is_homepage ? array( 'pezeshket-custom-page', 'pezeshket-native-home' ) : 'pezeshket-custom-page' ); ?>>
<?php wp_body_open(); ?>

<?php get_template_part( 'template-parts/header/site-header', null, array( 'search' => $search, 'native_search' => $native_search ) ); ?>
