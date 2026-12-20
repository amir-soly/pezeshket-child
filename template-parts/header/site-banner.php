<?php
defined( 'ABSPATH' ) || exit;

$slides = pezeshket_header_banner_slides();
if ( ! $slides ) {
    return;
}

$has_carousel = count( $slides ) > 1;
$config = pezeshket_slider_config( 'header' );
?>
<div class="pezeshket-header__banner"<?php if ( $has_carousel ) : ?> data-pezeshket-carousel data-pezeshket-autoplay="<?php echo (int) $config['delay'] * 1000; ?>" data-pezeshket-mobile-autoplay="<?php echo (int) $config['mobile_delay'] * 1000; ?>" data-pezeshket-loop<?php endif; ?>>
    <div class="pezeshket-header__banner-track" data-pezeshket-track<?php if ( $has_carousel ) : ?> tabindex="0" role="region" aria-label="پیشنهادهای پزشکت" aria-describedby="pezeshket-header-banner-help"<?php endif; ?>>
        <?php foreach ( $slides as $index => $slide ) : ?>
            <?php
            list( $src, $width, $height, $srcset ) = $slide['desktop'];
            $tag = $slide['url'] || $slide['mobile_url'] ? 'a' : 'div';
            $colors = $slide['background_colors'];
            $background_style = sprintf(
                '--banner-background:%s;--banner-left:%s;--banner-right:%s;--banner-mobile-left:%s;--banner-mobile-right:%s',
                $slide['background'], $colors['desktop']['left'], $colors['desktop']['right'],
                $colors['mobile']['left'], $colors['mobile']['right']
            );
            ?>
            <<?php echo $tag; ?> class="pezeshket-header__banner-slide" style="<?php echo esc_attr( $background_style ); ?>"
                <?php if ( 'a' === $tag ) : ?> href="<?php echo esc_url( $slide['url'] ?: $slide['mobile_url'] ); ?>"<?php endif; ?>
                <?php if ( $slide['mobile_url'] ) : ?> data-pezeshket-mobile-href="<?php echo esc_url( $slide['mobile_url'] ); ?>"<?php endif; ?>>
                <picture>
                    <?php if ( $slide['mobile'] ) : ?>
                        <?php list( , $mobile_width, $mobile_height, $mobile_srcset ) = $slide['mobile']; ?>
                        <source media="(max-width: 767px)" srcset="<?php echo esc_attr( $mobile_srcset ); ?>" sizes="100vw" width="<?php echo esc_attr( $mobile_width ); ?>" height="<?php echo esc_attr( $mobile_height ); ?>">
                    <?php endif; ?>
                    <img src="<?php echo esc_url( $src ); ?>" srcset="<?php echo esc_attr( $srcset ); ?>" sizes="100vw" width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>" alt="<?php echo esc_attr( $slide['label'] ); ?>" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>"<?php if ( 0 === $index ) : ?> fetchpriority="high" data-no-lazy="1"<?php endif; ?> decoding="async">
                </picture>
            </<?php echo $tag; ?>>
        <?php endforeach; ?>
    </div>
    <?php if ( $has_carousel ) : ?>
        <?php get_template_part( 'template-parts/carousel-help', null, array( 'id' => 'pezeshket-header-banner-help', 'autoplay' => $config['delay'] || $config['mobile_delay'] ) ); ?>
    <?php endif; ?>
</div>
