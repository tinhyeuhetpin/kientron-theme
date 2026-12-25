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
