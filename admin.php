<?php require __DIR__ . "/includes/bootstrap.php";
require_admin();
?>
<!doctype html>
<html lang="vi">

<head>
    <title>Quản lý đăng ký — CONNECT 2026</title><?php include __DIR__ . "/includes/head.php"; ?>
</head>

<body class="admin-page">
    <header class="admin-header">
        <div
            class="container-fluid px-lg-5 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <a class="brand" href="index.php">CONNECT<span class="brand-year">2026</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-secondary">Xin chào, <?= e(
    $_SESSION["admin_name"],
) ?></span>
                <form method="post" action="logout.php">
                    <input type="hidden" name="csrf" value="<?= e(
    $_SESSION["csrf"],
) ?>">
                    <button class="btn btn-outline-secondary btn-sm">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>
    <main class="container-fluid px-lg-5 py-5" id="admin-app" data-csrf="<?= e(
    $_SESSION["csrf"],
) ?>">
        <p class="section-kicker">WORKSPACE / QUẢN TRỊ HỘI NGHỊ</p>
        <nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Chức năng quản trị">
            <a class="btn btn-primary" href="admin.php">Đăng ký tham dự</a>
            <a class="btn btn-outline-primary" href="content.php">Diễn giả & lịch trình</a>
            <a class="btn btn-outline-primary" href="export.php">Xuất danh sách CSV</a>
            <a class="btn btn-outline-secondary" href="index.php">Xem trang chủ ↗</a>
        </nav>
        <div class="section-heading">
            <div>
                <h1 class="h2 fw-bold">Quản lý đăng ký</h1>
                <p class="text-secondary mb-0">Theo dõi và quản lý khách tham dự CONNECT 2026. </p>
            </div>
        </div>
        <div class="row g-3 mb-4"><?php foreach (
    [
        "total" => "Tổng đăng ký",
        "pending" => "Chờ xác nhận",
        "confirmed" => "Đã xác nhận",
        "cancelled" => "Đã hủy",
    ]
    as $key => $label
): ?><div class="col-6 col-xl-3">
                <div class="dashboard-stat">
                    <span><?= $label ?></span>
                    <strong id="stat-<?= $key ?>">—</strong>
                </div>
            </div><?php endforeach; ?></div>
        <div id="admin-message" role="status" aria-live="polite"></div>
        <section class="table-panel">
            <div class="row g-3 p-4">
                <div class="col-md-8">
                    <label class="visually-hidden" for="search">Tìm kiếm</label>
                    <input id="search" class="form-control" type="search"
                        placeholder="Tìm theo tên, email hoặc mã đăng ký…">
                </div>
                <div class="col-md-4">
                    <label class="visually-hidden" for="status-filter">Lọc trạng thái</label>
                    <select id="status-filter" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending">Chờ xác nhận</option>
                        <option value="confirmed">Đã xác nhận</option>
                        <option value="cancelled">Đã hủy</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã đăng ký</th>
                            <th>Người tham dự</th>
                            <th>Liên hệ</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="registration-rows">
                        <tr>
                            <td colspan="6" class="text-center p-5">Đang tải dữ liệu…</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-2 p-4">
                <span class="small text-secondary" id="pagination-label"></span>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm" id="previous-page" disabled>←
                        Trước</button>
                    <button class="btn btn-outline-secondary btn-sm" id="next-page" disabled>Sau →
                    </button>
                </div>
            </div>
        </section>
        <p class="small text-secondary mt-4">CONNECT 2026</p>
    </main>
    <div class="modal fade" id="delete-modal" tabindex="-1" aria-labelledby="delete-title"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="delete-title">Xóa đăng ký?</h2>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <p id="delete-description"></p>
                    <p class="text-secondary small">Thao tác này sẽ xóa đăng ký khỏi cơ sở dữ liệu.
                    </p>
                    <div id="delete-message" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Giữ lại</button>
                    <button id="confirm-delete" class="btn btn-danger">Xóa đăng ký</button>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/vendor/bootstrap.bundle.min.js">
    </script>
    <script src="assets/app.js?v=direct-status-1"></script>
</body>

</html>
