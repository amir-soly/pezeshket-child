(() => {
    const list = document.querySelector('[data-pz-app-items]');
    list?.addEventListener('click', event => {
        const button = event.target.closest('[data-move]');
        if (!button) return;
        const row = button.closest('[data-pz-app-row]');
        const sibling = Number(button.dataset.move) < 0 ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) return;
        if (Number(button.dataset.move) < 0) sibling.before(row);
        else sibling.after(row);
        [...list.children].forEach((element, index) => element.querySelectorAll('[data-field]').forEach(input => {
            input.name = `pezeshket_app_experience[items][${index}][${input.dataset.field}]`;
        }));
        button.focus();
    });
})();
