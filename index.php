<?php
require __DIR__ . '/includes/bootstrap.php';
$speakers = [];
$agenda = [1 => [], 2 => []];
$contentError = '';
try {
    $speakers = db()->query('SELECT * FROM speakers ORDER BY sort_order, id')->fetchAll();
    foreach (db()->query('SELECT * FROM agenda_sessions ORDER BY day_number, start_time, id') as $session) {
        $agenda[(int) $session['day_number']][] = $session;
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $contentError = 'Thông tin hội nghị tạm thời chưa tải được. Vui lòng thử lại sau.';
}
?>
<!doctype html>
<html lang="vi">

<head>
    <title>CONNECT 2026 — Kết nối tri thức, kiến tạo tương lai</title>
    <meta name="description"
        content="Hội nghị mẫu về công nghệ và kết nối. Tìm hiểu chương trình và đăng ký tham dự CONNECT 2026.">
    <?php include __DIR__ . "/includes/head.php"; ?>
</head>

<body>
    <div class="topbar">
        <div class="container d-flex justify-content-between gap-3">
            <span>HÀ NỘI, VIỆT NAM · 20–21 THÁNG 11, 2026</span>
            <span class="d-none d-sm-inline">HỘI NGHỊ CÔNG NGHỆ & KẾT NỐI</span>
        </div>
    </div>
    <nav class="navbar bg-white sticky-top border-bottom">
        <div class="container">
            <a class="navbar-brand brand" href="index.php">
                <img class="brand-icon" src="assets/favicon.svg" alt="">
                CONNECT<span class="brand-year">2026</span>
            </a>
            <div class="d-flex align-items-center flex-grow-1" id="navigation">
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Giới thiệu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#speakers">Diễn giả</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#agenda">Chương trình</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="lookup.php">Tra cứu đăng ký</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sponsors">Nhà tài trợ</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a class="btn btn-primary" href="#register">Đăng ký tham dự <span aria-hidden="true">↗</span></a>
                    <a class="btn btn-outline-primary" href="login.php">Đăng nhập</a>
                </div>
            </div>
        </div>
    </nav>
    <main>
        <?php if ($contentError): ?>
            <div class="container pt-3"><div class="alert alert-warning" role="alert"><?= e($contentError) ?></div></div>
        <?php endif; ?>
        <section class="hero">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-7">
                        <div class="eyebrow">
                            <span class="live-dot"></span> CONNECT 2026 · CÙNG MỞ RA TƯƠNG LAI
                        </div>
                        <h1>Kết nối tri thức.
                            <br>Kiến tạo <span>tương lai.</span>
                        </h1>
                        <p class="hero-description">Nơi những ý tưởng gặp nhau, công nghệ mở lối.
                            <br class="d-none d-md-block"> Cùng cộng đồng nghiên cứu khám phá thế hệ
                            kết nối tiếp theo.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a class="btn btn-orange btn-lg" href="#register">Giữ chỗ của bạn <span
                                    aria-hidden="true">↗</span>
                            </a>
                            <a class="btn btn-outline-light btn-lg" href="#agenda">Xem lịch trình</a>
                        </div>
                        <div class="hero-meta">
                            <span>◷ &nbsp;20–21.11.2026</span>
                            <span>⌖ &nbsp;PTIT · Hà Nội</span>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="orbit-art" aria-hidden="true">
                            <div class="orbit orbit-one"></div>
                            <div class="orbit orbit-two"></div>
                            <div class="orbit orbit-three"></div>
                            <div class="orbit-core">C<span>↗</span>
                            </div>
                            <span class="orbit-label label-ai">AI & DATA</span>
                            <span class="orbit-label label-network">NEXT-GEN NETWORKS</span>
                            <span class="orbit-label label-future">THE FUTURE IS CONNECTED</span>
                            <i class="star star-one"></i>
                            <i class="star star-two"></i>
                            <span class="art-caption">IDEAS WITHOUT BOUNDARIES / 2026</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="stats-strip">
            <div class="container">
                <div class="row g-4">
                    <div class="col-6 col-md-3">
                        <strong>02</strong>
                        <span>Ngày kết nối & chia sẻ</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <strong><?= count($agenda[1]) + count($agenda[2]) ?></strong>
                        <span>Phiên thảo luận chuyên sâu</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <strong>03</strong>
                        <span>Lĩnh vực công nghệ</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <strong>∞</strong>
                        <span>Cơ hội mở rộng góc nhìn</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="section" id="about">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <p class="section-kicker">01 / VỀ HỘI NGHỊ</p>
                        <h2>Ý tưởng hôm nay.
                            <br>Đột phá ngày mai.
                        </h2>
                    </div>
                    <div class="col-lg-7">
                        <p class="lead-copy">CONNECT 2026 là không gian gặp gỡ dành cho sinh viên,
                            nhà nghiên cứu và những người yêu công nghệ, cùng trao đổi về một thế
                            giới kết nối thông minh hơn.</p>
                        <p class="text-secondary">Từ trí tuệ nhân tạo đến mạng thế hệ mới, hãy cùng
                            khám phá những ý tưởng có thể tạo nên thay đổi — thông qua bài nói
                            chuyện, thảo luận mở và kết nối cộng đồng.</p>
                        <div class="topic-list">
                            <span>01 &nbsp; Trí tuệ nhân tạo</span>
                            <span>02 &nbsp; Mạng & kết nối</span>
                            <span>03 &nbsp; An toàn thông tin</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section section-tinted" id="speakers">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">02 / GÓC NHÌN CHUYÊN GIA</p>
                        <h2>Gặp gỡ những người mở lối.</h2>
                    </div>
                </div>
                <div class="row g-4">
                    <?php foreach ($speakers as $speaker): ?>
                        <?php $portrait = max(0, min(6, (int) $speaker['portrait_index'])); ?>
                        <div class="col-lg-6">
                            <button class="speaker-card" type="button" data-bs-toggle="modal"
                                data-bs-target="#speaker-<?= (int) $speaker['id'] ?>"
                                aria-label="Xem chi tiết diễn giả <?= e($speaker['full_name']) ?>">
                                <div class="speaker-portrait portrait-<?= $portrait ?> <?= e($speaker['color']) ?>">
                                    <?php if (!$portrait): ?><span class="speaker-initials"><?= e($speaker['initials']) ?></span><?php endif; ?>
                                </div>
                                <div class="speaker-card-body">
                                    <span class="speaker-card-label"><?= str_contains($speaker['affiliation'], 'Việt Nam') ? 'DIỄN GIẢ VIỆT NAM' : 'DIỄN GIẢ QUỐC TẾ' ?></span>
                                    <h3><?= e($speaker['full_name']) ?></h3>
                                    <p class="speaker-affiliation"><?= e($speaker['affiliation']) ?></p>
                                    <p class="speaker-position"><?= e($speaker['position']) ?></p>
                                    <p class="speaker-card-topic"><?= e($speaker['topic']) ?></p>
                                    <span class="speaker-card-more">Xem giới thiệu <span aria-hidden="true">↗</span></span>
                                </div>
                            </button>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$speakers && !$contentError): ?>
                        <p class="text-secondary">Danh sách diễn giả sẽ được cập nhật sớm.</p>
                    <?php endif; ?>
                </div>
                <?php foreach ($speakers as $speaker): ?>
                    <?php $portrait = max(0, min(6, (int) $speaker['portrait_index'])); ?>
                    <div class="modal fade" id="speaker-<?= (int) $speaker['id'] ?>" tabindex="-1"
                        aria-labelledby="speaker-title-<?= (int) $speaker['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content speaker-modal-content">
                                <button type="button" class="btn-close speaker-modal-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                <div class="speaker-modal-photo portrait-<?= $portrait ?> <?= e($speaker['color']) ?>">
                                    <?php if (!$portrait): ?><span class="speaker-initials"><?= e($speaker['initials']) ?></span><?php endif; ?>
                                </div>
                                <div class="speaker-modal-copy">
                                    <p class="section-kicker mb-2">DIỄN GIẢ CONNECT 2026</p>
                                    <h2 class="h3" id="speaker-title-<?= (int) $speaker['id'] ?>"><?= e($speaker['full_name']) ?></h2>
                                    <p class="speaker-modal-role"><?= e($speaker['position']) ?></p>
                                    <p class="speaker-modal-affiliation"><?= e($speaker['affiliation']) ?></p>
                                    <h3 class="h6 mt-4">Chủ đề chia sẻ</h3>
                                    <p class="fw-semibold"><?= e($speaker['topic']) ?></p>
                                    <h3 class="h6 mt-4">Giới thiệu</h3>
                                    <p><?= e($speaker['bio']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="section" id="agenda">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">03 / LỊCH TRÌNH</p>
                        <h2>Hai ngày. Nhiều cảm hứng.</h2>
                    </div>
                    <p class="small text-secondary mb-0">20–21/11/2026 · PTIT Hà Đông, Hà Nội</p>
                </div>
                <div class="agenda-days">
                    <?php foreach ([1 => ['20', 'Thứ Sáu', '20 tháng 11 năm 2026'], 2 => ['21', 'Thứ Bảy', '21 tháng 11 năm 2026']] as $dayNumber => [$date, $weekday, $dayLabel]): ?>
                        <section class="agenda-day" aria-labelledby="agenda-day-<?= $dayNumber ?>">
                            <div class="agenda-day-heading">
                                <span class="agenda-date-number"><?= $date ?></span>
                                <div><span class="agenda-weekday"><?= $weekday ?></span>
                                    <h3 id="agenda-day-<?= $dayNumber ?>"><?= $dayLabel ?></h3>
                                    <p>Học viện Công nghệ Bưu chính Viễn thông · Hà Đông, Hà Nội</p>
                                </div>
                            </div>
                            <div class="agenda-session-list">
                            <?php foreach ($agenda[$dayNumber] as $session): ?>
                                <article class="agenda-session">
                                    <div class="agenda-session-meta">
                                        <span>◷ <?= e(substr($session['start_time'], 0, 5)) ?>–<?= e(substr($session['end_time'], 0, 5)) ?></span>
                                        <span>⌖ <?= e($session['room']) ?></span>
                                    </div>
                                    <h4><?= e($session['title']) ?></h4>
                                    <p><?= e($session['description']) ?></p>
                                </article>
                            <?php endforeach; ?>
                            <?php if (!$agenda[$dayNumber]): ?>
                                <p class="text-secondary py-4">Lịch trình ngày này sẽ được cập nhật sớm.</p>
                            <?php endif; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section class="section register-section" id="register">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5">
                        <p class="section-kicker">04 / HẸN GẶP BẠN TẠI CONNECT</p>
                        <h2>Một kết nối mới.
                            <br>Vô vàn khả năng.
                        </h2>
                        <p class="register-copy">Để lại thông tin để đăng ký tham dự. Ban tổ chức sẽ
                            xem xét và xác nhận đăng ký của bạn.</p>
                        <div class="register-benefit">✓ &nbsp; Không cần tạo tài khoản</div>
                        <div class="register-benefit">✓ &nbsp; Nhận mã đăng ký ngay sau khi gửi
                        </div>
                        <div class="register-benefit">✓ &nbsp; Miễn phí trong chương trình mô phỏng
                        </div>
                        <div class="venue-card">
                            <span class="section-kicker">ĐỊA ĐIỂM DỰ KIẾN</span>
                            <h3>Học viện Công nghệ BCVT</h3>
                            <p>Km 10, đường Nguyễn Trãi, Hà Đông, Hà Nội</p>
                            <span>20–21 tháng 11, 2026</span>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="registration-card">
                            <h3>Đăng ký tham dự</h3>
                            <p class="text-secondary small mb-4">Các trường có dấu <span
                                    class="text-danger">*</span> là bắt buộc.</p>
                            <form id="registration-form">
                                <input type="hidden" name="csrf" value="<?= e(
    $_SESSION["csrf"],
) ?>"><?php include __DIR__ .
    "/includes/fields.php"; ?><div class="form-check my-4">
                                    <input class="form-check-input" type="checkbox" name="consent"
                                        value="1" id="consent" required>
                                    <label class="form-check-label small text-secondary"
                                        for="consent">Tôi đồng ý cung cấp thông tin để ban tổ chức
                                        xử lý đăng ký tham dự hội nghị.</label>
                                </div>
                                <div id="registration-message" role="status" aria-live="polite">
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3">Hoàn tất
                                    đăng ký <span aria-hidden="true">↗</span>
                                </button>
                            </form>
                            <p class="small text-center mt-3 mb-0">Đã đăng ký? <a href="lookup.php">Tra cứu trạng thái tại đây</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section sponsors-section" id="sponsors" aria-labelledby="sponsors-title">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">05 / ĐỐI TÁC ĐỒNG HÀNH</p>
                        <h2 id="sponsors-title">Cùng kết nối. Cùng tiến xa.</h2>
                    </div>
                    <p class="text-secondary small mb-0 sponsors-intro">
                        Những đơn vị đồng hành cùng tinh thần chia sẻ tri thức và sáng tạo.
                    </p>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6 col-lg-3">
                        <article class="sponsor-card">
                            <span class="sponsor-tier">NHÀ TÀI TRỢ KIM CƯƠNG</span>
                            <div class="sponsor-logo sponsor-abc" aria-label="ABC Technology">
                                <span class="sponsor-symbol" aria-hidden="true">A</span>
                                <span>ABC<small>TECHNOLOGY</small></span>
                            </div>
                            <p>Giải pháp công nghệ cho tương lai.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="sponsor-card">
                            <span class="sponsor-tier">NHÀ TÀI TRỢ VÀNG</span>
                            <div class="sponsor-logo sponsor-xyz" aria-label="XYZ Networks">
                                <span class="sponsor-symbol" aria-hidden="true">↗</span>
                                <span>XYZ<small>NETWORKS</small></span>
                            </div>
                            <p>Kết nối ý tưởng, mở rộng khả năng.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="sponsor-card">
                            <span class="sponsor-tier">NHÀ TÀI TRỢ BẠC</span>
                            <div class="sponsor-logo sponsor-nova" aria-label="Nova Digital">
                                <span class="sponsor-symbol" aria-hidden="true">N</span>
                                <span>NOVA<small>DIGITAL</small></span>
                            </div>
                            <p>Đồng hành cùng những bước tiến số.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="sponsor-card">
                            <span class="sponsor-tier">ĐỐI TÁC CỘNG ĐỒNG</span>
                            <div class="sponsor-logo sponsor-next" aria-label="NextGen Labs">
                                <span class="sponsor-symbol" aria-hidden="true">+</span>
                                <span>NEXTGEN<small>LABS</small></span>
                            </div>
                            <p>Ươm mầm thế hệ sáng tạo tiếp theo.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-location mb-4">
                <h2 class="footer-heading">Kết nối với PTIT</h2>
                <p class="footer-school mb-1">Học viện Công nghệ Bưu chính Viễn thông</p>
                <address class="footer-address mb-0">Cơ sở đào tạo Hà Đông · Km10, đường Nguyễn Trãi, Hà Đông, Hà Nội.</address>
            </div>
            <div class="row g-4 footer-media-row mb-4">
                <div class="col-lg-6">
                    <div class="footer-media-heading">
                        <h2 class="footer-heading mb-0">Fanpage PTIT</h2>
                    </div>
                    <div class="footer-fanpage">
                        <iframe
                            title="Fanpage Facebook Học viện Công nghệ Bưu chính Viễn thông"
                            src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FHocvienPTIT&amp;tabs=timeline&amp;width=500&amp;height=420&amp;small_header=false&amp;adapt_container_width=true&amp;hide_cover=false&amp;show_facepile=false"
                            width="500" height="420" loading="lazy"
                            allow="encrypted-media; picture-in-picture; web-share">
                        </iframe>
                    </div>
                    <p class="small mt-2 mb-0">
                        <a href="https://www.facebook.com/HocvienPTIT" target="_blank" rel="noopener noreferrer">
                            Xem fanpage trên Facebook ↗
                        </a>
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="footer-media-heading">
                        <h2 class="footer-heading mb-0">Bản đồ đến học viện</h2>
                        <a href="https://www.google.com/maps/search/?api=1&amp;query=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng+Km10+Nguy%E1%BB%85n+Tr%C3%A3i+H%C3%A0+%C4%90%C3%B4ng+H%C3%A0+N%E1%BB%99i"
                           target="_blank" rel="noopener noreferrer">Mở Google Maps ↗</a>
                    </div>
                    <iframe class="footer-map"
                        title="Bản đồ Học viện Công nghệ Bưu chính Viễn thông, cơ sở Hà Đông"
                        src="https://maps.google.com/maps?q=H%E1%BB%8Dc+vi%E1%BB%87n+C%C3%B4ng+ngh%E1%BB%87+B%C6%B0u+ch%C3%ADnh+Vi%E1%BB%85n+th%C3%B4ng+H%C3%A0+%C4%90%C3%B4ng&amp;z=16&amp;output=embed"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen>
                    </iframe>
                </div>
            </div>
            <hr>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <a href="index.php" class="brand footer-brand"><img class="brand-icon" src="assets/favicon.svg" alt="">
                    CONNECT<span class="brand-year">2026
                    </span>
                </a>
                <span class="small">Kết nối tri thức. Kiến tạo tương lai.</span>
                <a href="login.php">Dành cho quản trị viên ↗</a>
            </div>
            <hr>
            <div class="d-flex flex-wrap justify-content-between gap-2 small">
                <span>© 2026 CONNECT</span>               
            </div>
        </div>
    </footer>
    <button class="chat-toggle" id="chat-toggle" type="button" aria-controls="chat-panel" aria-expanded="false">
        <span aria-hidden="true">✦</span> Hỏi về hội nghị
    </button>
    <section class="chat-panel" id="chat-panel" aria-label="Trợ lý hội nghị" hidden>
        <div class="chat-header">
            <div><strong>Trợ lý CONNECT</strong><small>Chỉ trả lời thông tin trên website</small></div>
            <button type="button" id="chat-close" aria-label="Đóng chat">×</button>
        </div>
        <div class="chat-messages" id="chat-messages" role="log" aria-live="polite">
            <div class="chat-bubble bot">Xin chào! Bạn muốn hỏi về lịch trình, diễn giả, địa điểm hay cách đăng ký?</div>
        </div>
        <form class="chat-form" id="chat-form">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <label class="visually-hidden" for="chat-question">Câu hỏi</label>
            <input id="chat-question" name="question" type="text" maxlength="800"
                placeholder="Nhập câu hỏi về hội nghị…" required autocomplete="off">
            <button type="submit" aria-label="Gửi câu hỏi">➜</button>
        </form>
    </section>
    <script src="assets/vendor/bootstrap.bundle.min.js">
    </script>
    <script src="assets/app.js"></script>
    <script src="assets/chat.js"></script>
</body>

</html>
