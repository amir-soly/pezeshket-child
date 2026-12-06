const header = document.querySelector('[data-pezeshket-header]');

if (header) {
    const menuButton = header.querySelector('.pezeshket-header__toggle');
    const navigation = header.querySelector('nav');
    const dropdowns = [...navigation.querySelectorAll('details')];
    const search = header.querySelector('#pezeshket-header-search');
    const drawer = header.querySelector('#pezeshket-mobile-menu');
    const installLink = drawer.querySelector('.pezeshket-header__install');
    const navPosition = navigation.previousElementSibling;
    const mobile = window.matchMedia('(max-width: 1050px)');
    const searchButtons = document.querySelectorAll('[data-search-open]');
    const searchContent = search?.querySelector('[data-search-content]');
    const desktopSearchSlot = searchContent?.parentElement;
    const mobileSearchSlot = drawer.querySelector('[data-mobile-search]');

    function closeNavigation() {
        menuButton.setAttribute('aria-expanded', 'false');
        dropdowns.forEach((dropdown) => { dropdown.open = false; });
    }

    menuButton.addEventListener('click', () => {
        installLink.before(navigation);
        if (searchContent) {
            mobileSearchSlot.append(searchContent);
        }
        drawer.showModal();
        menuButton.setAttribute('aria-expanded', 'true');
    });

    drawer.addEventListener('click', (event) => {
        if (event.target === drawer) {
            drawer.close();
        }
    });
    drawer.addEventListener('close', () => {
        navPosition.after(navigation);
        if (searchContent) {
            desktopSearchSlot.append(searchContent);
        }
        closeNavigation();
        if (!search?.open && mobile.matches) {
            menuButton.focus();
        }
    });
    mobile.addEventListener('change', () => {
        if (!mobile.matches && drawer.open) {
            drawer.close();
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
            if (!mobile.matches && event.pointerType === 'mouse') {
                closeOtherDropdowns(dropdown);
                dropdown.open = true;
            }
        });

        dropdown.addEventListener('pointerleave', (event) => {
            if (!mobile.matches && event.pointerType === 'mouse'
                && !dropdown.querySelector(':focus-visible')) {
                dropdown.open = false;
            }
        });

        dropdown.querySelector('summary').addEventListener('click', (event) => {
            if (!mobile.matches && event.pointerType === 'mouse') {
                event.preventDefault();
                return;
            }

            closeOtherDropdowns(dropdown);
        });

        dropdown.addEventListener('focusout', (event) => {
            if (!mobile.matches && !dropdown.contains(event.relatedTarget)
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
        if (event.key !== 'Escape' || search?.open || drawer.open) {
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

    if (search && searchButtons.length) {
        let searchTrigger;

        searchButtons.forEach((button) => {
            button.setAttribute('aria-haspopup', 'dialog');
            button.setAttribute('aria-controls', search.id);
            button.addEventListener('click', (event) => {
                if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
                    return;
                }

                event.preventDefault();
                searchTrigger = button;
                closeNavigation();
                desktopSearchSlot.append(searchContent);
                search.showModal();
                searchContent.querySelector('input[type="search"], input[type="text"]')?.focus({
                    preventScroll: true,
                });
            });
        });

        search.querySelector('[data-search-close]').addEventListener('click', () => search.close());
        search.addEventListener('click', (event) => {
            if (event.target === search) {
                search.close();
            }
        });
        search.addEventListener('close', () => searchTrigger?.focus());
    }
}
