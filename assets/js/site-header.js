const header = document.querySelector('[data-pezeshket-header]');

if (header) {
    const menuButton = header.querySelector('.pezeshket-header__toggle');
    const navigation = header.querySelector('nav');
    const dropdowns = [...navigation.querySelectorAll('details')];
    const searchButton = header.querySelector('[data-search-open]');
    const search = header.querySelector('dialog');
    const desktopHover = window.matchMedia('(min-width: 1051px) and (hover: hover) and (pointer: fine)');

    function closeNavigation() {
        menuButton.setAttribute('aria-expanded', 'false');
        dropdowns.forEach((dropdown) => { dropdown.open = false; });
    }

    menuButton.addEventListener('click', () => {
        if (menuButton.getAttribute('aria-expanded') === 'true') {
            closeNavigation();
        } else {
            menuButton.setAttribute('aria-expanded', 'true');
        }
    });

    function closeOtherDropdowns(active) {
        dropdowns.forEach((dropdown) => {
            if (dropdown !== active) {
                dropdown.open = false;
            }
        });
    }

    dropdowns.forEach((dropdown) => {
        dropdown.addEventListener('pointerenter', (event) => {
            if (desktopHover.matches && event.pointerType === 'mouse') {
                closeOtherDropdowns(dropdown);
                dropdown.open = true;
            }
        });

        dropdown.addEventListener('pointerleave', (event) => {
            if (desktopHover.matches && event.pointerType === 'mouse'
                && !dropdown.contains(document.activeElement)) {
                dropdown.open = false;
            }
        });

        dropdown.querySelector('summary').addEventListener('click', (event) => {
            if (desktopHover.matches && event.pointerType === 'mouse') {
                event.preventDefault();
                return;
            }

            closeOtherDropdowns(dropdown);
        });

        dropdown.addEventListener('focusout', (event) => {
            if (desktopHover.matches && !dropdown.contains(event.relatedTarget)
                && !dropdown.matches(':hover')) {
                dropdown.open = false;
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!header.contains(event.target)) {
            closeNavigation();
        }
    });

    header.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || search?.open) {
            return;
        }

        const openDropdown = dropdowns.find((dropdown) => dropdown.open);

        if (openDropdown) {
            openDropdown.open = false;
            openDropdown.querySelector('summary').focus();
        } else if (menuButton.getAttribute('aria-expanded') === 'true') {
            closeNavigation();
            menuButton.focus();
        }
    });

    if (searchButton && search) {
        searchButton.addEventListener('click', () => {
            closeNavigation();
            search.showModal();
            search.querySelector('input[type="search"], input[type="text"]')?.focus({
                preventScroll: true,
            });
        });

        search.querySelector('[data-search-close]').addEventListener('click', () => search.close());
        search.addEventListener('click', (event) => {
            if (event.target === search) {
                search.close();
            }
        });
        search.addEventListener('close', () => searchButton.focus());
    }
}
