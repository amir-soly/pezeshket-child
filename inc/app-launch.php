<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_app_launch_enabled() {
    $o = pezeshket_app_options();
    return $o['pwa_enabled'] && $o['launch_enabled'] && pezeshket_app_surface_allowed( $o );
}

// نمایش شروع فقط برای اولین اجرای مستقل است؛ آماده شدن صفحه آن را جمع می‌کند.
add_action( 'wp_head', static function () {
    if ( ! pezeshket_app_launch_enabled() ) {
        return;
    }
    $o = pezeshket_app_options();
    $logo = esc_url( get_theme_file_uri( 'assets/images/pezeshket-logo.svg' ) );
    ?>
    <style id="pezeshket-app-launch-css" data-no-optimize="1">
    #pz-app-launch{position:fixed;inset:0;z-index:2147483646;display:grid;place-items:center;visibility:hidden;opacity:0;pointer-events:none;background:<?php echo esc_html( $o['launch_color'] ); ?>;transition:opacity 180ms ease,visibility 0s 180ms}
    .pz-app-launching #pz-app-launch{pointer-events:auto;visibility:visible;opacity:1;transition-delay:0s;animation:pz-launch-release 1ms 2600ms forwards}
    .pz-app-launch-mark{display:block;width:180px;height:48px;filter:brightness(0) invert(1)}
    .pz-app-launching .pz-app-launch-mark{background:url('<?php echo $logo; ?>') center/contain no-repeat;animation:pz-launch-breathe 1000ms ease-in-out infinite alternate}
    .pz-app-launch-dots{display:flex;justify-content:center;gap:6px;margin-top:24px}
    .pz-app-launch-dots i{width:5px;height:5px;border-radius:50%;background:#fff}
    .pz-app-launching .pz-app-launch-dots i{animation:pz-launch-breathe 700ms ease-in-out infinite alternate}
    .pz-app-launch-dots i:nth-child(2){animation-delay:150ms}.pz-app-launch-dots i:nth-child(3){animation-delay:300ms}
    @keyframes pz-launch-breathe{from{opacity:.55}to{opacity:1}}@keyframes pz-launch-release{to{opacity:0;visibility:hidden}}
    @media(prefers-reduced-motion:reduce){#pz-app-launch{transition:none}.pz-app-launching .pz-app-launch-mark,.pz-app-launching .pz-app-launch-dots i{animation:none}}
    </style>
    <?php
    $script = <<<'JS'
(() => {
    const root = document.documentElement;
    if (!matchMedia('(display-mode: standalone)').matches && navigator.standalone !== true) return;
    root.classList.add('pz-app-standalone');
    try { if (sessionStorage.getItem('pezeshket-app-launched')) return; } catch {}
    root.classList.add('pz-app-launching');
    let finished = false;
    const finish = () => {
        if (finished) return;
        finished = true;
        root.classList.remove('pz-app-launching');
        try { sessionStorage.setItem('pezeshket-app-launched', '1'); } catch {}
    };
    const ready = () => Promise.race([document.fonts?.ready || Promise.resolve(), new Promise(resolve => setTimeout(resolve, 500))]).then(() => requestAnimationFrame(() => requestAnimationFrame(finish)));
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, {once:true});
    else ready();
    window.addEventListener('pageshow', event => { if (event.persisted) finish(); });
    setTimeout(finish, 2600);
})();
JS;
    wp_print_inline_script_tag( $script, array( 'id' => 'pezeshket-app-launch-js', 'data-no-optimize' => '1', 'data-no-defer' => '1', 'data-cfasync' => 'false' ) );
}, 1 );

function pezeshket_app_launch_markup() {
    static $rendered = false;
    if ( $rendered || ! pezeshket_app_launch_enabled() ) {
        return;
    }
    $rendered = true;
    echo '<div id="pz-app-launch" aria-hidden="true"><div><span class="pz-app-launch-mark"></span><span class="pz-app-launch-dots"><i></i><i></i><i></i></span></div></div>';
}
add_action( 'wp_body_open', 'pezeshket_app_launch_markup', 0 );
add_action( 'wp_footer', 'pezeshket_app_launch_markup', 0 );
