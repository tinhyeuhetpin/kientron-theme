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
    const cfg = JSON.parse(root.dataset.settings);
    const interval = cfg.interval * 1000;
    let current = 0, paused = !cfg.autoplay, hover = false, timer, start, swiped;
    function schedule() {
        clearTimeout(timer);
        const run = !paused && !(cfg.pause_hover && hover) && !document.hidden && !reduced.matches && !root.matches(':focus-within');
        const motion = slides[current].querySelector('img').getAnimations()[0];
        if (motion && motion.playState !== 'finished') run ? motion.play() : motion.pause();
        if (run) timer = setTimeout(() => show(current + 1), interval);
    }
    function zoom(slide) {
        const img = slide.querySelector('img');
        img.getAnimations().forEach(a => a.cancel());
        if (reduced.matches || ['slide','fade'].includes(cfg.effect)) return;
        const end = 'scale(' + cfg.zoom / 100 + ')';
        const frames = cfg.effect === 'ken-burns'
            ? ['translateX(-2%) scale(1.05)', 'translateX(2%) ' + end]
            : ['scale(1)', end];
        if (cfg.effect === 'zoom-out') frames.reverse();
        img.animate({transform:frames}, {duration:interval + cfg.duration, fill:'forwards'});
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
                const timing = {duration:cfg.duration,easing:'ease-in-out'};
                if (cfg.effect === 'slide') {
                    slide.animate({transform:['translateX('+x*100+'%)','translateX('+(x-direction)*100+'%)']}, timing);
                } else if (!active) {
                    slide.animate({transform:['none','none'],opacity:[1,0],zIndex:[1,1]},timing);
                }
            }
        });
        if (next !== current || reduced.matches) zoom(slides[next]);
        current = next;
        schedule();
    }
    controls.hidden = false;
    zoom(slides[0]);
    if (!cfg.indicators) {
        dots.forEach(dot => dot.hidden = true);
        for (const step of [-1,1]) {
            const arrow = document.createElement('button');
            arrow.type = 'button';
            arrow.textContent = step < 0 ? '←' : '→';
            arrow.setAttribute('aria-label', step < 0 ? 'Ảnh trước' : 'Ảnh sau');
            arrow.onclick = () => show(current + step);
            controls.append(arrow);
        }
    }
    function label() {
        play.textContent = paused ? '▶' : 'Ⅱ';
        play.setAttribute('aria-label', paused ? 'Phát' : 'Tạm dừng');
    }
    label();
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    play.addEventListener('click', () => {
        paused = !paused;
        label();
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
        if (!cfg.swipe) return;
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
