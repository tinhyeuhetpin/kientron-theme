(() => {
    const button = document.querySelector('.kt-bar button');
    if (!button) return;
    const nav = document.getElementById('kt-nav');
    const mobile = window.matchMedia('(max-width: 760px)');
    const toggle = open => {
        button.hidden = !mobile.matches;
        button.setAttribute('aria-expanded', String(open));
        nav.hidden = mobile.matches && !open;
    };
    toggle(false);
    mobile.addEventListener('change', () => toggle(false));
    button.addEventListener('click', () => toggle(nav.hidden));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches && !nav.hidden) {
            toggle(false);
            button.focus();
        }
    });
})();

document.querySelectorAll('.kt-slider').forEach(root => {
    const controls = root.querySelector('div');
    if (!controls) return;
    const slides = [...root.querySelectorAll('a')];
    const [play, ...dots] = controls.querySelectorAll('button');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0, paused = false, hover = false, timer, start, swiped;
    function schedule() {
        clearTimeout(timer);
        if (!paused && !hover && !document.hidden && !reduced.matches && !root.matches(':focus-within')) {
            timer = setTimeout(() => show(current + 1), 5000);
        }
    }
    function show(index) {
        const next = (index + slides.length) % slides.length;
        const direction = index < current ? -1 : 1;
        slides.forEach((slide, i) => {
            slide.getAnimations().forEach(animation => animation.cancel());
            const active = i === next;
            slide.inert = !active;
            slide.setAttribute('aria-hidden', String(!active));
            if (active) dots[i].setAttribute('aria-current', 'true');
            else dots[i].removeAttribute('aria-current');
            if (!reduced.matches && next !== current && (active || i === current)) {
                const x = active ? direction : 0;
                slide.animate([{transform:'translateX('+x*100+'%)'},
                    {transform:'translateX('+(x-direction)*100+'%)'}], {duration:480,easing:'ease-in-out'});
            }
        });
        current = next;
        schedule();
    }
    controls.hidden = false;
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    play.addEventListener('click', () => {
        paused = !paused;
        play.textContent = paused ? '▶' : 'Ⅱ';
        play.setAttribute('aria-label', paused ? 'Phát' : 'Tạm dừng');
        schedule();
    });
    root.addEventListener('pointerenter', e => {hover = e.pointerType === 'mouse'; schedule();});
    root.addEventListener('pointerleave', () => {hover = false; schedule();});
    root.addEventListener('focusin', schedule);
    root.addEventListener('focusout', () => queueMicrotask(schedule));
    document.addEventListener('visibilitychange', schedule);
    reduced.addEventListener('change', () => show(current));
    root.addEventListener('touchstart', e => {
        swiped = false;
        start = e.touches.length === 1 ? e.touches[0] : null;
        clearTimeout(timer);
    }, {passive:true});
    root.addEventListener('touchcancel', schedule);
    root.addEventListener('touchend', e => {
        if (start) {
            const dx = e.changedTouches[0].clientX - start.clientX;
            const dy = e.changedTouches[0].clientY - start.clientY;
            if (Math.abs(dx) > Math.max(40, Math.abs(dy))) {
                swiped = true;
                show(current + (dx < 0 ? 1 : -1));
            }
        }
        start = null;
        schedule();
    }, {passive:true});
    root.addEventListener('click', e => {
        if (swiped && e.detail) { e.preventDefault(); e.stopPropagation(); }
        swiped = false;
    }, true);
    show(0);
});

document.querySelector('.kt-letter')?.addEventListener('toggle', ({target}) => {
    if (target.open) target.querySelector('p').scrollIntoView({
        block:'start', behavior:matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
    });
});
