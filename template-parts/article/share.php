<?php
defined( 'ABSPATH' ) || exit;

$url = rawurlencode( get_permalink() );
$title = rawurlencode( get_the_title() );
$links = array(
    'whatsapp' => array( 'واتس‌اپ', 'https://wa.me/?text=' . $title . '%20' . $url ),
    'telegram' => array( 'تلگرام', 'https://t.me/share/url?url=' . $url . '&text=' . $title ),
    'email' => array( 'ایمیل', 'mailto:?subject=' . $title . '&body=' . $url ),
    'linkedin' => array( 'لینکدین', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
);
?>
<div class="pezeshket-article__share">
    <strong>اشتراک‌گذاری مقاله</strong>
    <div class="pezeshket-article__share-links">
        <?php foreach ( $links as $icon => list( $label, $href ) ) : ?>
            <a href="<?php echo esc_url( $href ); ?>" aria-label="<?php echo esc_attr( 'اشتراک‌گذاری در ' . $label ); ?>">
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/article/share-' . $icon . '.svg' ) ); ?>" width="18" height="18" alt="">
            </a>
        <?php endforeach; ?>
        <button type="button" data-pezeshket-copy-article="<?php echo esc_attr( get_permalink() ); ?>" hidden>کپی لینک</button>
    </div>
    <span role="status" data-pezeshket-copy-status></span>
</div>
