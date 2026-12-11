<?php
require __DIR__ . "/includes/bootstrap.php";
$action = (string) ($_GET["action"] ?? "");
$admin = is_admin_session();
if (!in_array($action, ['register', 'lookup', 'guest_update', 'guest_delete'], true) && !$admin) {
    json_response(["error" => "Vui lòng đăng nhập quản trị."], 401);
}
try {
    if ($action === "list") {
        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            json_response(["error" => "Phương thức không hợp lệ."], 405);
        }
        $q = trim((string) ($_GET["q"] ?? ""));
        $status = (string) ($_GET["status"] ?? "");
        $where = " WHERE 1=1";
        $params = [];
        if ($q !== "") {
            $where .= " AND (full_name LIKE ? OR email LIKE ? OR code LIKE ?)";
            $params = ["%$q%", "%$q%", "%$q%"];
        }
        if ($status !== "") {
            $where .= " AND status = ?";
            $params[] = $status;
        }
        $count = db()->prepare("SELECT COUNT(*) FROM registrations" . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $page = max(1, min(max(1, (int) ceil($total / 10)), (int) ($_GET["page"] ?? 1)));
        $offset = ($page - 1) * 10;
        $stmt = db()->prepare(
            "SELECT * FROM registrations" .
                $where .
                " ORDER BY id DESC LIMIT 10 OFFSET $offset",
        );
        $stmt->execute($params);
        $stats = db()
            ->query(
                "SELECT COUNT(*) total, COALESCE(SUM(status='pending'),0) pending, COALESCE(SUM(status='confirmed'),0) confirmed, COALESCE(SUM(status='cancelled'),0) cancelled FROM registrations",
            )
            ->fetch();
        json_response([
            "rows" => $stmt->fetchAll(),
            "total" => $total,
            "page" => $page,
            "pages" => max(1, (int) ceil($total / 10)),
            "stats" => $stats,
        ]);
    }
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        json_response(["error" => "Phương thức không hợp lệ."], 405);
    }
    verify_csrf();
    if ($action === 'lookup') {
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!preg_match('/^CN26-[A-Z0-9]{10,12}$/', $code) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Vui lòng nhập mã đăng ký và email hợp lệ.');
        }
        $stmt = db()->prepare('SELECT code,full_name,email,phone,organization,notes,status,ticket_type FROM registrations WHERE code=? AND email=?');
        $stmt->execute([$code, $email]);
        $row = $stmt->fetch();
        if (!$row) {
            json_response(['error' => 'Không tìm thấy đăng ký khớp mã và email.'], 404);
        }
        json_response(['registration' => $row]);
    }
    if (in_array($action, ['guest_update', 'guest_delete'], true)) {
        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $lookupEmail = trim((string) ($_POST['lookup_email'] ?? ''));
        if (!preg_match('/^CN26-[A-Z0-9]{10,12}$/', $code) || !filter_var($lookupEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Mã đăng ký hoặc email xác minh không hợp lệ.');
        }
        $stmt = db()->prepare('SELECT id FROM registrations WHERE code=? AND email=?');
        $stmt->execute([$code, $lookupEmail]);
        $id = $stmt->fetchColumn();
        if (!$id) {
            json_response(['error' => 'Không tìm thấy đăng ký khớp mã và email. Vui lòng tra cứu lại.'], 404);
        }
        if ($action === 'guest_delete') {
            db()->prepare('DELETE FROM registrations WHERE id=?')->execute([$id]);
            json_response(['message' => 'Đã xóa đăng ký. Mã này không còn dùng để tra cứu.']);
        }
        $data = registration_data($_POST);
        $update = db()->prepare('UPDATE registrations SET full_name=:full_name,email=:email,phone=:phone,organization=:organization,notes=:notes,ticket_type=:ticket_type WHERE id=:id');
        $update->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'organization' => $data['organization'],
            'notes' => $data['notes'],
            'ticket_type' => $data['ticket_type'],
            'id' => $id,
        ]);
        json_response(['message' => 'Đã cập nhật thông tin. Hãy dùng email mới để tra cứu nếu bạn vừa đổi email.']);
    }
    if ($action === "delete") {
        $stmt = db()->prepare("DELETE FROM registrations WHERE id = ?");
        $stmt->execute([(int) ($_POST["id"] ?? 0)]);
        if (!$stmt->rowCount()) {
            json_response(["error" => "Đăng ký không còn tồn tại."], 404);
        }
        json_response(["message" => "Đã xóa đăng ký."]);
    }
    if ($action === 'status') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        if (!$id || $id < 1 || !in_array($status, ['confirmed', 'cancelled'], true)) {
            json_response(['error' => 'Đăng ký hoặc trạng thái không hợp lệ.'], 422);
        }
        $exists = db()->prepare('SELECT id FROM registrations WHERE id=?');
        $exists->execute([$id]);
        if (!$exists->fetch()) {
            json_response(['error' => 'Đăng ký không còn tồn tại.'], 404);
        }
        db()->prepare('UPDATE registrations SET status=? WHERE id=?')->execute([$status, $id]);
        json_response([
            'message' => $status === 'confirmed' ? 'Đã xác nhận đăng ký.' : 'Đã hủy đăng ký. Thông tin vẫn được lưu để tra cứu.',
        ]);
    }
    if (!in_array($action, ["register", "create", "update"], true)) {
        json_response(["error" => "Chức năng không tồn tại."], 404);
    }
    if ($action === "register" && ($_POST["consent"] ?? "") !== "1") {
        throw new InvalidArgumentException("Bạn cần đồng ý cung cấp thông tin đăng ký.");
    }
    $data = registration_data($_POST, $action !== "register");
    if ($action === "update") {
        $id = (int) ($_POST["id"] ?? 0);
        $exists = db()->prepare("SELECT id FROM registrations WHERE id=?");
        $exists->execute([$id]);
        if (!$exists->fetch()) {
            json_response(["error" => "Đăng ký không còn tồn tại."], 404);
        }
        $stmt = db()->prepare(
            "UPDATE registrations SET full_name=:full_name,email=:email,phone=:phone,organization=:organization,notes=:notes,ticket_type=:ticket_type,status=:status WHERE id=:id",
        );
        $stmt->execute($data + ["id" => $id]);
        json_response(["message" => "Đã cập nhật đăng ký."]);
    }
    $code = "CN26-" . strtoupper(bin2hex(random_bytes(5)));
    $stmt = db()->prepare(
        "INSERT INTO registrations (code,full_name,email,phone,organization,notes,ticket_type,status) VALUES (:code,:full_name,:email,:phone,:organization,:notes,:ticket_type,:status)",
    );
    $stmt->execute($data + ["code" => $code]);
    $message =
        $action === "register"
            ? "Đăng ký thành công! Hãy lưu mã của bạn: " .
                $code .
                ". Trạng thái: chờ xác nhận."
            : "Đã thêm đăng ký " . $code . ".";
    json_response(["message" => $message, "code" => $code], 201);
} catch (InvalidArgumentException $ex) {
    json_response(["error" => $ex->getMessage()], 422);
} catch (PDOException $ex) {
    if (($ex->errorInfo[1] ?? 0) === 1062) {
        json_response(
            [
                "error" =>
                    "Email này đã đăng ký. Vui lòng sử dụng email khác hoặc liên hệ ban tổ chức.",
            ],
            409,
        );
    }
    error_log($ex->getMessage());
    json_response(
        [
            "error" =>
                "Chưa kết nối được cơ sở dữ liệu. Vui lòng kiểm tra dịch vụ MySQL và cấu hình database.",
        ],
        503,
    );
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    json_response(["error" => "Không thể xử lý yêu cầu. Vui lòng thử lại."], 500);
}
