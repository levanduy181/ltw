"use strict";
document.querySelectorAll('.content-form').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (form.dataset.delete && !window.confirm('Xóa nội dung này khỏi hội nghị?')) return;
        const button = form.querySelector('button[type="submit"]');
        const output = form.querySelector('.form-message');
        button.disabled = true;
        output.textContent = '';
        try {
            const response = await fetch(form.getAttribute('action') || 'content-api.php', {
                method: 'POST',
                body: new FormData(form),
            });
            const raw = await response.text();
            let result;
            try {
                result = JSON.parse(raw);
            } catch {
                throw new Error(
                    response.status === 401 || response.redirected
                        ? 'Phiên quản trị đã hết hạn. Hãy đăng nhập lại.'
                        : 'Máy chủ không trả về dữ liệu JSON hợp lệ.',
                );
            }
            if (!response.ok) throw new Error(result.error || 'Không thể lưu nội dung.');
            // Thao tác lưu dùng AJAX; tải lại trang danh sách để đồng bộ form và nội dung.
            window.location.href = 'content.php?entity=' + encodeURIComponent(form.elements.entity.value);
        } catch (error) {
            output.className = 'form-message alert alert-danger mt-2';
            output.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
});
