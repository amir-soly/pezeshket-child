<?php
defined( 'ABSPATH' ) || exit;

$url = rawurlencode( get_permalink() );
$title = rawurlencode( get_the_title() );
?>

<div class="pezeshket-article__share">
    <span>اشتراک‌گذاری مقاله</span>
    <a href="<?php echo esc_url( 'https://t.me/share/url?url=' . $url . '&text=' . $title ); ?>">تلگرام</a>
    <a href="<?php echo esc_url( 'https://wa.me/?text=' . $title . '%20' . $url ); ?>">واتس‌اپ</a>
    <button type="button" data-pezeshket-copy-article="<?php echo esc_attr( get_permalink() ); ?>" hidden>کپی لینک</button>
    <span role="status" data-pezeshket-copy-status></span>
</div>
