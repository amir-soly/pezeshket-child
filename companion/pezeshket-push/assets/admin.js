(() => {
    'use strict';
    const kind = document.getElementById('pz-kind');
    const audience = document.getElementById('pz-audience');
    const code = document.getElementById('pz-recipient');
    const user = document.getElementById('pz-user');
    if (!kind || !audience) return;
    const sync = () => {
        if (kind.value === 'consultation' && audience.value === 'all') audience.value = 'device';
        audience.querySelector('option[value="all"]').disabled = kind.value === 'consultation';
        code.required = audience.value === 'device';
        user.required = audience.value === 'user';
        code.closest('tr').hidden = audience.value !== 'device';
        user.closest('tr').hidden = audience.value !== 'user';
    };
    kind.addEventListener('change', sync);
    audience.addEventListener('change', sync);
    sync();
    document.querySelectorAll('[data-pz-media]').forEach(button => {
        button.addEventListener('click', () => {
            if (!window.wp?.media) return;
            const target = button.dataset.pzMedia;
            const picker = wp.media({title:'انتخاب تصویر اعلان', button:{text:'استفاده از این تصویر'}, library:{type:'image'}, multiple:false});
            picker.on('select', () => {
                const file = picker.state().get('selection').first()?.toJSON();
                if (!file) return;
                document.getElementById(target).value = file.id;
                document.querySelector(`[data-pz-media-label="${target}"]`).textContent = file.filename || 'تصویر انتخاب شد';
            });
            picker.open();
        });
    });
})();
