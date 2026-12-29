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
