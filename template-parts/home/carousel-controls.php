<?php
defined( 'ABSPATH' ) || exit;

$track = $args['track'];
$has_dots = ! empty( $args['count'] );
?>

<div class="pezeshket-home__carousel-controls<?php echo $has_dots ? ' pezeshket-home__dots' : ''; ?>" data-pezeshket-controls hidden>
    <?php if ( $has_dots ) : ?>
        <?php for ( $index = 0; $index < $args['count']; $index++ ) : ?>
            <button type="button" data-pezeshket-dot aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="<?php echo esc_attr( sprintf( 'نمایش اسلاید %s', number_format_i18n( $index + 1 ) ) ); ?>"></button>
        <?php endfor; ?>
    <?php else : ?>
        <button class="pezeshket-home__carousel-arrow" type="button" data-pezeshket-step="-1" aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="قبلی"><span aria-hidden="true">›</span></button>
        <button class="pezeshket-home__carousel-arrow" type="button" data-pezeshket-step="1" aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="بعدی"><span aria-hidden="true">‹</span></button>
    <?php endif; ?>
</div>
