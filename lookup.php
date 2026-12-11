<?php require __DIR__ . '/includes/bootstrap.php'; ?>
<!doctype html>
<html lang="vi">
<head>
    <title>Tra cứu đăng ký — CONNECT 2026</title>
    <?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body class="login-page lookup-page">
    <main class="login-card">
        <a class="brand" href="index.php">CONNECT <span class="brand-year">2026</span></a>
        <h1 class="h3 fw-bold mt-4">Tra cứu đăng ký</h1>
        <p class="text-secondary small">Nhập mã đăng ký và email đã dùng để xem, sửa hoặc xóa thông tin đăng ký.</p>
        <form id="lookup-form">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <label class="form-label" for="code">Mã đăng ký</label>
            <input class="form-control mb-3" id="code" name="code" maxlength="20" placeholder="CN26-…" required>
            <label class="form-label" for="lookup-email">Email</label>
            <input class="form-control mb-4" id="lookup-email" name="email" type="email" maxlength="150" required>
            <div id="lookup-message" role="status" aria-live="polite"></div>
            <button type="submit" class="btn btn-primary w-100">Tra cứu</button>
        </form>
        <section id="lookup-result" class="lookup-result mt-4" hidden aria-live="polite">
            <h2 class="h5 fw-bold">Thông tin đăng ký</h2>
            <dl class="row small mb-3">
                <dt class="col-5">Mã đăng ký</dt><dd class="col-7" id="result-code"></dd>
                <dt class="col-5">Họ và tên</dt><dd class="col-7" id="result-name"></dd>
                <dt class="col-5">Email</dt><dd class="col-7" id="result-email"></dd>
                <dt class="col-5">Số điện thoại</dt><dd class="col-7" id="result-phone"></dd>
                <dt class="col-5">Đơn vị</dt><dd class="col-7" id="result-organization"></dd>
                <dt class="col-5">Vai trò</dt><dd class="col-7" id="result-ticket"></dd>
                <dt class="col-5">Trạng thái</dt><dd class="col-7 fw-semibold" id="result-status"></dd>
            </dl>
            <div class="d-grid gap-2 d-sm-flex">
                <button id="show-edit" type="button" class="btn btn-primary flex-fill">Sửa thông tin</button>
                <button id="delete-registration" type="button" class="btn btn-outline-danger flex-fill">Xóa đăng ký</button>
            </div>
            <form id="guest-edit-form" class="mt-4" hidden>
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <h3 class="h6 fw-bold">Sửa thông tin của bạn</h3>
                <label class="form-label" for="edit-full-name">Họ và tên *</label>
                <input class="form-control mb-3" id="edit-full-name" name="full_name" maxlength="100" required>
                <label class="form-label" for="edit-email">Email *</label>
                <input class="form-control mb-3" id="edit-email" name="email" type="email" maxlength="150" required>
                <label class="form-label" for="edit-phone">Số điện thoại *</label>
                <input class="form-control mb-3" id="edit-phone" name="phone" type="tel" maxlength="20" required>
                <label class="form-label" for="edit-organization">Trường / Đơn vị</label>
                <input class="form-control mb-3" id="edit-organization" name="organization" maxlength="150">
                <label class="form-label" for="edit-ticket">Vai trò *</label>
                <select class="form-select mb-3" id="edit-ticket" name="ticket_type" required>
                    <option value="student">Sinh viên</option>
                    <option value="regular">Khách tham dự</option>
                    <option value="speaker">Diễn giả / Nhà nghiên cứu</option>
                </select>
                <label class="form-label" for="edit-notes">Ghi chú</label>
                <textarea class="form-control mb-3" id="edit-notes" name="notes" rows="3" maxlength="1000"></textarea>
                <div id="edit-message" role="status" aria-live="polite"></div>
                <div class="d-grid gap-2 d-sm-flex">
                    <button type="submit" class="btn btn-primary flex-fill">Lưu thay đổi</button>
                    <button id="cancel-edit" type="button" class="btn btn-outline-secondary flex-fill">Đóng</button>
                </div>
            </form>
        </section>
        <a class="back-link" href="index.php">← Quay lại hội nghị</a>
    </main>
    <script src="assets/app.js"></script>
</body>
</html>
