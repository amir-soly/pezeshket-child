(function () {
    'use strict';

    const form = document.getElementById('pezeshket-snippets-form');
    const list = document.getElementById('pezeshket-snippets-list');
    const template = document.getElementById('pezeshket-snippet-template');
    const addButton = document.getElementById('pezeshket-snippet-add');
    if (!form || !list || !template || !addButton) return;

    const editors = new Map();
    const modes = { html: 'text/html', js: 'text/javascript', css: 'text/css' };
    const types = { html: 'HTML', js: 'JavaScript', css: 'CSS' };
    const locations = { head: 'هدر', body: 'ابتدای بدنه', footer: 'فوتر' };
    let nextIndex = list.querySelectorAll('[data-snippet-row]').length;

    function updateSummary(row) {
        const name = row.querySelector('[data-snippet-name]').value.trim() || 'قطعه کد جدید';
        const type = row.querySelector('[data-snippet-type]').value;
        const location = row.querySelector('[data-snippet-location]').value;
        const enabled = row.querySelector('[data-snippet-enabled]').checked;
        row.querySelector('[data-snippet-title]').textContent = name;
        row.querySelector('[data-snippet-description]').textContent =
            ` — ${types[type] || 'HTML'} · ${locations[location] || 'هدر'} · ${enabled ? 'فعال' : 'غیرفعال'}`;
    }

    function initEditor(row) {
        const textarea = row.querySelector('[data-snippet-code]');
        if (!textarea || editors.has(textarea) || !window.wp || !wp.codeEditor) return;
        const supplied = window.pezeshketSnippetEditorSettings || {};
        const settings = Object.assign({}, supplied, {
            codemirror: Object.assign({}, supplied.codemirror || {}, {
                mode: modes[row.querySelector('[data-snippet-type]').value] || modes.html,
                direction: 'ltr',
                lineNumbers: true,
                lineWrapping: true
            })
        });
        const result = wp.codeEditor.initialize(textarea, settings);
        if (result && result.codemirror) editors.set(textarea, result.codemirror);
    }

    function bindRow(row) {
        row.querySelectorAll('[data-snippet-name], [data-snippet-type], [data-snippet-location], [data-snippet-enabled]').forEach((input) => {
            input.addEventListener('input', () => updateSummary(row));
            input.addEventListener('change', () => updateSummary(row));
        });
        row.querySelector('[data-snippet-type]').addEventListener('change', (event) => {
            const editor = editors.get(row.querySelector('[data-snippet-code]'));
            if (editor) editor.setOption('mode', modes[event.target.value] || modes.html);
        });
        row.addEventListener('toggle', () => {
            if (!row.open) return;
            initEditor(row);
            const editor = editors.get(row.querySelector('[data-snippet-code]'));
            if (editor) window.setTimeout(() => editor.refresh(), 0);
        });
        row.querySelector('[data-snippet-remove]').addEventListener('click', () => {
            const textarea = row.querySelector('[data-snippet-code]');
            const editor = editors.get(textarea);
            if (editor) {
                editor.toTextArea();
                editors.delete(textarea);
            }
            row.remove();
        });
        row.querySelectorAll('[data-snippet-move]').forEach((button) => {
            button.addEventListener('click', () => {
                if (button.dataset.snippetMove === '-1' && row.previousElementSibling) {
                    list.insertBefore(row, row.previousElementSibling);
                } else if (button.dataset.snippetMove === '1' && row.nextElementSibling) {
                    list.insertBefore(row.nextElementSibling, row);
                }
            });
        });
        updateSummary(row);
        if (row.open) initEditor(row);
    }

    list.querySelectorAll('[data-snippet-row]').forEach(bindRow);
    addButton.addEventListener('click', () => {
        if (list.querySelectorAll('[data-snippet-row]').length >= 50) return;
        const row = template.content.firstElementChild.cloneNode(true);
        row.querySelectorAll('[name], [id], [for]').forEach((element) => {
            for (const attr of ['name', 'id', 'for']) {
                if (element.hasAttribute(attr)) {
                    element.setAttribute(attr, element.getAttribute(attr).replaceAll('__INDEX__', String(nextIndex)));
                }
            }
        });
        nextIndex += 1;
        list.appendChild(row);
        bindRow(row);
        row.open = true;
        row.querySelector('[data-snippet-name]').focus();
    });
    form.addEventListener('submit', () => {
        editors.forEach((editor) => editor.save());
    });
})();
