(() => {
    const popup = document.getElementById('pezeshket-consultation');
    const storageKey = 'pezeshket-consultation-seen';

    if (!popup || typeof popup.showModal !== 'function') {
        return;
    }

    try {
        if (sessionStorage.getItem(storageKey)) {
            return;
        }
    } catch {
        // The popup still works when storage is disabled.
    }

    popup.addEventListener('click', (event) => {
        if (event.target === popup) {
            popup.close();
        }
    });

    function openPopup() {
        const legacyPopup = document.getElementById('elementor-popup-modal-137395');
        const legacyPopupVisible = legacyPopup?.checkVisibility
            ? legacyPopup.checkVisibility({ checkOpacity: true, checkVisibilityCSS: true })
            : Boolean(legacyPopup?.getClientRects().length);

        if (legacyPopupVisible) {
            return;
        }

        if (document.hidden || document.querySelector('dialog[open]')) {
            window.setTimeout(openPopup, 1500);
            return;
        }

        const image = popup.querySelector('template');
        image.replaceWith(image.content);
        popup.showModal();

        try {
            sessionStorage.setItem(storageKey, '1');
        } catch {
            // Storage is optional.
        }
    }

    window.setTimeout(openPopup, 3000);
})();
