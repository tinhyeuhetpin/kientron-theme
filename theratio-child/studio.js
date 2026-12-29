(() => {
    const button = document.querySelector('.kt-bar [aria-controls="kt-nav"]');
    if (!button) return;
    const nav = document.getElementById('kt-nav');
    const mobile = window.matchMedia('(max-width: 900px)');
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

document.querySelectorAll('.kt-letter').forEach(letter => {
    const summary = letter.querySelector('summary');
    const close = letter.querySelector('button');
    const paper = letter.querySelector('.kt-paper');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    let busy = false;
    close.hidden = false;
    async function toggle() {
        if (busy) return;
        busy = true;
        const opening = !letter.open;
        const ms = reduce.matches ? 0 : Number(letter.dataset.duration);
        const animate = (node, frames, fraction) => {
            const anim = node.animate(frames, {duration:ms*fraction,easing:'ease-in-out',fill:'both',
                direction:opening ? 'normal' : 'reverse'});
            return anim.finished.catch(() => {}).then(() => anim);
        };
        const extract = () => Promise.all([
            animate(paper, [{transform:'translateY(-8%)'},{transform:'translateY(-48%)',offset:.68},
                {transform:'translateY(-52%) scale(1.12)',opacity:0}], .46),
            ...[...letter.querySelectorAll('.kt-fold,.kt-envelope-back,.kt-read')].map(el =>
                animate(el, {opacity:[1,1,0],transform:['none','translateY(10%)']},.46))
        ]);
        const expand = height => Promise.all([
            animate(letter, [{height:height+'px',opacity:0,transform:'scale(.8)',overflow:'hidden'},
                {height:letter.offsetHeight+'px',opacity:1,transform:'none',overflow:'hidden'}],.54),
            animate(letter.querySelector('p'),{opacity:[0,0,1]},.54)
        ]);
        const reset = animations => animations.forEach(a => a.cancel());
        try {
            if (!ms) letter.open = opening;
            else if (opening) {
                const height = letter.offsetHeight;
                letter.dataset.closed = height;
                reset(await extract());
                letter.open = true;
                reset(await expand(height));
            } else {
                reset(await expand(Number(letter.dataset.closed) || summary.offsetHeight));
                letter.open = false;
                reset(await extract());
            }
        } finally {
            letter.open = opening;
            busy = false;
            summary.focus({preventScroll:true});
            if (!opening && summary.getBoundingClientRect().bottom < 0) summary.scrollIntoView({block:'nearest'});
        }
    }
    summary.addEventListener('click', e => {e.preventDefault(); toggle();});
    close.addEventListener('click', toggle);
    letter.addEventListener('keydown', e => {if (e.key === 'Escape' && letter.open) toggle();});
});

document.querySelectorAll('.kt-flip').forEach(card => {
    function turn(open) {
        card.setAttribute('aria-expanded', String(open));
        card.querySelector('.kt-front').setAttribute('aria-hidden', String(open));
        card.querySelector('.kt-reverse').setAttribute('aria-hidden', String(!open));
    }
    const hover = card.closest('[data-trigger="hover"]');
    const useHover = e => hover && e.pointerType === 'mouse' && matchMedia('(hover:hover)').matches;
    card.addEventListener('pointerenter', e => {if (useHover(e)) turn(true);});
    card.addEventListener('pointerleave', e => {if (useHover(e)) turn(false);});
    card.addEventListener('click', e => {
        if (!useHover(e) || !e.detail) turn(card.getAttribute('aria-expanded') !== 'true');
    });
    card.addEventListener('keydown', e => {if (e.key === 'Escape') turn(false);});
});

document.querySelectorAll('.kt-orbit[data-spin="1"]').forEach(orbit => {
    if (!window.IntersectionObserver) return;
    let visible = false;
    const sync = () => orbit.style.setProperty('--running', visible && !document.hidden ? 'running' : 'paused');
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        sync();
    }).observe(orbit);
    document.addEventListener('visibilitychange', sync);
});

document.querySelectorAll('.kt-finder').forEach(panel => {
    const form = panel.querySelector('form');
    const input = form.querySelector('[type=search]');
    const close = form.querySelector('[type=button]');
    const results = panel.querySelector('[aria-live]');
    let timer, request;
    const cancel = () => {
        clearTimeout(timer);
        request?.abort();
        results.replaceChildren();
    };
    close.hidden = false;
    panel.addEventListener('toggle', () => {
        if (panel.open) input.focus();
        else {
            cancel();
            panel.querySelector('summary').focus({preventScroll:true});
        }
    });
    close.onclick = () => panel.open = false;
    document.addEventListener('keydown', e => {if (e.key === 'Escape') panel.open = false;});
    document.addEventListener('click', e => {if (!panel.contains(e.target)) panel.open = false;});
    if (!form.dataset.live) return;
    input.addEventListener('input', () => {
        cancel();
        const q = input.value.trim();
        if ([...q].length < 2) return;
        timer = setTimeout(async () => {
            const url = new URL(form.dataset.live);
            url.searchParams.set('q',q);
            request = new AbortController();
            const {signal} = request;
            try {
                const response = await fetch(url,{signal,credentials:'omit'});
                const body = await response.json();
                if (!response.ok || !body.html) throw Error();
                if (!signal.aborted) results.innerHTML = body.html;
            } catch {
                if (!signal.aborted) results.textContent = 'Nhấn Enter để tìm trên trang kết quả.';
            }
        },300);
    });
});
