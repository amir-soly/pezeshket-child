<?php
defined( 'ABSPATH' ) || exit;
?>

<div class="pezeshket-home__dots" data-home-dots hidden>
    <?php for ( $index = 0; $index < $args['count']; $index++ ) : ?>
        <button type="button" aria-controls="<?php echo esc_attr( $args['track'] ); ?>" aria-label="<?php echo esc_attr( sprintf( 'نمایش مورد %d', $index + 1 ) ); ?>" <?php echo 0 === $index ? 'aria-current="true"' : ''; ?>></button>
    <?php endfor; ?>
</div>
