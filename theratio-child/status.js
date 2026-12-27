(() => {
    const check = document.getElementById('kt26-verify');
    if (!check) return;
    const result = document.getElementById('kt26-result');
    check.addEventListener('click', async () => {
        check.disabled = true;
        result.textContent = 'Đang tải trang chủ không dùng cookie đăng nhập…';
        try {
            const response = await fetch(check.dataset.url, {credentials:'omit', cache:'no-store'});
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const checks = [
                ['body.kt26.kt-home',doc.body.matches('.kt26.kt-home')],
                ['studio.css',doc.querySelector('link[rel=stylesheet][href*="/studio.css"]')],
                ['studio.js',doc.querySelector('script[src*="/studio.js"]')]
            ];
            const missing = checks.filter(([,ok]) => !ok).map(([name])=>name);
            result.textContent = missing.length
                ? 'HTML khách thiếu ' + missing.join(', ') + '. Kiểm tra bảng gán, cache, CDN, gộp tệp và bộ lọc template.'
                : 'HTML khách có kt26, kt-home và liên kết đến cả hai tệp Studio.';
        } catch (error) {
            result.textContent = 'Không đọc được trang chủ. Mở URL bằng cửa sổ khách. ' + error.message;
        } finally {
            check.disabled = false;
        }
    });
})();
