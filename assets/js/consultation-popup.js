(() => {
    const popup = document.getElementById('pezeshket-consultation');
    if (!popup || typeof popup.showModal !== 'function') {
        return;
    }

    const oncePerSession = popup.dataset.frequency !== 'page';
    const storageKey = 'pezeshket-consultation-shown';
    const delay = Number(popup.dataset.delay ?? 3) * 1000;

    if (oncePerSession) {
        try {
            if (sessionStorage.getItem(storageKey)) {
                return;
            }
        } catch {
            // The popup still works when storage is disabled.
        }
    }

    popup.addEventListener('click', (event) => {
        if (event.target === popup) {
            popup.close();
        }
    });

    function openPopup() {
        if (document.hidden) {
            document.addEventListener('visibilitychange', openPopup, { once: true });
            return;
        }

        const legacyPopup = document.getElementById('elementor-popup-modal-137395');
        const legacyVisible = legacyPopup?.checkVisibility
            ? legacyPopup.checkVisibility({ opacityProperty: true, visibilityProperty: true })
            : Boolean(legacyPopup?.getClientRects().length && getComputedStyle(legacyPopup).visibility === 'visible');

        const busy = document.documentElement.classList.contains('pz-app-overlay')
            || document.documentElement.classList.contains('pz-app-install-open')
            || document.activeElement?.matches('input, textarea, select, [contenteditable="true"]');

        if (legacyVisible || busy || document.querySelector('dialog[open]')) {
            window.setTimeout(openPopup, 750);
            return;
        }

        popup.showModal();
        const image = popup.querySelector('template');
        if (image) {
            image.replaceWith(image.content);
        }

        if (oncePerSession) {
            try {
                sessionStorage.setItem(storageKey, '1');
            } catch {
                // Storage is optional.
            }
        }
    }

    function schedulePopup() {
        window.setTimeout(openPopup, delay);
    }

    if (popup.hasAttribute('data-wait-for-load') && document.readyState !== 'complete') {
        window.addEventListener('load', schedulePopup, { once: true });
    } else {
        schedulePopup();
    }
})();
