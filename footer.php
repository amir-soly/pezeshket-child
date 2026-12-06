<?php
defined( 'ABSPATH' ) || exit;

if ( pezeshket_is_elementor_preview() ) {
    require get_template_directory() . '/footer.php';
    return;
}

pezeshket_render_site_footer();
wp_footer();
?>
</body>
</html>
