<?php
defined( 'ABSPATH' ) || exit;

$medical = get_theme_mod( 'pezeshket_consultation_popup_medical', 'https://web.pezeshket.com/app/advisers?skill=15&skill=34&custom=Site-popup-dakheli-omomi' );
$psychology = get_theme_mod( 'pezeshket_consultation_popup_psychology', 'https://web.pezeshket.com/app/advisers?skill=11&skill=10&custom=Site-popup-ravanshenasi' );
$compact = is_front_page();
$delay = pezeshket_sanitize_consultation_popup_delay( get_theme_mod( 'pezeshket_consultation_popup_delay', 3 ) );
$frequency = is_customize_preview() ? 'page' : get_theme_mod( 'pezeshket_consultation_popup_frequency', 'session' );
?>
<dialog class="pezeshket-consultation<?php echo $compact ? ' pezeshket-consultation--compact' : ''; ?>" id="pezeshket-consultation" dir="rtl" data-delay="<?php echo esc_attr( $delay ); ?>" data-frequency="<?php echo esc_attr( $frequency ); ?>" aria-labelledby="pezeshket-consultation-title" aria-describedby="pezeshket-consultation-description">
    <div class="pezeshket-consultation__content">
        <form method="dialog">
            <button type="submit" class="pezeshket-consultation__close" aria-label="بستن پاپ‌آپ مشاوره"<?php if ( ! $compact ) : ?> autofocus<?php endif; ?>>×</button>
        </form>
        <?php if ( ! $compact ) : ?>
            <div class="pezeshket-consultation__photo">
                <template>
                    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/consultation-doctor-256.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/consultation-doctor-256.webp' ) ); ?> 256w, <?php echo esc_url( get_theme_file_uri( 'assets/images/consultation-doctor.webp' ) ); ?> 452w" sizes="256px" width="452" height="482" alt="" decoding="async">
                </template>
            </div>
        <?php endif; ?>
        <h2 id="pezeshket-consultation-title">چه مشاوره‌ای نیاز داری؟</h2>
        <p id="pezeshket-consultation-description">بهترین پزشک و مشاور رو بهت متصل می‌کنیم!</p>
        <div class="pezeshket-consultation__actions">
            <?php if ( $medical ) : ?>
                <a href="<?php echo esc_url( $medical ); ?>">دریافت مشاوره پزشکی <span aria-hidden="true">←</span></a>
            <?php endif; ?>
            <?php if ( $psychology ) : ?>
                <a class="pezeshket-consultation__psychology" href="<?php echo esc_url( $psychology ); ?>">دریافت مشاوره روانشناسی <span aria-hidden="true">←</span></a>
            <?php endif; ?>
        </div>
    </div>
</dialog>
