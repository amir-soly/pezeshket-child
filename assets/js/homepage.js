const homeReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('[data-home-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-home-track]');
    const controls = carousel.querySelector('[data-home-controls]');
    const slides = [...track.children];
    const dots = [...controls.querySelectorAll('[data-home-dot]')];
    const steps = [...controls.querySelectorAll('[data-home-step]')];
    const pause = controls.querySelector('[data-home-pause]');
    const delay = Number(carousel.dataset.homeAutoplay);
    let offsets = [];
    let last = 0;
    let active = 0;
    let timer;
    let frame;
    let visible = false;
    let paused = false;
    let hovered = false;
    let pointer;
    let suppressClick = false;

    function syncControls() {
        const position = -track.scrollLeft;
        const nearest = offsets.findIndex((offset, index) => (
            index === last || position < (offset + offsets[index + 1]) / 2
        ));

        active = Math.max(0, nearest);
        dots.forEach((dot, index) => {
            if (index === active) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });
        steps.forEach((button) => {
            button.disabled = !delay && (Number(button.dataset.homeStep) < 0 ? active === 0 : active === last);
        });
    }

    function measure() {
        if (!track.clientWidth || !slides.length) {
            controls.hidden = true;
            return;
        }

        const limit = track.scrollWidth - track.clientWidth;
        const start = slides[0].getBoundingClientRect().right;

        // Clamp the last stop so the final group fills the track.
        offsets = slides.map((slide) => Math.min(Math.round(start - slide.getBoundingClientRect().right), limit));
        last = offsets.indexOf(limit);
        if (last < 0) {
            last = offsets.length - 1;
        }

        controls.hidden = limit < 2;
        track.tabIndex = limit < 2 ? -1 : 0;
        dots.forEach((dot, index) => { dot.hidden = index > last; });
        syncControls();
    }

    function goTo(index) {
        const wrap = delay && (index < 0 || index > last);
        const next = wrap ? (index + last + 1) % (last + 1) : Math.max(0, Math.min(last, index));
        track.scrollTo({
            left: -offsets[next],
            behavior: wrap || homeReducedMotion.matches ? 'instant' : 'smooth',
        });
    }

    function schedule() {
        clearTimeout(timer);
        if (!delay || controls.hidden || paused || hovered || !visible || document.hidden
            || (carousel.contains(document.activeElement) && document.activeElement !== pause) || homeReducedMotion.matches) {
            return;
        }

        timer = setTimeout(() => {
            goTo(active + 1);
            schedule();
        }, delay);
    }

    function setPaused(value) {
        paused = value;
        if (pause) {
            pause.setAttribute('aria-label', paused ? 'شروع پخش خودکار' : 'توقف پخش خودکار');
            pause.firstElementChild.textContent = paused ? '▶' : 'Ⅱ';
        }
        schedule();
    }

    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        setPaused(true);
        goTo(index);
    }));
    steps.forEach((button) => button.addEventListener('click', () => {
        setPaused(true);
        goTo(active + Number(button.dataset.homeStep));
    }));
    track.addEventListener('keydown', (event) => {
        if (event.target !== track || !['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        setPaused(true);
        const index = { ArrowRight: active - 1, ArrowLeft: active + 1, Home: 0, End: last }[event.key];
        goTo(index);
    });
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(syncControls);
    }, { passive: true });

    track.addEventListener('pointerdown', (event) => {
        suppressClick = false;
        if (event.pointerType === 'mouse' && event.button === 0 && !controls.hidden) {
            pointer = { id: event.pointerId, x: event.clientX, start: track.scrollLeft };
        }
    });
    track.addEventListener('pointermove', (event) => {
        if (!pointer || event.pointerId !== pointer.id) {
            return;
        }

        const distance = event.clientX - pointer.x;
        if (!suppressClick && Math.abs(distance) < 6) {
            return;
        }
        if (!suppressClick) {
            suppressClick = true;
            track.setPointerCapture(pointer.id);
            track.classList.add('is-dragging');
        }
        track.scrollLeft = pointer.start - distance;
    });
    function endDrag(event) {
        if (pointer?.id !== event.pointerId) {
            return;
        }
        pointer = undefined;
        if (suppressClick) {
            syncControls();
            track.classList.remove('is-dragging');
            goTo(active);
        }
    }
    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);
    track.addEventListener('pointerleave', (event) => {
        if (!suppressClick) {
            endDrag(event);
        }
    });
    track.addEventListener('dragstart', (event) => {
        if (pointer) {
            event.preventDefault();
        }
    });
    track.addEventListener('click', (event) => {
        if (suppressClick && event.detail) {
            event.preventDefault();
        }
        suppressClick = false;
    }, { capture: true });

    if (pause) {
        pause.addEventListener('click', () => setPaused(!paused));
        carousel.addEventListener('focusin', schedule);
        carousel.addEventListener('focusout', () => requestAnimationFrame(schedule));
        track.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse') {
                hovered = true;
                schedule();
            }
        });
        track.addEventListener('pointerleave', () => {
            hovered = false;
            schedule();
        });
        track.addEventListener('pointerdown', () => setPaused(true), { passive: true });
        document.addEventListener('visibilitychange', schedule);
        homeReducedMotion.addEventListener('change', () => {
            pause.hidden = homeReducedMotion.matches;
            schedule();
        });
        pause.hidden = homeReducedMotion.matches;
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            schedule();
        }, { threshold: 0.25 }).observe(track);
    }

    new ResizeObserver(() => {
        measure();
        schedule();
    }).observe(track);
    measure();
});

document.querySelectorAll('[data-home-search]').forEach((search) => {
    const input = search.querySelector('input');
    const items = [...search.querySelectorAll('li')];
    const empty = search.querySelector('[data-home-search-empty]');
    const normalize = (value) => value.replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[\s\u200c]/g, '');

    input.addEventListener('input', () => {
        const query = normalize(input.value);
        items.forEach((item) => { item.hidden = !normalize(item.textContent).includes(query); });
        empty.hidden = items.some((item) => !item.hidden);
    });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            input.closest('dialog')?.close();
        }
    });
});
