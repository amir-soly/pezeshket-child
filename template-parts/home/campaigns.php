<?php
defined( 'ABSPATH' ) || exit;

$slides = pezeshket_slider_slides( 'home' );
if ( ! $slides ) {
    return;
}

$config = pezeshket_slider_config( 'home' );
$has_carousel = count( $slides ) > 1;
?>
<section class="pezeshket-shell__inner pezeshket-home__section pezeshket-home__campaign" aria-label="پیشنهادهای پزشکت"<?php if ( $has_carousel ) : ?> data-pezeshket-carousel data-pezeshket-autoplay="<?php echo (int) $config['delay'] * 1000; ?>" data-pezeshket-mobile-autoplay="<?php echo (int) $config['mobile_delay'] * 1000; ?>"<?php endif; ?>>
    <div class="pezeshket-home__track pezeshket-home__banner-track" id="pezeshket-campaigns" data-pezeshket-track<?php if ( $has_carousel ) : ?> tabindex="0" role="region" aria-label="بنرهای پزشکت" aria-describedby="pezeshket-campaign-help"<?php endif; ?>>
        <?php foreach ( $slides as $slide ) : ?>
            <?php
            list( $src, $width, $height, $srcset ) = $slide['desktop'];
            $tag = $slide['url'] || $slide['mobile_url'] ? 'a' : 'div';
            ?>
            <<?php echo $tag; ?> class="pezeshket-home__campaign-slide" style="--banner-background:<?php echo esc_attr( $slide['background'] ); ?>"
                <?php if ( 'a' === $tag ) : ?> href="<?php echo esc_url( $slide['url'] ?: $slide['mobile_url'] ); ?>"<?php endif; ?>
                <?php if ( $slide['mobile_url'] ) : ?> data-pezeshket-mobile-href="<?php echo esc_url( $slide['mobile_url'] ); ?>"<?php endif; ?>>
                <picture>
                    <?php if ( $slide['mobile'] ) : ?>
                        <?php list( , $mobile_width, $mobile_height, $mobile_srcset ) = $slide['mobile']; ?>
                        <source media="(max-width: 767px)" srcset="<?php echo esc_attr( $mobile_srcset ); ?>" sizes="calc(100vw - 40px)" width="<?php echo esc_attr( $mobile_width ); ?>" height="<?php echo esc_attr( $mobile_height ); ?>">
                    <?php endif; ?>
                    <img src="<?php echo esc_url( $src ); ?>" srcset="<?php echo esc_attr( $srcset ); ?>" sizes="(max-width: 1312px) calc(100vw - 32px), 1280px" width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>" alt="<?php echo esc_attr( $slide['label'] ); ?>" loading="lazy" decoding="async">
                </picture>
            </<?php echo $tag; ?>>
        <?php endforeach; ?>
    </div>
    <?php if ( $has_carousel ) : ?>
        <?php get_template_part( 'template-parts/carousel-help', null, array( 'id' => 'pezeshket-campaign-help', 'autoplay' => $config['delay'] || $config['mobile_delay'] ) ); ?>
    <?php endif; ?>
</section>
