<?php
declare(strict_types=1);
// Có thể sửa trực tiếp hoặc thiết lập biến môi trường tương ứng.
$localPath = (getenv("LOCALAPPDATA") ?: "") . "/CONNECT-TH3/database.php";
$local = is_file($localPath) ? require $localPath : [];
// Nếu cần đổi cấu hình MySQL, tạo config.local.php trong thư mục này.
if (is_file(__DIR__ . '/config.local.php')) {
    $local = require __DIR__ . '/config.local.php';
}
return [
    "host" => getenv("DB_HOST") ?: ($local["host"] ?? "127.0.0.1"),
    "port" => getenv("DB_PORT") ?: ($local["port"] ?? "3306"),
    "name" => getenv("DB_NAME") ?: ($local["name"] ?? "conference_th3"),
    "user" => getenv("DB_USER") ?: ($local["user"] ?? "root"),
    "password" => getenv("DB_PASSWORD") ?: ($local["password"] ?? ""),
];
