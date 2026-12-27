(() => {
    'use strict';
    const config = window.pzPush;
    const modal = document.getElementById('pz-push-dialog');
    const invite = document.querySelector('[data-pz-push-invite]');
    const wizard = document.getElementById('pz-push-wizard');
    if (!config || !modal || !invite || !wizard) return;
    const status = modal.querySelector('.pz-push-status');
    const inviteStatus = invite.querySelector('[data-pz-push-invite-status]');
    const save = modal.querySelector('[data-pz-push-save]');
    const off = modal.querySelector('[data-pz-push-off]');
    const topics = [...modal.querySelectorAll('input[type="checkbox"]')];
    const code = modal.querySelector('[data-pz-push-code]');
    const wizardStatus = wizard.querySelector('[data-pz-wizard-status]');
    const wizardHint = wizard.querySelector('[data-pz-wizard-hint]');
    const permit = wizard.querySelector('[data-pz-wizard-permit]');
    const coach = wizard.querySelector('[data-pz-permission-coach]');
    const coachTitle = wizard.querySelector('[data-pz-coach-title]');
    const coachDetail = wizard.querySelector('[data-pz-coach-detail]');
    const supported = window.isSecureContext && 'Notification' in window && 'PushManager' in window && 'serviceWorker' in navigator;
    const ios = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
    const visitStore = {
        get: name => { try { return sessionStorage.getItem(name); } catch { return null; } },
        set: (name, value) => { try { sessionStorage.setItem(name, value); } catch {} },
    };
    const store = {
        get: name => { try { return localStorage.getItem(name); } catch { return null; } },
        set: (name, value) => { try { localStorage.setItem(name, value); } catch {} },
        remove: name => { try { localStorage.removeItem(name); } catch {} },
    };
    const key = value => {
        const padded = (value + '='.repeat((4 - value.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/');
        return Uint8Array.from(atob(padded), char => char.charCodeAt(0));
    };
    const tell = message => { status.textContent = message; inviteStatus.textContent = message; wizardStatus.textContent = message; };
    const registration = async () => {
        const ready = await Promise.race([
            navigator.serviceWorker.ready,
            new Promise((_, reject) => setTimeout(() => reject(new Error('worker-timeout')), 10000))
        ]);
        const script = ready.active?.scriptURL || '';
        if (!script || new URL(script).searchParams.get('pezeshket_app') !== 'worker') throw new Error('worker-conflict');
        return ready;
    };
    const request = async (method, endpoint, selected = [], keys = {}) => {
        const response = await fetch(config.endpoint, {
            method, credentials:'same-origin',
            headers:{'Content-Type':'application/json', 'X-WP-Nonce':config.nonce},
            body:JSON.stringify({endpoint, topics:selected, keys}),
        });
        if (!response.ok) throw new Error('server-error');
        return response.json();
    };
    const showCode = value => {
        code.hidden = !value;
        code.textContent = value ? `کد گیرندهٔ این دستگاه: ${value}` : '';
    };
    async function refresh() {
        if (!supported || (ios && !installed)) return;
        try {
            const sub = await (await registration()).pushManager.getSubscription();
            off.hidden = !sub;
            save.textContent = sub ? 'ذخیره موضوع‌ها' : 'فعال‌سازی اعلان‌ها';
            let selected;
            try { selected = JSON.parse(store.get('pzPushTopics') || 'null'); } catch { selected = null; }
            if (Array.isArray(selected)) topics.forEach(input => { input.checked = selected.includes(input.value); });
            showCode(sub ? store.get('pzPushCode') : '');
        } catch { tell('سرویس اعلان‌ها فعلاً آماده نیست. صفحه را تازه‌سازی کنید.'); }
    }
    const open = () => {
        invite.hidden = true;
        tell('');
        if (!supported) tell('این مرورگر از اعلان‌های وب پشتیبانی نمی‌کند.');
        else if (ios && !installed) tell('در آیفون، ابتدا پزشکت را از Safari به صفحهٔ اصلی اضافه کنید؛ سپس از داخل وب‌اپ اعلان‌ها را فعال کنید.');
        modal.showModal();
        refresh();
    };
    document.querySelectorAll('[data-pz-push-open]').forEach(button => {
        button.hidden = !installed;
        if (installed) button.addEventListener('click', open);
    });
    const later = () => {
        store.set('pzPushDecision', JSON.stringify({value:'later', at:Date.now()}));
        visitStore.set('pzPushSeenVisit', '1');
        invite.hidden = true;
    };
    invite.querySelectorAll('[data-pz-push-later]').forEach(button => button.addEventListener('click', () => {
        later();
    }));
    const showStep = number => {
        wizard.querySelectorAll('[data-pz-wizard-step]').forEach(step => { step.hidden = step.dataset.pzWizardStep !== String(number); });
        wizard.querySelectorAll('[data-pz-progress]').forEach(dot => { dot.classList.toggle('is-active', Number(dot.dataset.pzProgress) <= number); });
        coach.hidden = number !== 2 || !supported || Notification.permission !== 'default';
    };
    invite.querySelector('[data-pz-push-accept]').addEventListener('click', () => {
        invite.hidden = true;
        tell('');
        showStep(1);
        wizard.showModal();
    });
    wizard.querySelector('[data-pz-wizard-next]').addEventListener('click', () => {
        showStep(2);
        if (ios && !installed) {
            wizardHint.textContent = 'در آیفون، ابتدا از منوی Safari گزینهٔ «افزودن به صفحهٔ اصلی» را بزنید، سپس وب‌اپ پزشکت را باز کنید و این راهنما را ادامه دهید.';
            permit.disabled = true;
        } else if (!supported) {
            wizardHint.textContent = 'مرورگر فعلی از پوش نوتیفیکیشن وب پشتیبانی نمی‌کند. با نسخهٔ به‌روز Chrome، Edge یا Firefox امتحان کنید.';
            permit.disabled = true;
        } else if (Notification.permission === 'denied') {
            wizardHint.textContent = 'اعلان‌ها قبلاً در تنظیمات این سایت مسدود شده‌اند. از آیکون کنار آدرس سایت، دسترسی Notifications را روی Allow بگذارید و صفحه را تازه‌سازی کنید.';
            permit.disabled = true;
        } else {
            wizardHint.textContent = 'بعد از زدن دکمهٔ زیر، پنجرهٔ اجازهٔ اعلان خود مرورگر باز می‌شود. گزینهٔ «اجازه دادن» را بزنید؛ دسترسی به حساب گوگل لازم نیست.';
            permit.disabled = false;
            coachTitle.textContent = 'اینجا «اجازه دادن» را بزنید';
            coachDetail.textContent = 'فلش به محل معمول پنجرهٔ مرورگر اشاره می‌کند.';
        }
    });
    if (navigator.permissions?.query) {
        navigator.permissions.query({name:'notifications'}).then(permission => {
            permission.addEventListener('change', () => {
                if (!wizard.open || wizard.querySelector('[data-pz-wizard-step="2"]').hidden) return;
                if (permission.state === 'granted') {
                    coach.hidden = true;
                    wizardHint.textContent = 'اجازهٔ مرورگر فعال شد. برای ثبت نهایی این دستگاه، دکمهٔ زیر را بزنید.';
                    permit.textContent = 'تکمیل ثبت اعلان‌ها';
                    permit.disabled = false;
                } else if (permission.state === 'denied') {
                    coach.hidden = true;
                    wizardHint.textContent = 'اعلان‌ها در تنظیمات مرورگر مسدود شده‌اند. از آیکون کنار آدرس سایت، Notifications را روی Allow بگذارید.';
                    permit.disabled = true;
                }
            });
        }).catch(() => {});
    }
    wizard.querySelector('[data-pz-wizard-close]').addEventListener('click', () => wizard.close());
    wizard.querySelector('[data-pz-wizard-done]').addEventListener('click', () => wizard.close());
    const settings = wizard.querySelector('[data-pz-wizard-settings]');
    settings.hidden = !installed;
    settings.addEventListener('click', () => { wizard.close(); open(); });
    wizard.addEventListener('close', () => {
        coach.hidden = true;
        let decision;
        try { decision = JSON.parse(store.get('pzPushDecision') || 'null'); } catch { decision = null; }
        if (!decision || !['accepted', 'denied'].includes(decision.value)) later();
    });
    async function activate(selected, button) {
        if (!supported) { tell('این مرورگر از اعلان‌های وب پشتیبانی نمی‌کند.'); return false; }
        if (ios && !installed) { tell('در آیفون ابتدا پزشکت را به صفحهٔ اصلی اضافه کنید.'); return false; }
        if (!selected.length) { tell('دست‌کم یک موضوع را انتخاب کنید.'); return false; }
        button.disabled = true;
        try {
            // The browser permission prompt must follow this explicit user click.
            const permission = await Notification.requestPermission();
            coach.hidden = true;
            if (permission !== 'granted') {
                store.set('pzPushDecision', JSON.stringify({value:permission === 'denied' ? 'denied' : 'later', at:Date.now()}));
                wizardHint.textContent = permission === 'denied'
                    ? 'برای فعال‌سازی بعدی، از آیکون کنار آدرس سایت در مرورگر، Notifications را روی Allow بگذارید و صفحه را تازه‌سازی کنید.'
                    : 'پنجرهٔ اجازه بسته شد. هر زمان آماده بودید دوباره از همین مرحله درخواست را باز کنید.';
                tell('اجازهٔ اعلان صادر نشد. در تنظیمات مرورگر می‌توانید آن را تغییر دهید.');
                return false;
            }
            const reg = await registration();
            let sub = await reg.pushManager.getSubscription();
            const created = !sub;
            if (!sub) sub = await reg.pushManager.subscribe({userVisibleOnly:true, applicationServerKey:key(config.key)});
            let result;
            try {
                const data = sub.toJSON();
                result = await request('POST', data.endpoint, selected, data.keys);
            } catch (error) {
                if (created) await sub.unsubscribe().catch(() => {});
                throw error;
            }
            store.set('pzPushTopics', JSON.stringify(selected));
            store.set('pzPushDecision', JSON.stringify({value:'accepted', at:Date.now()}));
            if (result.code) { store.set('pzPushCode', result.code); showCode(result.code); }
            tell('اعلان‌های پزشکت روی این دستگاه فعال شدند.');
            if (invite.contains(button)) setTimeout(() => { invite.hidden = true; }, 3500);
            off.hidden = false;
            save.textContent = 'ذخیره موضوع‌ها';
            return true;
        } catch { tell('فعال‌سازی انجام نشد. اتصال و تنظیمات مرورگر را بررسی کنید.'); return false; }
        finally { button.disabled = false; }
    }
    save.addEventListener('click', () => activate(topics.filter(input => input.checked).map(input => input.value), save));
    permit.addEventListener('click', async () => { if (await activate(['article', 'promo'], permit)) showStep(3); });
    off.addEventListener('click', async () => {
        off.disabled = true;
        try {
            const sub = await (await registration()).pushManager.getSubscription();
            if (sub) {
                await request('DELETE', sub.endpoint);
                await sub.unsubscribe();
            }
            store.remove('pzPushTopics');
            store.remove('pzPushCode');
            store.remove('pzPushDecision');
            showCode('');
            tell('اعلان‌ها خاموش شدند.');
            off.hidden = true;
            save.textContent = 'فعال‌سازی اعلان‌ها';
        } catch { tell('خاموش کردن اعلان‌ها انجام نشد. دوباره تلاش کنید.'); }
        finally { off.disabled = false; }
    });
    async function inviteWhenReady() {
        if ((!supported && !(ios && !installed && window.isSecureContext)) || (supported && Notification.permission === 'denied')) return;
        try {
            const decision = JSON.parse(store.get('pzPushDecision') || 'null');
            if (decision?.value === 'accepted') return;
            if (decision?.value === 'later' && config.repeat === 'day' && Date.now() - decision.at < 86400000) return;
            if (config.repeat === 'visit' && visitStore.get('pzPushSeenVisit')) return;
            if (decision?.value === 'denied') {
                if (Notification.permission === 'denied') return;
                store.remove('pzPushDecision');
            }
            if (supported && await (await registration()).pushManager.getSubscription()) return;
            if (!modal.open && !wizard.open) {
                invite.hidden = false;
                visitStore.set('pzPushSeenVisit', '1');
            }
        } catch { /* A missing or conflicting service worker cannot accept subscriptions. */ }
    }
    setTimeout(inviteWhenReady, Number(config.promptDelay) || 12000);
})();
