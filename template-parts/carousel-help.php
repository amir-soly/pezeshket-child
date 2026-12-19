<?php
defined( 'ABSPATH' ) || exit;
?>

<p id="<?php echo esc_attr( $args['id'] ); ?>" class="screen-reader-text">برای جابه‌جایی از کلیدهای جهت‌نما استفاده کنید.<?php if ( $args['autoplay'] ?? true ) : ?> برای توقف یا شروع پخش خودکار از کلید فاصله استفاده کنید.<?php endif; ?></p>
<span class="screen-reader-text" data-pezeshket-playback-status role="status"></span>
