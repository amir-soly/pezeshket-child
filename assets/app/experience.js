(() => {
    'use strict';
    const config = window.pezeshketApp;
    if (!config) return;
    const html = document.documentElement;
    const media = matchMedia(`(max-width: ${config.breakpoint}px)`);
    const headerDesktop = matchMedia('(min-width: 1051px)');
    let engaged = false, interactionAt = 0;
    const standalone = matchMedia('(display-mode: standalone)');
    const dock = document.getElementById('pz-app-dock');
    const chatButton = dock?.querySelector('.pz-app-chat');
    const assistantSlot = dock?.querySelector('.pz-app-assistant-slot');
    const assistantItem = dock?.querySelector('[data-pezeshket-assistant]');
    let aiWasOpen = false, aiOpener;
    const chatStatus = dock?.querySelector('[data-app-chat-status]');
    const install = document.getElementById('pz-app-install');
    const installButton = install?.querySelector('[data-app-prompt]');
    const guide = install?.querySelector('.pz-app-install-guide');
    const status = install?.querySelector('[role="status"]');
    const manual = document.querySelector('.pz-app-manual');
    const keys = {dismissed:'pezeshket-app-dismissed', visits:'pezeshket-app-visits', session:'pezeshket-app-session', shown:'pezeshket-app-shown', launched:'pezeshket-app-launched', installed:'pezeshket-app-installed'};
    const ios = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    let promptEvent, trigger, chatOpen = false, chatReported = false, started = Date.now(), queued = false;
    let chatRequested = 0, chatFailed = false, chatPending = false;
    let nativeChat, assistant, updateRegistration, announced = false;
    let visitCount = 1, visited = false;
    let suggestionTimer;
    function stored(storage, key, fallback = '') {
        try { return storage.getItem(key) ?? fallback; } catch { return fallback; }
    }
    function save(storage, key, value) {
        try { storage.setItem(key, String(value)); } catch { /* Continue without browser storage. */ }
    }
    if (!stored(sessionStorage, keys.session)) {
        visitCount = Number(stored(localStorage, keys.visits, '0')) + 1;
        save(localStorage, keys.visits, visitCount);
        save(sessionStorage, keys.session, '1');
    } else visitCount = Number(stored(localStorage, keys.visits, '1'));
    function flag(name, active) {
        if (html.classList.contains(name) !== Boolean(active)) html.classList.toggle(name, Boolean(active));
    }
    function appMode() { return standalone.matches || navigator.standalone === true; }
    function event(name, extra = {}) {
        if (config.preview) return;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({event:name, placement:'mobile_app', display_mode:appMode()?'standalone':'browser', page_type:config.pageType, ...extra});
    }
    function editable() {
        const el = document.activeElement;
        return el && (el.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName));
    }
    function visible(el) {
        return Boolean(el && !el.hidden && el.getClientRects().length && getComputedStyle(el).visibility !== 'hidden' && getComputedStyle(el).display !== 'none');
    }
    function isBusy() {
        return chatOpen || editable() || Boolean(document.querySelector('dialog[open]:not(#pz-app-install), .elementor-popup-modal:not([style*="display: none"])')) || visible(assistant?.querySelector('.pza-panel'));
    }
    function closeInstall(dismiss = false, restoreFocus = true) {
        if (!install || install.hidden) return;
        if (dismiss) {
            save(localStorage, keys.dismissed, Date.now());
            event('pwa_install_dismissed', {install_method:promptEvent?'browser':'manual'});
        }
        if (typeof install.hidePopover === 'function' && install.matches(':popover-open')) install.hidePopover();
        install.hidden = true;
        flag('pz-app-install-open', false);
        // اگر فرم یا گفتگویی باز شد، پیشنهاد خودکار را بعد از پایان آن دوباره نشان می‌دهیم.
        if (!dismiss && !restoreFocus && !trigger) {
            try { sessionStorage.removeItem(keys.shown); } catch {}
        }
        if (restoreFocus && trigger) {
            const target = visible(trigger) ? trigger : document.querySelector('.pezeshket-header__toggle');
            if (visible(target)) target.focus({preventScroll:true});
        }
        refresh();
    }
    function hideGuide() {
        guide.hidden = true;
        installButton.textContent = config.installLabel;
        installButton.setAttribute('aria-expanded', 'false');
    }
    function manualGuide() {
        guide.hidden = false;
        guide.querySelector('[data-app-platform-guide]').textContent = ios
            ? 'در آیفون و آیپد از منوی اشتراک‌گذاری، «افزودن به صفحه اصلی» را انتخاب کنید. اگر این گزینه دیده نشد، همین آدرس را در Safari باز کنید.'
            : 'از منوی مرورگر گزینه «نصب برنامه» یا «افزودن به صفحه اصلی» را پیدا کنید. در صورت نبودن گزینه، این مرورگر در حال حاضر نصب را ارائه نمی‌کند.';
        installButton.textContent = 'بستن راهنما';
        installButton.setAttribute('aria-expanded', 'true');
        if (ios) event('pwa_ios_guide_view', {install_method:'ios_manual'});
    }
    function openInstall(button, mode = config.mode, preview = false) {
        if (!install || appMode() || (!preview && (!config.surface || isBusy()))) return;
        if (!install.hidden) { if (button) installButton?.focus({preventScroll:true}); return; }
        trigger = button || null;
        install.className = 'pz-app-install pz-app-install--compact ' + (media.matches ? 'pz-app-install--floating' : 'pz-app-install--top');
        hideGuide();
        status.textContent = '';
        document.querySelector('#pezeshket-mobile-menu[open]')?.close();
        install.hidden = false;
        if (typeof install.showPopover === 'function') install.showPopover();
        if (button) installButton?.focus({preventScroll:true});
        flag('pz-app-install-open', true);
        save(sessionStorage, keys.shown, '1');
        event('pwa_install_banner_view', {placement:media.matches?'floating':'top', install_method:promptEvent?'browser':ios?'ios_manual':'manual'});
        refresh();
    }
    install?.querySelectorAll('[data-app-dismiss]').forEach(button => button.addEventListener('click', () => closeInstall(true)));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && install && !install.hidden) closeInstall(true); });
    install?.addEventListener('toggle', e => {
        if (e.newState === 'closed' && !install.hidden) {
            install.hidden = true; flag('pz-app-install-open', false); scheduleRefresh();
        }
    });
    config.installLabel = installButton?.textContent;
    installButton?.addEventListener('click', async () => {
        if (installButton.disabled) return;
        if (!promptEvent && !guide.hidden) { hideGuide(); return; }
        event('pwa_install_click', {install_method:promptEvent?'browser':ios?'ios_manual':'manual'});
        if (!promptEvent) { manualGuide(); return; }
        const pending = promptEvent;
        promptEvent = null;
        installButton.disabled = true;
        try {
            event('pwa_install_prompt', {install_method:'browser'});
            await pending.prompt();
            const choice = await pending.userChoice;
            event(choice.outcome === 'accepted'?'pwa_install_accepted':'pwa_install_dismissed', {install_method:'browser'});
            save(localStorage, keys.dismissed, Date.now());
            closeInstall();
        } catch {
            status.textContent = 'مرورگر پنجره نصب را ارائه نکرد. از راهنمای نصب دستی استفاده کنید.';
            manualGuide();
        } finally {
            installButton.disabled = false;
        }
    });
    window.addEventListener('beforeinstallprompt', eventObject => {
        if (!config.pwa) return;
        eventObject.preventDefault();
        promptEvent = eventObject;
        if (install && !install.hidden) hideGuide();
        refresh();
    });
    window.addEventListener('appinstalled', () => {
        promptEvent = null;
        save(localStorage, keys.installed, '1');
        closeInstall();
        event('pwa_installed', {install_method:'browser'});
        refresh();
    });
    document.querySelectorAll('[data-app-preview]').forEach(button => button.addEventListener('click', () => openInstall(button, button.dataset.appPreview, true)));
    document.querySelector('[data-app-reset]')?.addEventListener('click', eventObject => {
        try {
            Object.values(keys).forEach(key => { localStorage.removeItem(key); sessionStorage.removeItem(key); });
        } catch { /* Storage may be disabled. */ }
        eventObject.target.parentElement.querySelector('[role="status"]').textContent = 'وضعیت این مرورگر پاک شد. صفحه را تازه کنید.';
    });
    document.addEventListener('click', eventObject => {
        const button = eventObject.target.closest('[data-app-install]');
        if (!button) return;
        // Close the drawer before checking whether another dialog is open.
        document.querySelector('#pezeshket-mobile-menu[open]')?.close();
        openInstall(button);
    });
    dock?.querySelectorAll('[data-app-item]').forEach(link => link.addEventListener('click', () => {
        const id = link.dataset.appItem;
        event('bottom_nav_click', {item_name:id});
        if (['consult','doctors','account'].includes(id)) event('bottom_nav_' + id + '_click', {item_name:id});
    }));
    function chatState(open) {
        if (!open) chatRequested = 0;
        chatOpen = open;
        if (open && !chatReported) { event('bottom_nav_chat_open'); chatReported = true; }
        if (!open) chatReported = false;
        refresh();
    }
    window.addEventListener('goftino_openWidget', () => chatState(true));
    window.addEventListener('goftino_closeWidget', () => chatState(false));
    window.addEventListener('goftino_ready', () => { chatFailed = false; refresh(); });
    function chatMessage(message) {
        if (!chatStatus) return;
        chatStatus.textContent = message;
        chatStatus.hidden = false;
        setTimeout(() => { chatStatus.hidden = true; }, 7000);
    }
    function nativeChatLauncher() {
        try { return nativeChat?.contentDocument?.getElementById('box-widget-icon'); } catch { return null; }
    }
    function revealChat() {
        nativeChat = document.getElementById('goftino_w');
        if (nativeChat) {
            nativeChat.inert = false;
            nativeChat.classList.remove('pz-app-native-chat');
        }
    }
    const pause = ms => new Promise(resolve => setTimeout(resolve, ms));
    chatButton?.addEventListener('click', async () => {
        if (chatPending) return;
        chatPending = true;
        chatFailed = false;
        chatButton.setAttribute('aria-busy', 'true');
        try {
            // اولین کلیک می‌تواند بارگذاری تنبل ابزار اصلی را شروع کند.
            if (typeof window.Goftino?.open !== 'function' && !document.getElementById('goftino_w')) {
                chatMessage('در حال اتصال به پشتیبانی…');
                for (let attempt = 0; attempt < 20 && typeof window.Goftino?.open !== 'function' && !document.getElementById('goftino_w'); attempt++) await pause(400);
            }
            revealChat();
            chatRequested = Date.now();
            try { window.Goftino?.open?.(); } catch { /* Try the original launcher below. */ }
            // در نسخه‌هایی که API آماده نیست، همان لانچر اصلی داخل iframe کلیک می‌شود.
            for (let attempt = 0; attempt < 6 && !chatOpen; attempt++) {
                await pause(150);
                refresh();
            }
            if (!chatOpen) {
                revealChat();
                nativeChatLauncher()?.click();
                for (let attempt = 0; attempt < 6 && !chatOpen; attempt++) { await pause(150); refresh(); }
            }
            if (!chatOpen) throw new Error('Goftino unavailable');
            if (chatStatus) chatStatus.hidden = true;
        } catch {
            chatFailed = true;
            chatRequested = 0;
            chatOpen = false;
            revealChat();
            chatMessage('ارتباط با پشتیبانی برقرار نشد. لطفاً دوباره تلاش کنید.');
        } finally {
            chatPending = false;
            chatButton.removeAttribute('aria-busy');
            refresh();
        }
    });
    // این بخش فقط پنجرهٔ خود افزونه را به منوی پایین وصل می‌کند.
    function openAssistant(trigger) {
        const root = document.querySelector('.pza-root');
        const panel = root?.querySelector('.pza-panel');
        const toggle = root?.querySelector('.pza-toggle');
        if (!panel || !toggle) return false;
        if (panel.hidden) {
            if (window.PezeshketAssistant?.open) window.PezeshketAssistant.open();
            else toggle.click();
        }
        if (panel.hidden) return false;
        aiOpener = trigger;
        scheduleRefresh();
        return true;
    }
    function closeAssistant() {
        const root = document.querySelector('.pza-root');
        if (!root || root.querySelector('.pza-panel')?.hidden !== false) return false;
        if (window.PezeshketAssistant?.close) window.PezeshketAssistant.close();
        else root.querySelector('.pza-close-all')?.click();
        return root.querySelector('.pza-panel')?.hidden === true;
    }
    window.pezeshketAssistantBridge = Object.freeze({
        open: () => openAssistant(), close: closeAssistant,
        isOpen: () => visible(document.querySelector('.pza-root .pza-panel')),
    });
    assistantItem?.addEventListener('click', e => {
        if (!openAssistant(assistantItem)) return;
        e.preventDefault();
        event('bottom_nav_click', {item_name:'assistant'});
    });
    function refresh() {
        queued = false;
        const mobile = media.matches;
        const active = mobile && config.nav;
        flag('pz-app-mobile', mobile);
        flag('pz-app-nav-on', active);
        flag('pz-app-nav-labels', Boolean(config.labels));
        flag('pz-app-standalone', appMode());
        if (appMode() && !announced) { event('pwa_standalone_open'); announced = true; }
        assistant = document.querySelector('.pza-root');
        if (assistant && assistant.classList.contains('pza-in-app') !== Boolean(active && config.ai)) assistant.classList.toggle('pza-in-app', Boolean(active && config.ai));
        const aiInMenu = config.ai && config.aiPlacement === 'menu' && Boolean(assistant?.querySelector('.pza-toggle'));
        if (assistantItem) assistantItem.hidden = !aiInMenu;
        const aiDocked = active && config.ai && config.aiPlacement === 'dock' && Boolean(assistant?.querySelector('.pza-toggle'));
        flag('pz-app-assistant-docked', aiDocked);
        if (assistantSlot) assistantSlot.hidden = !aiDocked;
        if (assistant) {
            if (assistant.classList.contains('pza-in-dock') !== aiDocked) assistant.classList.toggle('pza-in-dock', aiDocked);
            if (assistant.dataset.appDockSide !== config.floatSide) assistant.dataset.appDockSide = config.floatSide || 'left';
        }
        const consult = dock?.querySelector('[data-app-item="consult"]');
        const consultLabel = consult?.querySelector('span:last-child');
        const compactNavigation = active && Boolean(config.labels);
        if (compactNavigation && consultLabel?.textContent === 'مشاوره فوری') {
            consultLabel.dataset.fullLabel = consultLabel.textContent;
            consult.setAttribute('aria-label', consultLabel.textContent);
            consultLabel.textContent = 'مشاوره';
        } else if (!compactNavigation && consultLabel?.dataset.fullLabel) {
            consultLabel.textContent = consultLabel.dataset.fullLabel;
            delete consultLabel.dataset.fullLabel;
            consult.removeAttribute('aria-label');
        }
        if (assistant && assistant.classList.contains('pz-app-ai-in-nav') !== Boolean(aiInMenu && active)) assistant.classList.toggle('pz-app-ai-in-nav', Boolean(aiInMenu && active));
        const aiOpen = visible(assistant?.querySelector('.pza-panel'));
        if (aiOpen && !aiWasOpen) event('bottom_nav_ai_open');
        const restoreAIFocus = aiWasOpen && !aiOpen && aiOpener;
        aiWasOpen = aiOpen;
        nativeChat = document.getElementById('goftino_w');
        const rect = nativeChat?.getBoundingClientRect();
        const ready = !chatFailed && config.chat && Boolean(nativeChat) && (typeof window.Goftino?.open === 'function' || Boolean(nativeChatLauncher()));
        // پنجرهٔ خوشامد گفتینو گاهی کوتاه است؛ عرض بازشده هم باید در تشخیص لحاظ شود.
        if (ready && rect?.width > 180 && rect?.height > 100 && chatRequested > 0 && visible(nativeChat)) {
            chatOpen = true;
            if (!chatReported) { chatReported = true; event('bottom_nav_chat_open'); }
        }
        const nativeSmall = ready && rect?.width <= 180 && rect?.height <= 300;
        if (chatOpen && nativeSmall && Date.now() - chatRequested > 1200) { chatOpen = false; chatReported = false; }
        if (nativeChat) {
            const hide = active && ready && !chatOpen && (nativeSmall || !chatRequested);
            if (nativeChat.classList.contains('pz-app-native-chat') !== hide) nativeChat.classList.toggle('pz-app-native-chat', hide);
            nativeChat.inert = hide;
        }
        if (chatButton) {
            chatButton.hidden = !config.chat;
            chatButton.title = 'گفتگو با پشتیبانی';
            if (ready && chatStatus) chatStatus.hidden = true;
        }
        const keyboard = editable() && (mobile || Boolean(window.visualViewport && window.innerHeight - visualViewport.height > 140));
        flag('pz-app-keyboard', keyboard);
        flag('pz-app-overlay', isBusy());
        if (dock) dock.hidden = !active;
        if (install && !install.hidden) {
            install.classList.toggle('pz-app-install--floating', media.matches);
            install.classList.toggle('pz-app-install--top', !media.matches);
            if (isBusy()) closeInstall(false, false);
        }
        if (restoreAIFocus && visible(aiOpener)) { aiOpener.focus({preventScroll:true}); aiOpener = null; }
        if (active && !visited) { visited = true; event('bottom_nav_view'); }
        if (manual) {
            const hideManual = !config.pwa || appMode() || !config.surface || Boolean(stored(localStorage, keys.installed));
            if (manual.hidden !== hideManual) manual.hidden = hideManual;
            const slot = headerDesktop.matches ? document.querySelector('.pezeshket-header__actions') : document.querySelector('#pezeshket-mobile-menu .pezeshket-header__drawer-content');
            if (slot && manual.parentElement !== slot) slot.append(manual);
        }
        checkSuggestion();
    }
    function scheduleRefresh() {
        if (queued) return;
        queued = true;
        requestAnimationFrame(refresh);
    }
    function checkSuggestion() {
        clearTimeout(suggestionTimer);
        if (!install || !install.hidden || !config.pwa || !config.install || !config.installAllowed || appMode() || stored(localStorage, keys.installed)) return;
        if ((config.installDevice === 'mobile' && !media.matches) || (config.installDevice === 'desktop' && media.matches)) return;
        if (stored(sessionStorage, keys.shown)) return;
        const last = Number(stored(localStorage, keys.dismissed, '0'));
        if (Date.now() - last < config.cooldown * 86400000) return;
        if (document.hidden || isBusy() || visible(document.querySelector('.pz-app-update'))) {
            suggestionTimer = setTimeout(checkSuggestion, 1000);
            return;
        }
        // پنجره مرورگر فقط با کلیک کاربر باز می‌شود؛ خود کارت منتظر کلیک یا رویداد نصب نمی‌ماند.
        if (config.installTrigger !== 'conditional') {
            const remaining = Math.max(1000, Number(config.autoDelay || 8) * 1000) - (Date.now() - started);
            if (remaining > 0) suggestionTimer = setTimeout(checkSuggestion, remaining);
            else openInstall();
            return;
        }
        if (!engaged || performance.now() - interactionAt < 450) return;
        const length = document.documentElement.scrollHeight - innerHeight;
        const progress = length > 0 ? scrollY / length * 100 : 0;
        const checks = [];
        if (config.delay > 0) checks.push(Date.now() - started >= config.delay * 1000);
        if (config.scroll > 0) checks.push(progress >= config.scroll);
        if (config.visits > 0) checks.push(visitCount >= config.visits);
        if (!checks.length || (config.logic === 'and' ? checks.every(Boolean) : checks.some(Boolean))) openInstall();
        else if (config.delay > 0 && Date.now() - started < config.delay * 1000) suggestionTimer = setTimeout(checkSuggestion, config.delay * 1000 - (Date.now() - started));
    }
    media.addEventListener('change', scheduleRefresh);
    standalone.addEventListener('change', scheduleRefresh);
    function markEngaged() {
        if (engaged) return;
        engaged = true; interactionAt = performance.now();
        setTimeout(checkSuggestion, 460);
    }
    window.addEventListener('pointerdown', markEngaged, {once:true, passive:true});
    window.addEventListener('keydown', markEngaged, {once:true});
    window.addEventListener('scroll', () => { if (scrollY > 48) markEngaged(); scheduleRefresh(); }, {passive:true});
    window.addEventListener('resize', scheduleRefresh, {passive:true});
    window.visualViewport?.addEventListener('resize', scheduleRefresh);
    document.addEventListener('focusin', scheduleRefresh);
    document.addEventListener('focusout', scheduleRefresh);
    document.addEventListener('visibilitychange', scheduleRefresh);
    const observer = new MutationObserver(records => {
        if (records.some(record => !record.target.closest?.('#pz-app-install, #pz-app-dock') && record.target !== html)) scheduleRefresh();
    });
    observer.observe(document.body, {subtree:true, childList:true, attributes:true, attributeFilter:['hidden','class','style','open']});
    refresh();

    async function registerWorker() {
        if (!config.pwa || !('serviceWorker' in navigator) || !window.isSecureContext) return;
        try {
            // A third-party manifest or worker owns this site until the administrator resolves it.
            const manifests = [...document.querySelectorAll('link[rel="manifest"]')];
            const otherManifest = manifests.some(link => !new URL(link.href).searchParams.has('pezeshket_app'));
            const registrations = await navigator.serviceWorker.getRegistrations();
            const foreign = registrations.some(reg => [reg.active,reg.waiting,reg.installing].some(worker => worker && new URL(worker.scriptURL).searchParams.get('pezeshket_app') !== 'worker'));
            if (otherManifest) manifests.filter(link => new URL(link.href).searchParams.has('pezeshket_app')).forEach(link => link.remove());
            if (foreign || otherManifest) return;
            const registration = await navigator.serviceWorker.register(config.worker, {scope:config.scope, updateViaCache:'none'});
            updateRegistration = registration;
            const offer = () => {
                if (!registration.waiting || !navigator.serviceWorker.controller) return;
                const notice = document.querySelector('.pz-app-update');
                if (notice) notice.hidden = false;
            };
            offer();
            registration.addEventListener('updatefound', () => {
                registration.installing?.addEventListener('statechange', offer);
            });
            document.querySelector('.pz-app-update button')?.addEventListener('click', () => {
                if (isBusy()) return;
                updateRegistration.waiting?.postMessage({type:'ACTIVATE_PEZESHKET_UPDATE'});
            });
            let refreshing = false;
            navigator.serviceWorker.addEventListener('controllerchange', () => {
                if (!navigator.serviceWorker.controller || refreshing) return;
                // The first installation should not reload a form or the current article.
                if (document.querySelector('.pz-app-update')?.hidden === false) {
                    refreshing = true;
                    location.reload();
                }
            });
        } catch { /* The site remains available if installation is blocked by the browser or network. */ }
    }
    if (document.readyState === 'complete') registerWorker();
    else window.addEventListener('load', registerWorker, {once:true});
})();
