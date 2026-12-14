'use strict';

const carousel = document.querySelector('.review-carousel');
if (carousel) {
    const track = carousel.querySelector('.review-track');
    const cards = [...track.children];
    const controls = carousel.querySelector('.review-controls');
    const dots = controls.querySelector('.review-dots');
    const pause = controls.querySelector('.review-pause');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const hover = matchMedia('(hover: hover)');
    const reduceMotion = () => reduced.matches && document.documentElement.dataset.motion !== 'full';
    let visible = false;
    let paused = reduceMotion();
    let timer;
    let step = 1;
    let positions = 1;

    function position() {
        return Math.max(0, Math.min(positions - 1, Math.round(track.scrollLeft / step)));
    }

    function show(index) {
        const target = (index + positions) % positions;
        track.scrollTo({ left: target * step, behavior: reduceMotion() ? 'instant' : 'smooth' });
    }

    function schedule() {
        clearTimeout(timer);
        if (!paused && visible && !document.hidden && positions > 1 &&
            !(hover.matches && track.matches(':hover')) && !track.matches(':focus-within, :active')) {
            timer = setTimeout(() => {
                show(position() + 1);
                schedule();
            }, 5500);
        }
    }

    function setPaused(value) {
        paused = value;
        pause.textContent = paused ? 'Resume' : 'Pause';
        pause.setAttribute('aria-label', pause.textContent + ' automatic sliding');
        schedule();
    }

    function updateDots() {
        const current = position();
        if (positions > 7) {
            dots.textContent = (current + 1) + ' / ' + positions;
        } else {
            [...dots.children].forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
        }
    }

    function layout() {
        const previous = position();
        if (cards.length > 1) {
            step = cards[1].getBoundingClientRect().left - cards[0].getBoundingClientRect().left;
            if (step <= 0) return;
        }
        positions = 1 + Math.round((track.scrollWidth - track.clientWidth) / step);
        controls.hidden = positions < 2;
        dots.replaceChildren();
        if (positions <= 7) {
            for (let i = 0; i < positions; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.setAttribute('aria-label', 'Show review ' + (i + 1));
                dot.addEventListener('click', () => show(i));
                dots.append(dot);
            }
        }
        track.scrollLeft = Math.min(previous, positions - 1) * step;
        updateDots();
        schedule();
    }

    controls.querySelector('.review-prev').addEventListener('click', () => show(position() - 1));
    controls.querySelector('.review-next').addEventListener('click', () => show(position() + 1));
    pause.addEventListener('click', () => setPaused(!paused));
    controls.addEventListener('click', schedule);
    track.addEventListener('scroll', () => {
        updateDots();
        schedule();
    }, { passive: true });
    for (const event of ['pointerenter', 'pointerleave', 'focusin', 'focusout', 'pointerdown', 'pointerup']) {
        track.addEventListener(event, schedule);
    }
    reduced.addEventListener('change', () => setPaused(reduceMotion()));
    document.addEventListener('visibilitychange', schedule);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        schedule();
    }).observe(track);
    new ResizeObserver(layout).observe(track);
    setPaused(paused);
}
