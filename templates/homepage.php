<?php
/**
 * Template Name: صفحه اصلی پزشکت
 * Template Post Type: page
 */

defined( 'ABSPATH' ) || exit;

get_header( 'pezeshket' );
?>

<main id="main-content" class="pezeshket-home" dir="rtl">
    <?php get_template_part( 'template-parts/home/hero' ); ?>
    <?php get_template_part( 'template-parts/home/directory' ); ?>
    <?php get_template_part( 'template-parts/home/about' ); ?>
    <?php get_template_part( 'template-parts/home/reviews' ); ?>
    <?php get_template_part( 'template-parts/home/magazine' ); ?>
</main>

<?php get_footer( 'pezeshket' ); ?>
