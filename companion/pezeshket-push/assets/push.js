(() => {
    'use strict';
    const config = window.pzPush;
    const modal = document.getElementById('pz-push-dialog');
    if (!config || !modal) return;
    const status = modal.querySelector('.pz-push-status');
    const save = modal.querySelector('[data-pz-push-save]');
    const off = modal.querySelector('[data-pz-push-off]');
    const topics = [...modal.querySelectorAll('input[type="checkbox"]')];
    const code = modal.querySelector('[data-pz-push-code]');
    const supported = window.isSecureContext && 'Notification' in window && 'PushManager' in window && 'serviceWorker' in navigator;
    const ios = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
    const key = value => {
        const padded = (value + '='.repeat((4 - value.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/');
        return Uint8Array.from(atob(padded), char => char.charCodeAt(0));
    };
    const tell = message => { status.textContent = message; };
    const registration = async () => {
        const ready = await Promise.race([
            navigator.serviceWorker.ready,
            new Promise((_, reject) => setTimeout(() => reject(new Error('worker-timeout')), 10000))
        ]);
        const script = ready.active?.scriptURL || '';
        if (new URL(script).searchParams.get('pezeshket_app') !== 'worker') throw new Error('worker-conflict');
        return ready;
    };
    const request = async (method, endpoint, selected = [], keys = {}) => {
        const response = await fetch(config.endpoint, {
            method, credentials: 'same-origin',
            headers: {'Content-Type':'application/json', 'X-WP-Nonce':config.nonce},
            body: JSON.stringify({endpoint, topics:selected, keys}),
        });
        if (!response.ok) throw new Error('server-error');
        return response.json();
    };
    async function refresh() {
        if (!supported || (ios && !installed)) return;
        try {
            const sub = await (await registration()).pushManager.getSubscription();
            off.hidden = !sub;
            save.textContent = sub ? 'ذخیره موضوع‌ها' : 'فعال‌سازی اعلان‌ها';
            try {
                const selected = JSON.parse(localStorage.getItem('pzPushTopics') || 'null');
                if (Array.isArray(selected)) topics.forEach(input => { input.checked = selected.includes(input.value); });
                const savedCode = localStorage.getItem('pzPushCode');
                if (savedCode && sub) { code.textContent = `کد گیرندهٔ این دستگاه: ${savedCode}`; code.hidden = false; }
            } catch {}
        } catch { tell('سرویس اعلان‌ها فعلاً آماده نیست. صفحه را تازه‌سازی کنید.'); }
    }
    document.querySelectorAll('[data-pz-push-open]').forEach(button => button.addEventListener('click', () => {
        tell('');
        if (!supported) tell('این مرورگر از اعلان‌های وب پشتیبانی نمی‌کند.');
        else if (ios && !installed) tell('در آیفون، ابتدا پزشکت را از Safari به صفحهٔ اصلی اضافه کنید؛ سپس از داخل وب‌اپ اعلان‌ها را فعال کنید.');
        modal.showModal();
        refresh();
    }));
    save.addEventListener('click', async () => {
        if (!supported || (ios && !installed)) return;
        const selected = topics.filter(input => input.checked).map(input => input.value);
        if (!selected.length) return tell('دست‌کم یک موضوع را انتخاب کنید.');
        save.disabled = true;
        try {
            // Permission is requested only after this explicit click.
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') return tell('برای دریافت اعلان‌ها، دسترسی مرورگر را تأیید کنید.');
            const reg = await registration();
            let sub = await reg.pushManager.getSubscription();
            if (!sub) sub = await reg.pushManager.subscribe({userVisibleOnly:true, applicationServerKey:key(config.key)});
            const data = sub.toJSON();
            const result = await request('POST', data.endpoint, selected, data.keys);
            localStorage.setItem('pzPushTopics', JSON.stringify(selected));
            if (result.code) { localStorage.setItem('pzPushCode', result.code); code.textContent = `کد گیرندهٔ این دستگاه: ${result.code}`; code.hidden = false; }
            tell('اعلان‌ها فعال شدند.');
            off.hidden = false;
            save.textContent = 'ذخیره موضوع‌ها';
        } catch { tell('فعال‌سازی انجام نشد. اتصال و تنظیمات مرورگر را بررسی کنید.'); }
        finally { save.disabled = false; }
    });
    off.addEventListener('click', async () => {
        off.disabled = true;
        try {
            const sub = await (await registration()).pushManager.getSubscription();
            if (sub) {
                await request('DELETE', sub.endpoint);
                await sub.unsubscribe();
            }
            localStorage.removeItem('pzPushTopics');
            localStorage.removeItem('pzPushCode');
            code.hidden = true;
            tell('اعلان‌ها خاموش شدند.');
            off.hidden = true;
            save.textContent = 'فعال‌سازی اعلان‌ها';
        } catch { tell('خاموش کردن اعلان‌ها انجام نشد. دوباره تلاش کنید.'); }
        finally { off.disabled = false; }
    });
})();
