<?php
declare(strict_types=1);
// Trang chủ PHP: dữ liệu bánh, thành phần giao diện và kiểm tra biểu mẫu.
function e($value): string { return htmlspecialchars(is_scalar($value) ? (string)$value : '', ENT_QUOTES, 'UTF-8'); }
$cakes = json_decode(file_get_contents(__DIR__ . '/data/cakes.json'), true, 512, JSON_THROW_ON_ERROR);
$feedback = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(is_string($_POST['ten'] ?? null) ? $_POST['ten'] : '');
    $phone = trim(is_string($_POST['dienthoai'] ?? null) ? $_POST['dienthoai'] : '');
    if ($name === '' || !preg_match('/^[+0-9(). \-]{8,20}$/', $phone)) {
        $feedback = 'Vui lòng nhập họ tên và số điện thoại hợp lệ.';
    } else {
        $feedback = 'Thông tin hợp lệ. Đây là bản demo giao diện, yêu cầu chưa được gửi đến tiệm.';
    }
}
?>
<!doctype html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Trang chủ - Hỷ Lâm Môn</title><meta name="description" content="Bánh kem, bánh hỷ Hỷ Lâm Môn. Bản thực hành giao diện trang chủ.">
<link rel="stylesheet" href="./assets/css/animate.min.css">
<link rel="stylesheet" href="./assets/bootstrap/bootstrap.css">
<link rel="stylesheet" href="./assets/css/font-awesome.css">
<link rel="stylesheet" href="./assets/fancybox3/jquery.fancybox.css">
<link rel="stylesheet" href="./assets/fancybox3/jquery.fancybox.style.css">
<link rel="stylesheet" href="./assets/simplyscroll/jquery.simplyscroll.css">
<link rel="stylesheet" href="./assets/simplyscroll/jquery.simplyscroll-style.css">
<link rel="stylesheet" href="./assets/magiczoomplus/magiczoomplus.css">
<link rel="stylesheet" href="./assets/css/social.css">
<link rel="stylesheet" href="./assets/owlcarousel2/owl.carousel.css">
<link rel="stylesheet" href="./assets/owlcarousel2/owl.theme.default.css">
<link rel="stylesheet" href="./assets/css/fonts.css">
<link rel="stylesheet" href="./assets/css/style.css">
<link rel="stylesheet" href="./assets/css/design-system.css">
<link rel="stylesheet" href="./assets/css/cart.css">
<link rel="stylesheet" href="./assets/css/cart-popup.css">
<link rel="stylesheet" href="./assets/css/style_media.css">
<link rel="stylesheet" href="./assets/login/login.css">
<link rel="stylesheet" href="./assets/css/home-occasions.css">
<link rel="stylesheet" href="./assets/css/home-wedding.css">
<link rel="stylesheet" href="./assets/css/home-cakes.css">
<link rel="stylesheet" href="./assets/css/home-process.css">
<link rel="stylesheet" href="./assets/css/home-testimonials.css">
<link rel="stylesheet" href="./assets/css/home-quote.css">
<link rel="stylesheet" href="./assets/css/site-pattern.css">
<link rel="stylesheet" href="./assets/css/product-menu.css">
<link rel="stylesheet" href="./assets/css/tiectra.css">
<link rel="stylesheet" href="assets/css/clone.css"><script src="assets/js/home.js" defer></script></head>
<body id="top"><div id="wrapper"><div class="content1">
<?php require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/hero.php'; ?>
<main class="wrap-home w-clear">
<?php require __DIR__ . '/includes/banh-kem.php'; ?>
<?php require __DIR__ . '/includes/cau-chuyen.php'; ?>
<?php require __DIR__ . '/includes/dip.php'; ?>
<?php require __DIR__ . '/includes/banh-hy.php'; ?>
<?php require __DIR__ . '/includes/quy-trinh.php'; ?>
<?php require __DIR__ . '/includes/cam-nhan.php'; ?>
<?php require __DIR__ . '/includes/tin-tuc.php'; ?>
<?php require __DIR__ . '/includes/tu-van.php'; ?>
</main></div><?php require __DIR__ . '/includes/footer.php'; ?></div>
<dialog id="home-dialog" aria-labelledby="home-dialog-title"><button type="button" class="demo-close" aria-label="Đóng">×</button><div id="home-dialog-content"></div></dialog>
<script type="application/json" id="cake-data"><?= json_encode($cakes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<button type="button" class="clone-top" aria-label="Về đầu trang">↑</button>
</body></html>