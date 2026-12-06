<?php
defined( 'ABSPATH' ) || exit;

if ( pezeshket_is_elementor_preview() ) {
    require get_template_directory() . '/header.php';
    return;
}

$viewport = apply_filters( 'hello_elementor_viewport_content', 'width=device-width, initial-scale=1' );
$page = pezeshket_page_asset_key();
$is_homepage = 'homepage' === $page;
$skip_link = apply_filters( 'hello_elementor_skip_link_url', $page ? '#main-content' : '#content' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="<?php echo esc_attr( $viewport ); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class( $is_homepage ? array( 'pezeshket-custom-page', 'pezeshket-native-home' ) : 'pezeshket-custom-page' ); ?>>
<?php wp_body_open(); ?>

<?php if ( apply_filters( 'hello_elementor_enable_skip_link', true ) ) : ?>
    <a class="pezeshket-skip-link" href="<?php echo esc_url( $skip_link ); ?>">رفتن به محتوای اصلی</a>
<?php endif; ?>

<?php pezeshket_render_site_header(); ?>
