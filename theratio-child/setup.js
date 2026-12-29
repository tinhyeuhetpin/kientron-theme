const ktSetup = document.querySelector('input[value="kt26_run"]')?.form;
ktSetup?.addEventListener('submit', () => {
    ktSetup.querySelector('progress').hidden = false;
    ktSetup.querySelector('[role=status]').textContent = 'Đang kiểm tra và áp dụng. Vui lòng giữ trang này mở.';
    ktSetup.querySelector('[type=submit]').disabled = true;
});

const images = document.querySelector('[name=images_zip]');
images?.addEventListener('change', async () => {
    const preview = images.form.querySelector('[aria-live]');
    preview.textContent = '';
    if (!images.files.length) return;
    const data = new FormData(images.form);
    data.set('action', 'kt26_preview');
    images.disabled = true;
    preview.textContent = 'Đang đối chiếu ảnh…';
    try {
        const result = await (await fetch(ajaxurl, {method:'POST', body:data})).json();
        if (result.success) preview.innerHTML = result.data;
        else preview.textContent = result.data || 'Không đọc được gói.';
    } catch {
        preview.textContent = 'Không tải được bản xem trước. Kiểm tra giới hạn tải lên.';
    } finally {
        images.disabled = false;
    }
});
