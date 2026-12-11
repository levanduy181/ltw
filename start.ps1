$ErrorActionPreference = 'Stop'
$runtime = Join-Path $env:LOCALAPPDATA 'CONNECT-TH3'
$mysqlDir = Join-Path $runtime 'mysql-8.4.13-winx64'
$mysql = Join-Path $mysqlDir 'bin\mysqld.exe'
$mysqlConfig = Join-Path $runtime 'my.ini'
$dataDir = Join-Path $runtime 'data'
$projectZip = Join-Path $PSScriptRoot 'mysql-8.4.13-winx64.zip'
$projectSql = Join-Path $PSScriptRoot 'conference_th3.sql'

New-Item -ItemType Directory -Path $runtime -Force | Out-Null

if (!(Test-Path $mysql)) {
    $mysqlZip = Join-Path $runtime 'mysql.zip'
    # Uu tien goi MySQL nam cung thu muc voi du an, sau do moi den goi trong runtime.
    if (!(Test-Path $mysqlZip -PathType Leaf) -and (Test-Path $projectZip -PathType Leaf)) {
        Copy-Item -LiteralPath $projectZip -Destination $mysqlZip -Force
    }
    if (!(Test-Path $mysqlZip -PathType Leaf)) {
        $mysqlUrl = 'https://cdn.mysql.com/Downloads/MySQL-8.4/mysql-8.4.13-winx64.zip'
        $partialZip = Join-Path $runtime 'mysql.zip.download'
        Write-Host 'Dang tai MySQL 8.4.13 tu trang chinh thuc (khoang 281 MB)...'
        try {
            [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
            Invoke-WebRequest -Uri $mysqlUrl -OutFile $partialZip -UseBasicParsing
            $checksum = (Get-FileHash -LiteralPath $partialZip -Algorithm MD5).Hash
            if ($checksum -ne '7B94489D5524DEA9B27097068BEA25A8') {
                throw 'File MySQL tai ve khong dung checksum chinh thuc.'
            }
            Move-Item -LiteralPath $partialZip -Destination $mysqlZip
        } catch {
            if (Test-Path $partialZip -PathType Leaf) {
                Remove-Item -LiteralPath $partialZip -Force
            }
            throw "Khong tai duoc MySQL. $($_.Exception.Message)"
        }
    }
    if (Test-Path $mysqlZip -PathType Leaf) {
        Expand-Archive -LiteralPath $mysqlZip -DestinationPath $runtime -Force
    }
    if (!(Test-Path $mysql -PathType Leaf)) {
        throw "Khong tim thay MySQL cuc bo. Can co file: $mysql"
    }
}

# Tao/lam sach cau hinh MySQL. Ghi UTF-8 khong BOM de mysqld doc duoc dong [mysqld].
$mysqlBase = $mysqlDir.Replace('\', '/')
$dataPath = $dataDir.Replace('\', '/')
$errorPath = (Join-Path $runtime 'mysql-error.log').Replace('\', '/')
$myIniContent = @"
[mysqld]
basedir=$mysqlBase
datadir=$dataPath
port=3307
bind-address=127.0.0.1
mysqlx=0
log-error=$errorPath
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
"@
$utf8NoBom = New-Object System.Text.UTF8Encoding -ArgumentList $false
[System.IO.File]::WriteAllText($mysqlConfig, $myIniContent, $utf8NoBom)

# Khoi tao thu muc du lieu MySQL mot lan.
if (!(Test-Path (Join-Path $dataDir 'mysql') -PathType Container)) {
    New-Item -ItemType Directory -Path $dataDir -Force | Out-Null
    & $mysql --defaults-file="$mysqlConfig" --initialize-insecure --console
    if ($LASTEXITCODE -ne 0) {
        throw 'Khong the khoi tao du lieu MySQL.'
    }
}

# Cau hinh PHP doc dung cong MySQL 3307.
$databaseConfig = Join-Path $runtime 'database.php'
if (!(Test-Path $databaseConfig -PathType Leaf)) {
    "<?php return ['host'=>'127.0.0.1','port'=>3307,'name'=>'conference_th3','user'=>'root','password'=>''];" | Set-Content -LiteralPath $databaseConfig -Encoding UTF8
}

$dbListener = Get-NetTCPConnection -State Listen -LocalPort 3307 -ErrorAction SilentlyContinue
if (!$dbListener) {
    Start-Process -FilePath $mysql -ArgumentList "--defaults-file=`"$mysqlConfig`"" -WindowStyle Hidden
    $ready = $false
    for ($i = 0; $i -lt 30; $i++) {
        Start-Sleep -Seconds 1
        if (Get-NetTCPConnection -State Listen -LocalPort 3307 -ErrorAction SilentlyContinue) {
            $ready = $true
            break
        }
    }
    if (!$ready) { throw "MySQL chua khoi dong. Kiem tra $runtime\mysql-error.log" }
}

# Nap du lieu mau neu database chua duoc tao.
$mysqlClient = Join-Path $mysqlDir 'bin\mysql.exe'
if ((Test-Path $projectSql -PathType Leaf) -and !(Test-Path (Join-Path $runtime '.db-installed') -PathType Leaf)) {
    # Dung cmd redirect de mysql doc truc tiep bytes UTF-8, tranh PowerShell doi sang ma he thong.
    $mysqlCommand = '"' + $mysqlClient + '" --protocol=tcp --host=127.0.0.1 --port=3307 --user=root < "' + $projectSql + '"'
    cmd.exe /d /c $mysqlCommand
    if ($LASTEXITCODE -ne 0) {
        throw 'Khong the nap conference_th3.sql vao MySQL.'
    }
    New-Item -ItemType File -Path (Join-Path $runtime '.db-installed') -Force | Out-Null
}

# Sua mot lan toan bo du lieu mau bi loi ma hoa tu lan nap cu, khong xoa dang ky khac.
$repairMarker = Join-Path $runtime '.encoding-repaired-v2'
if (!(Test-Path $repairMarker -PathType Leaf)) {
    $repairSql = Join-Path $runtime 'repair-registration-encoding.sql'
    $repairContent = @"
SET NAMES utf8mb4;
USE conference_th3;
UPDATE registrations SET full_name='Nguyễn Minh Anh', organization='PTIT', notes='Quan tâm đến AI.' WHERE id=1 AND (full_name LIKE '%?%' OR organization LIKE '%?%' OR notes LIKE '%?%');
UPDATE registrations SET full_name='Trần Hoàng Nam', organization='Đại học Bách khoa Hà Nội', notes='' WHERE id=2 AND (full_name LIKE '%?%' OR organization LIKE '%?%' OR notes LIKE '%?%');
UPDATE registrations SET full_name='Lê Thu Hà', organization='PTIT', notes='Chia sẻ về bảo mật.' WHERE id=3 AND (full_name LIKE '%?%' OR organization LIKE '%?%' OR notes LIKE '%?%');
UPDATE registrations SET full_name='Phạm Đức Huy', organization='PTIT', notes='' WHERE id=4 AND (full_name LIKE '%?%' OR organization LIKE '%?%' OR notes LIKE '%?%');
UPDATE speakers SET full_name='TS. Nguyễn Minh Hà', position='Nghiên cứu trí tuệ nhân tạo', affiliation='Học viện Công nghệ Bưu chính Viễn thông (PTIT), Việt Nam', topic='AI hướng tới con người', bio='Nghiên cứu ứng dụng AI có trách nhiệm và cách thiết kế công nghệ phục vụ con người.' WHERE id=1 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE speakers SET full_name='ThS. Trần Hoàng Long', position='Chuyên gia hệ thống mạng', affiliation='Đại học Bách khoa Hà Nội, Việt Nam', topic='Kết nối trong kỷ nguyên 6G', bio='Quan tâm đến mạng thế hệ mới, hạ tầng kết nối và ứng dụng truyền thông thông minh.' WHERE id=2 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE speakers SET full_name='TS. Phạm Ngọc Anh', position='Nghiên cứu an toàn thông tin', affiliation='Học viện Công nghệ Bưu chính Viễn thông (PTIT), Việt Nam', topic='Xây dựng niềm tin số', bio='Nghiên cứu an toàn thông tin, quyền riêng tư và niềm tin trong môi trường số.' WHERE id=3 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE speakers SET full_name='Dr. Luca Bianchi', position='Giảng viên Khoa học máy tính', affiliation='University of Bologna, Italy', topic='AI phân tán và học máy tại biên', bio='Chia sẻ góc nhìn về kiến trúc AI phân tán, dữ liệu tại biên và các vấn đề triển khai thực tế trong mạng thông minh.' WHERE id=8 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE speakers SET full_name='Dr. Mali Chantarat', position='Nhà nghiên cứu an toàn mạng', affiliation='Chulalongkorn University, Thailand', topic='Bảo mật cho hệ thống kết nối', bio='Trình bày những nguyên tắc xây dựng hệ thống kết nối an toàn, từ xác thực đến bảo vệ dữ liệu người dùng.' WHERE id=9 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE speakers SET full_name='Dr. Arjun Mehta', position='Giảng viên kỹ thuật truyền thông', affiliation='Indian Institute of Technology Delhi, India', topic='Truyền thông thế hệ mới và xã hội số', bio='Thảo luận về các hướng nghiên cứu truyền thông thế hệ mới và tác động của hạ tầng số đến cộng đồng.' WHERE id=10 AND (full_name LIKE '%?%' OR position LIKE '%?%' OR affiliation LIKE '%?%' OR topic LIKE '%?%' OR bio LIKE '%?%');
UPDATE agenda_sessions SET title='Chào mừng & kết nối cộng đồng', description='Đón tiếp đại biểu, nhận tài liệu và khai mạc.', room='Hội trường A2' WHERE id=1 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
UPDATE agenda_sessions SET title='AI hướng tới con người', description='Bài nói chuyện của TS. Nguyễn Minh Hà và Dr. Luca Bianchi, sau đó thảo luận cùng diễn giả.', room='Hội trường A2' WHERE id=2 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
UPDATE agenda_sessions SET title='Kết nối trong kỷ nguyên 6G', description='Khám phá hạ tầng và mạng thế hệ mới cùng ThS. Trần Hoàng Long và Dr. Arjun Mehta.', room='Hội trường A2' WHERE id=3 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
UPDATE agenda_sessions SET title='Xây dựng niềm tin số', description='Chuyên đề về bảo mật và quyền riêng tư cùng TS. Phạm Ngọc Anh và Dr. Mali Chantarat.', room='Hội trường A2' WHERE id=4 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
UPDATE agenda_sessions SET title='Từ ý tưởng đến sản phẩm', description='Phiên chia sẻ dự án và hỏi đáp mở.', room='Hội trường A2' WHERE id=5 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
UPDATE agenda_sessions SET title='Cùng kiến tạo bước tiếp theo', description='Thảo luận cộng đồng, tổng kết và bế mạc.', room='Hội trường A2' WHERE id=6 AND (title LIKE '%?%' OR description LIKE '%?%' OR room LIKE '%?%');
"@
    [System.IO.File]::WriteAllText($repairSql, $repairContent, $utf8NoBom)
    $repairCommand = '"' + $mysqlClient + '" --protocol=tcp --host=127.0.0.1 --port=3307 --user=root < "' + $repairSql + '"'
    cmd.exe /d /c $repairCommand
    if ($LASTEXITCODE -ne 0) {
        throw 'Khong the sua ma hoa cac ban ghi mau.'
    }
    New-Item -ItemType File -Path $repairMarker -Force | Out-Null
    Remove-Item -LiteralPath $repairSql -Force -ErrorAction SilentlyContinue
}

$webListener = Get-NetTCPConnection -State Listen -LocalPort 8083 -ErrorAction SilentlyContinue
if (!$webListener) {
    $php = (Get-Command php -ErrorAction Stop).Source
    Start-Process -FilePath $php -ArgumentList '-S 127.0.0.1:8083' -WorkingDirectory $PSScriptRoot -WindowStyle Hidden -RedirectStandardOutput "$runtime\web-output.log" -RedirectStandardError "$runtime\web-error.log"
}
Write-Host 'Website: http://127.0.0.1:8083'
Write-Host 'Admin:   http://127.0.0.1:8083/login.php'
