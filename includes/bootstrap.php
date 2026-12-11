<?php
declare(strict_types=1);
session_start([
    "cookie_httponly" => true,
    "cookie_samesite" => "Lax",
    "cookie_secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "use_strict_mode" => true,
]);
$_SESSION["csrf"] ??= bin2hex(random_bytes(32));
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $c = require __DIR__ . "/../config.php";
        $pdo = new PDO(
            "mysql:host={$c["host"]};port={$c["port"]};dbname={$c["name"]};charset=utf8mb4",
            $c["user"],
            $c["password"],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
    }
    return $pdo;
}
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    header("Cache-Control: no-store");
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}
/**
 * Trả về tài khoản admin đang đăng nhập nếu session còn hợp lệ.
 * Một giá trị admin_id trong session chưa đủ: tài khoản đó phải
 * vẫn tồn tại trong bảng admins của database.
 */
function current_admin(): ?array
{
    $adminId = filter_var($_SESSION["admin_id"] ?? null, FILTER_VALIDATE_INT);
    if ($adminId === false || $adminId < 1) {
        return null;
    }

    try {
        $stmt = db()->prepare("SELECT id, username FROM admins WHERE id=? LIMIT 1");
        $stmt->execute([$adminId]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        return null;
    }
}

function is_admin_session(): bool
{
    return current_admin() !== null;
}

function require_admin(): void
{
    if (!is_admin_session()) {
        unset($_SESSION["admin_id"], $_SESSION["admin_name"]);
        header("Location: login.php");
        exit();
    }
}
function verify_csrf(): void
{
    if (!hash_equals($_SESSION["csrf"], (string) ($_POST["csrf"] ?? ""))) {
        json_response(
            ["error" => "Phiên làm việc hết hạn. Vui lòng tải lại trang."],
            403,
        );
    }
}
function registration_data(array $input, bool $admin = false): array
{
    $data = [];
    foreach (
        [
            "full_name" => 100,
            "email" => 150,
            "phone" => 20,
            "organization" => 150,
            "notes" => 1000,
        ]
        as $field => $max
    ) {
        $data[$field] = trim((string) ($input[$field] ?? ""));
        if (preg_match_all("/./us", $data[$field]) > $max) {
            throw new InvalidArgumentException(
                "Thông tin nhập vượt quá độ dài cho phép.",
            );
        }
    }
    if ($data["full_name"] === "" || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException("Vui lòng nhập họ tên và email hợp lệ.");
    }
    if (!preg_match('/^\+?[0-9 ()-]{9,20}$/', $data["phone"])) {
        throw new InvalidArgumentException(
            "Số điện thoại phải có từ 9–20 ký tự, chỉ gồm số, dấu +, dấu cách, () hoặc -.",
        );
    }
    $data["ticket_type"] = (string) ($input["ticket_type"] ?? "");
    if (!in_array($data["ticket_type"], ["student", "regular", "speaker"], true)) {
        throw new InvalidArgumentException("Loại tham dự không hợp lệ.");
    }
    $data["status"] = $admin ? (string) ($input["status"] ?? "pending") : "pending";
    if (!in_array($data["status"], ["pending", "confirmed", "cancelled"], true)) {
        throw new InvalidArgumentException("Trạng thái không hợp lệ.");
    }
    return $data;
}
