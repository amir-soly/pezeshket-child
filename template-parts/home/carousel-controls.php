<?php
defined( 'ABSPATH' ) || exit;

$track = $args['track'];
?>

<div class="pezeshket-home__carousel-controls" data-home-controls hidden>
    <button class="pezeshket-home__carousel-arrow" type="button" data-home-step="-1" aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="اسلاید قبلی"><span aria-hidden="true">›</span></button>
    <div class="pezeshket-home__dots">
        <?php for ( $index = 0; $index < $args['count']; $index++ ) : ?>
            <button type="button" data-home-dot aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="<?php echo esc_attr( sprintf( 'نمایش اسلاید %s', number_format_i18n( $index + 1 ) ) ); ?>"></button>
        <?php endfor; ?>
    </div>
    <button class="pezeshket-home__carousel-arrow" type="button" data-home-step="1" aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="اسلاید بعدی"><span aria-hidden="true">‹</span></button>
    <?php if ( ! empty( $args['autoplay'] ) ) : ?>
        <button class="pezeshket-home__carousel-pause" type="button" data-home-pause aria-controls="<?php echo esc_attr( $track ); ?>" aria-label="توقف پخش خودکار"><span aria-hidden="true">Ⅱ</span></button>
    <?php endif; ?>
</div>
