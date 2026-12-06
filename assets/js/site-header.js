const pezeshketSiteHeader = document.querySelector('[data-pezeshket-header]');

if (pezeshketSiteHeader) {
    const header = pezeshketSiteHeader;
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

document.querySelectorAll('[data-pezeshket-header-search]').forEach((search) => {
    const input = search.querySelector('input');
    const items = [...search.querySelectorAll('li')];
    const empty = search.querySelector('[data-pezeshket-header-search-empty]');
    const normalize = (value) => value.replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[\s\u200c]/g, '');

    input.addEventListener('input', () => {
        const query = normalize(input.value);
        items.forEach((item) => { item.hidden = !normalize(item.textContent).includes(query); });
        empty.hidden = items.some((item) => !item.hidden);
    });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            input.closest('dialog')?.close();
        }
    });
});

const pezeshketBannerMobile = window.matchMedia('(max-width: 767px)');
document.querySelectorAll('[data-pezeshket-mobile-href]').forEach((link) => {
    const desktopHref = link.href;
    const updateHref = () => { link.href = pezeshketBannerMobile.matches ? link.dataset.pezeshketMobileHref : desktopHref; };
    pezeshketBannerMobile.addEventListener('change', updateHref);
    updateHref();
});
