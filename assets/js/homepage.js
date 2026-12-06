document.querySelectorAll('[data-home-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-home-track]');
    const controls = carousel.querySelector('[data-home-dots]');
    const slides = [...track.children];
    const buttons = [...controls.querySelectorAll('button')];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function updateControls() {
        const distance = Math.abs(track.scrollLeft);
        const first = slides[0].offsetLeft;
        const maxScroll = track.scrollWidth - track.clientWidth;
        const targets = slides.map((slide) => Math.min(Math.abs(slide.offsetLeft - first), maxScroll));
        const active = targets.reduce((nearest, target, index) => (
            Math.abs(target - distance) < Math.abs(targets[nearest] - distance) ? index : nearest
        ), 0);

        controls.hidden = maxScroll < 2;
        buttons.forEach((button, index) => {
            button.hidden = index > 0 && targets[index] === targets[index - 1];
            if (index === active) {
                button.setAttribute('aria-current', 'true');
            } else {
                button.removeAttribute('aria-current');
            }
        });
    }

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => {
            track.scrollTo({
                left: slides[index].offsetLeft - slides[0].offsetLeft,
                behavior: reducedMotion.matches ? 'instant' : 'smooth',
            });
        });
    });

    track.addEventListener('scroll', updateControls, { passive: true });
    new ResizeObserver(updateControls).observe(track);
});
