(() => {
    const config = window.pezeshketLinkPopup;
    if (!config) return;

    const alreadyAttempted = () => document.cookie.split(';').some(value => value.trim().startsWith(config.cookie + '='));
    if (alreadyAttempted()) return;

    function openLink(event) {
        if (!event.isTrusted || event.defaultPrevented || event.button !== 0
            || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey
            || event.target.closest?.('form, dialog, button, [role="button"], [contenteditable], [popover], a[target="_blank"], a[download]')
            || document.querySelector('dialog[open]')
            || document.documentElement.matches('.pz-app-overlay, .pz-app-install-open')) {
            return;
        }

        document.removeEventListener('click', openLink);
        if (alreadyAttempted()) return;

        // حتی اگر مرورگر پنجره را مسدود کند، در هر کلیک دوباره تلاش نمی‌کنیم.
        document.cookie = config.cookie + '=1; Max-Age=3600; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        window.open(config.url, '_blank', 'noopener,noreferrer');
    }

    document.addEventListener('click', openLink);
})();
