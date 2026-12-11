<?php
require __DIR__ . "/includes/bootstrap.php";
if (is_admin_session()) {
    header("Location: admin.php");
    exit();
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf"], (string) ($_POST["csrf"] ?? ""))) {
        $error = "Phiên làm việc hết hạn. Hãy thử lại.";
    } else {
        try {
            $stmt = db()->prepare("SELECT * FROM admins WHERE username=?");
            $stmt->execute([trim((string) ($_POST["username"] ?? ""))]);
            $user = $stmt->fetch();
            if (
                $user &&
                password_verify(
                    (string) ($_POST["password"] ?? ""),
                    $user["password_hash"],
                )
            ) {
                session_regenerate_id(true);
                $_SESSION["admin_id"] = $user["id"];
                $_SESSION["admin_name"] = $user["username"];
                $_SESSION["csrf"] = bin2hex(random_bytes(32));
                header("Location: admin.php");
                exit();
            }
            $error = "Tên đăng nhập hoặc mật khẩu không đúng.";
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $error = "Chưa kết nối MySQL. Vui lòng kiểm tra dịch vụ MySQL và cấu hình database.";
        }
    }
}
?>
<!doctype html>
<html lang="vi">

<head>
    <title>Đăng nhập quản trị — CONNECT 2026</title><?php include __DIR__ . "/includes/head.php"; ?>
</head>

<body class="login-page">
    <main class="login-card">
        <a class="brand" href="index.php">CONNECT<span class="brand-year">2026</span>
        </a>
        <p class="section-kicker mt-5">KHU VỰC QUẢN TRỊ</p>
        <h1 class="h3 fw-bold">Chào mừng trở lại.</h1>
        <p class="text-secondary mb-4">Đăng nhập để quản lý đăng ký tham dự.</p><?php if (
    $error
): ?><div class="alert alert-danger" role="alert"><?= e(
    $error,
) ?></div><?php endif; ?><form method="post">
            <input type="hidden" name="csrf" value="<?= e(
    $_SESSION["csrf"],
) ?>">
            <label class="form-label" for="username">Tên đăng nhập</label>
            <input class="form-control mb-3" name="username" id="username" autocomplete="username"
                required maxlength="80" value="<?= e(
    (string) ($_POST["username"] ?? ""),
) ?>">
            <label class="form-label" for="password">Mật khẩu</label>
            <input class="form-control mb-4" name="password" id="password" type="password"
                autocomplete="current-password" required>
            <button class="btn btn-primary w-100 py-3">Đăng nhập ↗</button>
        </form>
        <a class="back-link" href="index.php">← Quay lại trang hội nghị</a>
    </main>
</body>

</html>
