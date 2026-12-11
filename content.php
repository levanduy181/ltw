<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/content-model.php';
require_admin();
$entity = (string) ($_GET['entity'] ?? 'speakers');
$models = content_models();
if (!isset($models[$entity])) {
    http_response_code(404);
    exit('Không tìm thấy nội dung.');
}
$model = $models[$entity];
$rows = [];
$error = '';
try {
    $rows = db()->query("SELECT * FROM $entity ORDER BY {$model['order']}")->fetchAll();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = 'Chưa tải được dữ liệu. Hãy kiểm tra MySQL hoặc chạy nâng cấp database.';
}
$editing = null;
foreach ($rows as $row) {
    if ($row['id'] === (int) ($_GET['edit'] ?? 0)) {
        $editing = $row;
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <title>Quản trị nội dung — CONNECT 2026</title>
    <?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body class="admin-page">
    <header class="admin-header">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="brand" href="index.php">CONNECT <span class="brand-year">2026</span></a>
            <a href="admin.php" class="btn btn-outline-primary">← Quản lý đăng ký</a>
        </div>
    </header>
    <main class="container py-5">
        <p class="section-kicker">QUẢN TRỊ / NỘI DUNG HỘI NGHỊ</p>
        <h1 class="h2 fw-bold">Quản lý <?= e($model['label']) ?></h1>
        <p class="text-secondary">Nội dung được lưu vào MySQL và hiển thị trực tiếp trên trang chủ.</p>
        <nav class="d-flex gap-2 mb-4" aria-label="Quản trị nội dung">
            <?php foreach ($models as $key => $item): ?>
                <a class="btn <?= $entity === $key ? 'btn-primary' : 'btn-outline-primary' ?>"
                   href="content.php?entity=<?= e($key) ?>"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <div class="row g-4">
            <div class="col-lg-5">
                <section class="registration-card">
                    <h2 class="h5 mb-4"><?= $editing ? 'Chỉnh sửa nội dung' : 'Thêm nội dung' ?></h2>
                    <form class="content-form" action="content-api.php" method="post">
                        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                        <input type="hidden" name="entity" value="<?= e($entity) ?>">
                        <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>">
                        <input type="hidden" name="action" value="save">
                        <?php foreach ($model['fields'] as $key => [$label, $type, $limit]): ?>
                            <div class="mb-3">
                                <label class="form-label" for="<?= e($key) ?>"><?= e($label) ?> *</label>
                                <?php if ($type === 'select'): ?>
                                    <select class="form-select" name="<?= e($key) ?>" id="<?= e($key) ?>" required>
                                        <?php foreach ($limit as $value => $caption): ?>
                                            <option value="<?= e((string) $value) ?>"
                                                <?= (string) ($editing[$key] ?? '') === (string) $value ? 'selected' : '' ?>>
                                                <?= e($caption) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php elseif ($type === 'textarea'): ?>
                                    <textarea class="form-control" name="<?= e($key) ?>" id="<?= e($key) ?>"
                                        maxlength="<?= (int) $limit ?>" rows="4" required><?= e((string) ($editing[$key] ?? '')) ?></textarea>
                                <?php else: ?>
                                    <?php $value = (string) ($editing[$key] ?? ($type === 'number' ? '0' : '')); ?>
                                    <input class="form-control" name="<?= e($key) ?>" id="<?= e($key) ?>"
                                        type="<?= e($type) ?>" required
                                        value="<?= e($type === 'time' ? substr($value, 0, 5) : $value) ?>"
                                        <?= $type === 'text' ? 'maxlength="' . $limit . '"' : '' ?>
                                        <?= $type === 'number' ? 'min="0" max="999"' : '' ?>>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <div class="form-message" role="status" aria-live="polite"></div>
                        <button class="btn btn-primary" type="submit">Lưu nội dung</button>
                        <?php if ($editing): ?>
                            <a class="btn btn-light" href="content.php?entity=<?= e($entity) ?>">Hủy sửa</a>
                        <?php endif; ?>
                    </form>
                </section>
            </div>
            <div class="col-lg-7">
                <section class="table-panel p-4">
                    <h2 class="h5 mb-4">Danh sách (<?= count($rows) ?>)</h2>
                    <?php if (!$rows && !$error): ?>
                        <p class="text-secondary">Chưa có nội dung. Thêm bản ghi đầu tiên bằng form bên cạnh.</p>
                    <?php endif; ?>
                    <?php foreach ($rows as $row): ?>
                        <article class="border-bottom pb-3 mb-3">
                            <h3 class="h6"><?= e($row['full_name'] ?? $row['title']) ?></h3>
                            <p class="small text-secondary mb-2">
                                <?php if ($entity === 'speakers'): ?>
                                    <?= e($row['position']) ?> · <?= e($row['affiliation']) ?> · <?= e($row['topic']) ?>
                                <?php else: ?>
                                    Ngày <?= (int) $row['day_number'] ?> ·
                                    <?= e(substr($row['start_time'], 0, 5)) ?>–<?= e(substr($row['end_time'], 0, 5)) ?> ·
                                    <?= e($row['room']) ?>
                                <?php endif; ?>
                            </p>
                            <div class="d-flex gap-2 align-items-start flex-wrap">
                                <a class="btn btn-sm btn-outline-primary"
                                   href="content.php?entity=<?= e($entity) ?>&edit=<?= (int) $row['id'] ?>">Sửa</a>
                                <form class="content-form" action="content-api.php" method="post" data-delete="true">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="entity" value="<?= e($entity) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                                    <div class="form-message" role="alert"></div>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            </div>
        </div>
    </main>
    <script src="assets/content.js?v=20261104-form-action-2"></script>
</body>
</html>
