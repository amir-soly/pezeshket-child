(() => {
    const popup = document.getElementById('pezeshket-consultation');
    if (!popup || typeof popup.showModal !== 'function') {
        return;
    }

    const compact = popup.classList.contains('pezeshket-consultation--compact');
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
        if (!compact && event.target === popup) {
            popup.close();
        }
    });

    if (compact) {
        popup.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                popup.close();
            }
        });
    }

    function openPopup() {
        if (document.hidden) {
            document.addEventListener('visibilitychange', openPopup, { once: true });
            return;
        }

        const legacyPopup = document.getElementById('elementor-popup-modal-137395');
        const legacyVisible = legacyPopup?.checkVisibility
            ? legacyPopup.checkVisibility({ opacityProperty: true, visibilityProperty: true })
            : Boolean(legacyPopup?.getClientRects().length && getComputedStyle(legacyPopup).visibility === 'visible');

        if (legacyVisible || document.querySelector('dialog[open]')) {
            window.setTimeout(openPopup, 750);
            return;
        }

        if (compact) {
            // Leave focus where it is when the homepage card appears.
            popup.open = true;
        } else {
            popup.showModal();
        }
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

    window.setTimeout(openPopup, delay);
})();
