document.querySelectorAll('[data-slider-section]').forEach(section => {
    const rows = section.querySelector('[data-slider-rows]');
    section.addEventListener('input', event => {
        const row = event.target.closest('[data-slider-row]');
        if (!row) return;
        const text = row.querySelector('[data-slider-color-text]');
        const picker = row.querySelector('[data-slider-color-picker]');
        if (!text || !picker) return;
        if (event.target === picker) text.value = picker.value;
        if (event.target === text && /^#[0-9a-f]{6}$/i.test(text.value)) picker.value = text.value;
    });
    section.addEventListener('change', event => {
        if (!event.target.matches('[data-slider-background-mode]')) return;
        const sampled = event.target.closest('[data-slider-row]').querySelector('[data-slider-sampled-colors]');
        if (sampled) sampled.hidden = event.target.value !== 'auto';
    });
    function renumber() {
        [...rows.children].forEach((row, index) => {
            row.querySelector('[data-slider-number]').textContent = 'اسلاید ' + (index + 1).toLocaleString('fa');
            row.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(/\[slides\]\[\d+\]/, '[slides][' + index + ']');
            });
        });
    }

    section.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const row = button.closest('[data-slider-row]');
        if (button.hasAttribute('data-slider-add')) {
            rows.append(section.querySelector('template').content.cloneNode(true));
            rows.lastElementChild.querySelector('[data-slider-pick]').focus();
        } else if (button.hasAttribute('data-slider-remove')) {
            row.remove();
            section.querySelector('[data-slider-add]').focus();
        } else if (button.dataset.sliderMove === '-1' && row.previousElementSibling) {
            row.previousElementSibling.before(row);
            button.focus();
        } else if (button.dataset.sliderMove === '1' && row.nextElementSibling) {
            row.nextElementSibling.after(row);
            button.focus();
        } else if (button.matches('[data-slider-pick], [data-slider-clear]')) {
            const field = button.closest('[data-slider-image]');
            const input = field.querySelector('input');
            const preview = field.querySelector('img');
            if (button.hasAttribute('data-slider-clear')) {
                input.value = '0';
                preview.hidden = true;
                preview.removeAttribute('src');
                const sampled = row.querySelector('[data-slider-sampled-colors]');
                if (sampled) sampled.hidden = true;
                return;
            }
            const picker = wp.media({title: 'انتخاب تصویر بنر', library: {type: 'image'}, multiple: false});
            picker.on('select', () => {
                const image = picker.state().get('selection').first().toJSON();
                input.value = image.id;
                preview.src = image.sizes?.medium?.url || image.url;
                preview.hidden = false;
                const sampled = row.querySelector('[data-slider-sampled-colors]');
                if (sampled) sampled.hidden = true;
            });
            picker.open();
        }
        renumber();
    });

    renumber();
});
