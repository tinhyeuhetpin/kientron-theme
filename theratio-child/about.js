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
            animate(paper, [{transform:opening ? getComputedStyle(paper).transform : 'none'},{transform:'translateY(-32%)',offset:.64},
                {transform:'translateY(10%) scale(1.2,1.55)'}], .46),
            ...[...letter.querySelectorAll('.kt-fold,.kt-envelope-back,.kt-read')].map(el =>
                animate(el, {opacity:[1,1,0],transform:['none','translateY(10%)']},.46))
        ]);
        const expand = height => Promise.all([
            animate(letter, [{height:height+'px',transform:'translateY(-6%) scale(.75,.84)',overflow:'hidden'},
                {height:letter.offsetHeight+'px',transform:'none',overflow:'hidden'}],.54),
            animate(summary,{opacity:[0,1,1]},.54),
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
