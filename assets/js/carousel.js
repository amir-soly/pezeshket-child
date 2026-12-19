const carouselReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const carouselMobile = window.matchMedia('(max-width: 767px)');

document.querySelectorAll('[data-pezeshket-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-pezeshket-track]');
    const controls = carousel.querySelector('[data-pezeshket-controls]');
    const slides = [...track.children];
    const dots = [...carousel.querySelectorAll('[data-pezeshket-dot]')];
    const steps = [...carousel.querySelectorAll('[data-pezeshket-step]')];
    const playbackStatus = carousel.querySelector('[data-pezeshket-playback-status]');
    const delay = Number(carousel.dataset.pezeshketAutoplay);
    const mobileDelay = Number(carousel.dataset.pezeshketMobileAutoplay ?? delay);
    const playbackDelay = () => carouselMobile.matches ? mobileDelay : delay;
    const loop = carousel.hasAttribute('data-pezeshket-loop') && slides.length > 1;
    let loopOffset = 0;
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

    if (loop) {
        // A copy of the first banner lets the last transition keep moving in the same direction.
        const first = slides[0].cloneNode(true);
        first.setAttribute('aria-hidden', 'true');
        first.tabIndex = -1;
        first.querySelector('img').loading = 'lazy';
        track.append(first);
        carouselMobile.addEventListener('change', () => {
            if (first instanceof HTMLAnchorElement) {
                first.href = slides[0].href;
            }
        });
    }

    function syncControls() {
        const position = -track.scrollLeft;
        if (loopOffset && !pointer && position >= loopOffset - 1) {
            track.scrollTo({ left: 0, behavior: 'instant' });
            active = 0;
            return;
        }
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
            button.disabled = Number(button.dataset.pezeshketStep) < 0 ? active === 0 : active === last;
        });
    }

    function measure() {
        const limit = track.scrollWidth - track.clientWidth;
        const start = slides[0].getBoundingClientRect().right;
        loopOffset = loop ? limit : 0;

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
            behavior: carouselReducedMotion.matches ? 'instant' : 'smooth',
        });
    }

    function schedule() {
        clearTimeout(timer);
        if (!playbackDelay() || !last || paused || hovered || !visible || document.hidden
            || carousel.contains(document.activeElement) || carouselReducedMotion.matches) {
            return;
        }

        timer = setTimeout(() => {
            // Turn around at the end so autoplay never jumps across the whole row.
            if (loop && active === last) {
                track.scrollTo({ left: -loopOffset, behavior: 'smooth' });
            } else {
                if (!loop && (active === last || active === 0)) {
                    direction = active === last ? -1 : 1;
                }
                goTo(active + direction);
            }
            schedule();
        }, playbackDelay());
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
        goTo(active + Number(button.dataset.pezeshketStep));
    }));
    track.addEventListener('keydown', (event) => {
        if (event.target !== track || !last) {
            return;
        }
        if (event.key === ' ' && playbackDelay() && !carouselReducedMotion.matches) {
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

    if (delay || mobileDelay) {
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
        carouselReducedMotion.addEventListener('change', schedule);
        carouselMobile.addEventListener('change', schedule);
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
