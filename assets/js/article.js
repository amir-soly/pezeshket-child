const articleToc = document.querySelector('[data-pezeshket-article-toc]');
const articleBody = document.querySelector('[data-pezeshket-article-body]');
const articleBanner = document.querySelector('[data-pezeshket-article-banner]');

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

if (articleBanner && articleBody) {
    const sections = articleBody.querySelectorAll(':scope > h2');
    if (sections.length > 2) {
        sections[2].before(articleBanner);
    }
}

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
