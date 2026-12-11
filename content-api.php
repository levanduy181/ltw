<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/content-model.php';
if (!is_admin_session()) {
    json_response(['error' => 'Vui lòng đăng nhập quản trị.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Chỉ chấp nhận POST.'], 405);
}
verify_csrf();
$table = (string) ($_POST['entity'] ?? '');
$model = content_models()[$table] ?? null;
if (!$model) {
    json_response(['error' => 'Loại nội dung không hợp lệ.'], 422);
}
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
if ($id === false || $id < 0) {
    json_response(['error' => 'ID không hợp lệ.'], 422);
}
try {
    if ($id) {
        $exists = db()->prepare("SELECT id FROM $table WHERE id=?");
        $exists->execute([$id]);
        if (!$exists->fetch()) {
            json_response(['error' => 'Nội dung không còn tồn tại.'], 404);
        }
    }
    if (($_POST['action'] ?? '') === 'delete') {
        if (!$id) {
            json_response(['error' => 'Chọn nội dung cần xóa.'], 422);
        }
        db()->prepare("DELETE FROM $table WHERE id=?")->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'save') {
        $values = validate_content($model, $_POST);
        $keys = array_keys($values);
        if ($id) {
            $sets = implode(', ', array_map(fn($key) => "$key=?", $keys));
            db()->prepare("UPDATE $table SET $sets WHERE id=?")->execute([...array_values($values), $id]);
        } else {
            $columns = implode(',', $keys);
            $placeholders = implode(',', array_fill(0, count($keys), '?'));
            db()->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)")->execute(array_values($values));
            $id = (int) db()->lastInsertId();
        }
    } else {
        json_response(['error' => 'Thao tác không hợp lệ.'], 422);
    }
    json_response(['message' => 'Đã cập nhật nội dung hội nghị.', 'id' => $id]);
} catch (InvalidArgumentException $ex) {
    json_response(['error' => $ex->getMessage()], 422);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    json_response(['error' => 'Không thể lưu nội dung. Kiểm tra kết nối database.'], 503);
}
