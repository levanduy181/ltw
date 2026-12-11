<?php
require __DIR__ . '/includes/bootstrap.php';
require_admin();
try {
    $rows = db()->query('SELECT code,full_name,email,phone,organization,ticket_type,status,created_at FROM registrations ORDER BY id DESC');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="connect-registrations.csv"');
    header('Cache-Control: no-store');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, ['Mã đăng ký', 'Họ tên', 'Email', 'Điện thoại', 'Đơn vị', 'Vai trò', 'Trạng thái', 'Ngày tạo'], ',', '"', '');
    $labels = ['student'=>'Sinh viên','regular'=>'Khách tham dự','speaker'=>'Diễn giả','pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','cancelled'=>'Đã hủy'];
    while ($row = $rows->fetch()) {
        $row['ticket_type'] = $labels[$row['ticket_type']];
        $row['status'] = $labels[$row['status']];
        // Ngăn nội dung người dùng trở thành công thức khi mở bằng Excel.
        $values = array_map(static function ($value) {
            $value = (string) $value;
            return preg_match('/^[\s]*[=+@\-]/u', $value) ? "'" . $value : $value;
        }, array_values($row));
        fputcsv($output, $values, ',', '"', '');
    }
    fclose($output);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(503);
    echo 'Không thể xuất dữ liệu. Vui lòng kiểm tra MySQL.';
}
