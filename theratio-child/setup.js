const ktSetup = document.querySelector('input[value="kt26_run"]')?.form;
ktSetup?.addEventListener('submit', () => {
    ktSetup.querySelector('progress').hidden = false;
    ktSetup.querySelector('[role=status]').textContent = 'Đang kiểm tra và áp dụng. Vui lòng giữ trang này mở.';
    ktSetup.querySelector('[type=submit]').disabled = true;
});
