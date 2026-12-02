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
        // Let the old popup handle the page until its Elementor template is disabled.
        if (document.querySelector('[data-elementor-type="popup"][data-elementor-id="137395"]')) {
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
