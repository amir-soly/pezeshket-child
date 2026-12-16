<?php
defined( 'ABSPATH' ) || exit;

function pezeshket_app_launch_enabled() {
    $o = pezeshket_app_options();
    return $o['pwa_enabled'] && $o['launch_enabled'] && pezeshket_app_surface_allowed( $o );
}

// صفحه شروع فقط هنگام باز شدن نسخه نصب‌شده می‌آید، نه بین صفحه‌های سایت.
add_action( 'wp_head', static function () {
    if ( ! pezeshket_app_launch_enabled() ) {
        return;
    }
    $o = pezeshket_app_options();
    $minimum = max( 0, min( 6, (int) $o['launch_minimum'] ) ) * 1000;
    $maximum = $minimum + 5000;
    ?>
    <style id="pezeshket-app-launch-css" data-no-optimize="1">
    #pz-app-launch{position:fixed;inset:0;z-index:2147483646;display:grid;place-items:center;visibility:hidden;opacity:0;pointer-events:none;background:<?php echo esc_html( $o['launch_color'] ); ?>;color:#fff;font-family:var(--pezeshket-font-family,PezeshketIRANSans,Tahoma,sans-serif);transition:opacity 240ms ease,visibility 0s 240ms}
    .pz-app-launching #pz-app-launch{pointer-events:auto;visibility:visible;opacity:1;transition-delay:0s;animation:pz-launch-release 1ms <?php echo (int) $maximum; ?>ms forwards}
    #pz-app-launch .pz-app-launch-content{display:grid;justify-items:center;gap:18px;max-width:calc(100vw - 48px);text-align:center;transform:translateY(-28px)}
    #pz-app-launch .pz-app-launch-mark{display:block;width:clamp(170px,52vw,216px);height:auto;overflow:visible;background:transparent}
    #pz-app-launch .pz-app-launch-mark path{fill:#fff}
    .pz-app-launching #pz-app-launch .pz-app-launch-mark{animation:pz-launch-float 1800ms ease-in-out infinite}
    .pz-app-launching #pz-app-launch .pz-app-launch-mark path{animation:pz-launch-ink 1600ms ease-in-out infinite alternate}
    #pz-app-launch .pz-app-launch-mark path:nth-child(3n){animation-delay:200ms}#pz-app-launch .pz-app-launch-mark path:nth-child(3n + 1){animation-delay:400ms}
    #pz-app-launch .pz-app-launch-caption{margin:0;color:#fff;font-family:inherit;font-weight:400;font-size:14px;line-height:2;letter-spacing:0}
    #pz-app-launch .pz-app-launch-progress{width:88px;height:3px;margin-top:8px;overflow:hidden;border-radius:4px;background:rgb(255 255 255 / .25)}
    #pz-app-launch .pz-app-launch-progress::after{content:"";display:block;width:100%;height:100%;border-radius:inherit;background:#fff;transform:scaleX(.2);transform-origin:right}
    .pz-app-launching #pz-app-launch .pz-app-launch-progress::after{animation:pz-launch-progress <?php echo max( 1000, (int) $minimum ); ?>ms ease-out both}
    @keyframes pz-launch-ink{from{opacity:.55}to{opacity:1}}@keyframes pz-launch-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
    @keyframes pz-launch-progress{from{transform:scaleX(.08)}to{transform:scaleX(1)}}@keyframes pz-launch-release{to{opacity:0;visibility:hidden;pointer-events:none}}
    @media(prefers-reduced-motion:reduce){#pz-app-launch{transition:none}.pz-app-launching #pz-app-launch .pz-app-launch-mark,.pz-app-launching #pz-app-launch .pz-app-launch-mark path,.pz-app-launching #pz-app-launch .pz-app-launch-progress::after{animation:none}#pz-app-launch .pz-app-launch-progress::after{transform:none}}
    </style>
    <?php
    $script = <<<'JS'
(() => {
    const root = document.documentElement;
    if (!matchMedia('(display-mode: standalone)').matches && navigator.standalone !== true) return;
    root.classList.add('pz-app-standalone');
    try { if (sessionStorage.getItem('pezeshket-app-launched')) return; } catch {}
    root.classList.add('pz-app-launching');
    let finished = false, shownAt = 0, releaseTimer;
    const minimum = __MINIMUM__;
    const release = () => {
        if (finished) return;
        finished = true;
        clearTimeout(releaseTimer);
        observer.disconnect();
        root.classList.remove('pz-app-launching');
        try { sessionStorage.setItem('pezeshket-app-launched', '1'); } catch {}
    };
    const noteVisible = () => {
        if (!document.getElementById('pz-app-launch')) return;
        shownAt = performance.now();
        observer.disconnect();
    };
    const observer = new MutationObserver(noteVisible);
    observer.observe(root, {childList:true, subtree:true});
    noteVisible();
    const finish = () => {
        const remaining = minimum - (performance.now() - (shownAt || performance.now()));
        if (remaining > 0) releaseTimer = setTimeout(release, remaining);
        else release();
    };
    const ready = () => Promise.race([document.fonts?.ready || Promise.resolve(), new Promise(resolve => setTimeout(resolve, 750))]).then(() => requestAnimationFrame(() => requestAnimationFrame(finish)));
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, {once:true});
    else ready();
    window.addEventListener('pageshow', event => { if (event.persisted) release(); });
    setTimeout(release, __MAXIMUM__);
})();
JS;
    $script = str_replace( array( '__MINIMUM__', '__MAXIMUM__' ), array( (string) $minimum, (string) $maximum ), $script );
    wp_print_inline_script_tag( $script, array( 'id' => 'pezeshket-app-launch-js', 'data-no-optimize' => '1', 'data-no-defer' => '1', 'data-cfasync' => 'false' ) );
}, 1 );

function pezeshket_app_launch_markup() {
    static $rendered = false;
    if ( $rendered || ! pezeshket_app_launch_enabled() ) {
        return;
    }
    $rendered = true;
    $o = pezeshket_app_options();
    // لوگوی محلی برداری است و زمینه یا فایل فونت جداگانه‌ای به صفحه اضافه نمی‌کند.
    $logo = file_get_contents( get_theme_file_path( 'assets/images/pezeshket-logo.svg' ) );
    $logo = preg_replace( '/<svg\s/', '<svg class="pz-app-launch-mark" aria-hidden="true" focusable="false" ', $logo, 1 );
    echo '<div id="pz-app-launch" aria-hidden="true" dir="rtl"><div class="pz-app-launch-content">' . $logo . '<p class="pz-app-launch-caption">' . esc_html( $o['launch_caption'] ) . '</p><span class="pz-app-launch-progress"></span></div></div>';
}
add_action( 'wp_body_open', 'pezeshket_app_launch_markup', 0 );
add_action( 'wp_footer', 'pezeshket_app_launch_markup', 0 );
