const articleToc = document.querySelector('[data-pezeshket-article-toc]');
const articleBody = document.querySelector('[data-pezeshket-article-body]');

if (articleToc && articleBody) {
    const headings = [...articleBody.querySelectorAll('h2, h3')].filter((heading) => (
        heading.textContent.trim() && !heading.closest('[hidden], [aria-hidden="true"]')
    ));
    const mainHeadings = headings.filter((heading) => heading.tagName === 'H2');
    const sections = mainHeadings.length ? mainHeadings : headings;
    const listed = new Set();

    sections.forEach((heading, index) => {
        if (!heading.id || listed.has(heading.id)) {
            const base = `pezeshket-article-section-${index + 1}`;
            let id = base;
            let suffix = 2;
            while (document.getElementById(id)) {
                id = `${base}-${suffix++}`;
            }
            heading.id = id;
        }
        listed.add(heading.id);

        const item = document.createElement('li');
        const link = document.createElement('a');
        link.href = `#${encodeURIComponent(heading.id)}`;
        link.textContent = heading.textContent.trim();
        item.append(link);
        articleToc.querySelector('ol').append(item);
    });

    if (sections.length) {
        const first = sections[0];
        if (first.parentElement === articleBody && first !== articleBody.firstElementChild) {
            first.before(articleToc);
        }
        articleToc.hidden = false;
    }
}

if (articleBody) {
    const sections = [...articleBody.querySelectorAll(':scope > h2')];
    const slots = [
        ['shop-contact', 0, 4],
        ['consultation', 1, 3],
        ['shop', 2, 1],
    ];

    slots.forEach(([slot, section, paragraph]) => {
        const banner = document.querySelector(`[data-pezeshket-article-banner="${slot}"]`);
        let current = sections[section]?.nextElementSibling;
        if (!banner || !current) {
            return;
        }

        while (current && !current.matches('h2, h3')) {
            if (current.matches('p') && current.textContent.trim() && --paragraph === 0) {
                current.after(banner);
                break;
            }
            current = current.nextElementSibling;
        }
    });
}

document.querySelectorAll('[data-pezeshket-shop-form]').forEach((form) => {
    const status = form.querySelector('[data-pezeshket-shop-status]');
    const button = form.querySelector('button');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled) {
            return;
        }

        button.disabled = true;
        status.hidden = false;
        status.textContent = 'در حال ارسال درخواست…';
        try {
            const response = await fetch(form.getAttribute('action'), {method: 'POST', body: new FormData(form)});
            const result = await response.json();
            status.textContent = typeof result.data === 'string' ? result.data : 'ثبت درخواست انجام نشد. لطفاً دوباره تلاش کنید.';
            if (response.ok && result.success) {
                form.reset();
            }
        } catch {
            status.textContent = 'ارتباط برقرار نشد. لطفاً دوباره تلاش کنید.';
        } finally {
            button.disabled = false;
        }
    });
});

const articleCopy = document.querySelector('[data-pezeshket-copy-article]');
if (articleCopy && navigator.clipboard) {
    const status = document.querySelector('[data-pezeshket-copy-status]');
    articleCopy.hidden = false;
    articleCopy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(articleCopy.dataset.pezeshketCopyArticle);
            status.textContent = 'لینک مقاله کپی شد.';
        } catch {
            status.textContent = 'کپی لینک انجام نشد.';
        }
    });
}
