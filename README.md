# CONNECT 2026 — bài thực hành lập trình web

Website hội nghị viết bằng PHP thuần, MySQL, Bootstrap 5 và JavaScript. Khách có thể đăng ký, tra cứu, sửa hoặc xóa đăng ký. Admin quản lý đăng ký, diễn giả và lịch trình. Chatbot có chế độ trả lời cục bộ; có thể bật AI Nara bằng API key riêng.

## Yêu cầu trên máy Windows khác

- Git để tải mã nguồn.
- PHP 8.3 trở lên, có các extension `pdo_mysql` và `curl`, được thêm vào `PATH`. `mbstring` giúp xử lý tiếng Việt tốt hơn.
- MySQL Community Server **8.4.13 Windows x64 ZIP**, giải nén tự động bởi `start.bat`. File ZIP **không có trên GitHub** vì kích thước khoảng 281 MB. Hãy tải bản ZIP này từ trang MySQL hoặc sao chép `mysql-8.4.13-winx64.zip` từ máy gốc.
- Cổng `3307` (MySQL) và `8083` (PHP) chưa bị chương trình khác sử dụng.

## Cài và chạy lần đầu

Mở PowerShell ở thư mục bạn muốn lưu dự án, rồi chạy:

```powershell
git clone https://github.com/TEN-TAI-KHOAN/TEN-REPO.git
Set-Location .\TEN-REPO
php -v
php -m | Select-String 'pdo_mysql|curl'
```

Thay `TEN-TAI-KHOAN/TEN-REPO` bằng địa chỉ repository thực tế. Đặt file `mysql-8.4.13-winx64.zip` **ngay trong thư mục này**, bên cạnh `start.bat`. Kiểm tra:

```powershell
Test-Path .\mysql-8.4.13-winx64.zip
```

Kết quả cần là `True`. Sau đó chạy:

```powershell
.\start.bat
```

Lần đầu có thể mất vài phút để giải nén MySQL, tạo dữ liệu và nhập `conference_th3.sql`. Khi thành công, trình duyệt mở `http://127.0.0.1:8083`. Admin đăng nhập tại `http://127.0.0.1:8083/login.php` bằng tài khoản mẫu `admin` / `admin`. Hãy đổi mật khẩu mẫu khi dùng dữ liệu ngoài bài thực hành.

`start.bat` gọi `start.ps1`; script tạo MySQL runtime tại `%LOCALAPPDATA%\CONNECT-TH3`, khởi động MySQL cổng `3307`, nhập SQL mẫu một lần, rồi khởi động PHP cổng `8083`. Dữ liệu MySQL thực tế nằm ở `%LOCALAPPDATA%\CONNECT-TH3\data`, **không nằm trong repository**. File `conference_th3.sql` chỉ là bản dữ liệu mẫu ban đầu; chỉnh sửa trên web không tự ghi ngược vào file SQL.

## Các lần chạy sau

Từ thư mục dự án:

```powershell
.\start.bat
```

Nếu PHP và MySQL vẫn đang chạy, chỉ cần mở `http://127.0.0.1:8083`.

## Chatbot AI (tùy chọn)

Không đặt API key trong mã nguồn hoặc GitHub. Khi không cấu hình key, chatbot trả lời theo dữ liệu cục bộ. Để bật Nara AI trong **cửa sổ PowerShell dùng chạy PHP**, đặt biến môi trường trước khi chạy web:

```powershell
$env:NARA_API_KEY = 'DAN-KEY-CUA-BAN-VAO-DAY'
.\start.bat
```

Nếu PHP server cũ vẫn chạy, hãy tắt tiến trình PHP ở cổng `8083` rồi chạy lại `start.bat` để tiến trình mới nhận biến môi trường. Không chia sẻ ảnh chụp hoặc commit key. Nếu key từng xuất hiện trong mã nguồn đã chia sẻ, hãy thu hồi và tạo key mới.

## Khi có lỗi

- `php` không được nhận diện: cài PHP và thêm thư mục chứa `php.exe` vào `PATH`, rồi mở PowerShell mới.
- `Không tìm thấy MySQL cục bộ`: kiểm tra đúng tên và vị trí file ZIP nêu trên.
- Không kết nối MySQL: xem `%LOCALAPPDATA%\CONNECT-TH3\mysql-error.log`.
- Web trả lỗi PHP: xem `%LOCALAPPDATA%\CONNECT-TH3\web-error.log`.
- Không chạy được `start.bat`: mở PowerShell trong đúng thư mục dự án và chạy `powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\start.ps1` để xem lỗi.

## Đưa lên GitHub

Tạo một repository **trống** trên GitHub (không tạo sẵn README), rồi chạy tại thư mục dự án:

```powershell
git init
git add .
git status --short
git commit -m "Initial CONNECT 2026 website"
git branch -M main
git remote add origin https://github.com/TEN-TAI-KHOAN/TEN-REPO.git
git push -u origin main
```

Kiểm tra `git status --short` trước khi commit: không được có `mysql-8.4.13-winx64.zip`, `config.local.php`, `.env` hoặc API key. GitHub có thể yêu cầu đăng nhập trên trình duyệt khi `git push`.
