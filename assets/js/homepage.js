const homeReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('[data-home-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-home-track]');
    const controls = carousel.querySelector('[data-home-controls]');
    const slides = [...track.children];
    const dots = [...carousel.querySelectorAll('[data-home-dot]')];
    const steps = [...carousel.querySelectorAll('[data-home-step]')];
    const playbackStatus = carousel.querySelector('[data-home-playback-status]');
    const delay = Number(carousel.dataset.homeAutoplay);
    let offsets = [];
    let last = 0;
    let active = 0;
    let timer;
    let frame;
    let visible = false;
    let direction = 1;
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
            button.disabled = Number(button.dataset.homeStep) < 0 ? active === 0 : active === last;
        });
    }

    function measure() {
        const limit = track.scrollWidth - track.clientWidth;
        const start = slides[0].getBoundingClientRect().right;

        // Clamp the last stop so the final group fills the track.
        offsets = slides.map((slide) => Math.min(Math.round(start - slide.getBoundingClientRect().right), limit));
        last = offsets.indexOf(limit);
        if (last < 0) {
            last = offsets.length - 1;
        }

        if (controls) {
            controls.hidden = limit < 2;
        }
        track.tabIndex = limit < 2 ? -1 : 0;
        dots.forEach((dot, index) => { dot.hidden = index > last; });
        syncControls();
    }

    function goTo(index) {
        const next = Math.max(0, Math.min(last, index));
        track.scrollTo({
            left: -offsets[next],
            behavior: homeReducedMotion.matches ? 'instant' : 'smooth',
        });
    }

    function schedule() {
        clearTimeout(timer);
        if (!delay || !last || paused || hovered || !visible || document.hidden
            || carousel.contains(document.activeElement) || homeReducedMotion.matches) {
            return;
        }

        timer = setTimeout(() => {
            // Turn around at the end so autoplay never jumps across the whole row.
            if (active === last || active === 0) {
                direction = active === last ? -1 : 1;
            }
            goTo(active + direction);
            schedule();
        }, delay);
    }

    function setPaused(value) {
        paused = value;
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
        if (event.target !== track || !last) {
            return;
        }
        if (event.key === ' ' && delay && !homeReducedMotion.matches) {
            event.preventDefault();
            setPaused(!paused);
            playbackStatus.textContent = paused ? 'پخش خودکار متوقف شد.' : 'پخش خودکار فعال شد.';
            return;
        }

        const index = { ArrowRight: active - 1, ArrowLeft: active + 1, Home: 0, End: last }[event.key];
        if (index !== undefined) {
            event.preventDefault();
            setPaused(true);
            goTo(index);
        }
    });
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(syncControls);
    }, { passive: true });

    track.addEventListener('pointerdown', (event) => {
        suppressClick = false;
        if (event.pointerType === 'mouse' && event.button === 0 && last) {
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

    if (delay) {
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
        homeReducedMotion.addEventListener('change', schedule);
        new IntersectionObserver(([entry]) => {
            visible = entry.intersectionRatio >= 0.25;
            schedule();
        }, { threshold: 0.25 }).observe(track);
    }

    new ResizeObserver(() => {
        measure();
        schedule();
    }).observe(track);
    measure();
});

const mobileBanner = window.matchMedia('(max-width: 767px)');
document.querySelectorAll('[data-home-mobile-href]').forEach((link) => {
    const desktopHref = link.href;
    const updateHref = () => { link.href = mobileBanner.matches ? link.dataset.homeMobileHref : desktopHref; };
    mobileBanner.addEventListener('change', updateHref);
    updateHref();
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
