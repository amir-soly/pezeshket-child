<?php
defined( 'ABSPATH' ) || exit;

$topics = $args['topics'];
$images = get_theme_file_uri( 'assets/images/magazine/' );
$radio_url = home_url( '/رادیو-پزشکت/' );
$episodes = array(
    array( 'رادیو پزشکت – اپیزود ۰۶ – فشار خون', '۳ دقیقه و ۵۱ ثانیه', 'رادیو-پزشکت-اپیزود06-فشارخون' ),
    array( 'رادیو پزشکت – اپیزود ۰۵ – تنبلی تخمدان', '۲ دقیقه و ۵۱ ثانیه', 'رادیو-پزشکت-اپیزود05-تنبلی-تخمدان' ),
);
?>
<aside class="pezeshket-magazine__sidebar" aria-label="رادیو پزشکت و دسته‌بندی مقاله‌ها">
    <div class="pezeshket-magazine__radio">
        <a class="pezeshket-magazine__sidebar-banner" href="<?php echo esc_url( $radio_url ); ?>">
            <img src="<?php echo esc_url( $images . 'radio.webp' ); ?>" width="410" height="182" alt="رادیو پزشکت؛ شنیدن پادکست‌ها" loading="lazy" decoding="async">
        </a>
        <ul class="pezeshket-magazine__episodes">
            <?php foreach ( $episodes as list( $title, $length, $slug ) ) : ?>
                <li>
                    <a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>">
                        <img src="<?php echo esc_url( $images . 'episode.webp' ); ?>" width="60" height="60" alt="" loading="lazy" decoding="async">
                        <span><strong><?php echo esc_html( $title ); ?></strong><small><?php echo esc_html( $length ); ?></small></span>
                        <span class="pezeshket-magazine__episode-play" aria-hidden="true">←</span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="pezeshket-magazine__sidebar-links">
        <a class="pezeshket-magazine__sidebar-banner" href="https://web.pezeshket.com/app/medicineInstanceCall/?custom=Site-sidebar-urgentmed">
            <img src="<?php echo esc_url( $images . 'urgent.webp' ); ?>" width="410" height="152" alt="مشاوره فوری پزشکی" loading="lazy" decoding="async">
        </a>
        <?php get_template_part( 'template-parts/magazine/directory', null, compact( 'topics' ) ); ?>
    </div>
</aside>
