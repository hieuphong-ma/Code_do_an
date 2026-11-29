<?php
require_once __DIR__ . '/../config/app.php';
$sent = false; $error = null;
if (is_post()) {
    csrf_check();
    if (mb_strlen(post('ten')) < 2 || !filter_var(post('email'), FILTER_VALIDATE_EMAIL) || mb_strlen(post('noidung')) < 10) {
        $error = 'Vui lòng nhập đủ họ tên, email hợp lệ và nội dung tối thiểu 10 ký tự.';
    } else {
        // Lưu vào file log (XAMPP không có mail server). Có thể thay bằng PHPMailer khi triển khai thật.
        $dir = ROOT_PATH . '/logs';
        @mkdir($dir, 0775, true);
        @file_put_contents($dir . '/lienhe.log', date('c') . ' | ' . post('ten') . ' | ' . post('email') . ' | ' . str_replace(["\r", "\n"], ' ', post('noidung')) . PHP_EOL, FILE_APPEND);
        $sent = true;
    }
}
$pageTitle = 'Liên hệ';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <div class="row g-4">
    <div class="col-lg-5"><div class="box h-100">
      <h1 class="h4">Liên hệ</h1>
      <ul class="list-unstyled mt-3">
        <li class="mb-2"><i class="bi bi-geo-alt text-primary"></i> <?= SHOP_ADDRESS ?></li>
        <li class="mb-2"><i class="bi bi-telephone text-primary"></i> <?= SHOP_PHONE ?></li>
        <li class="mb-2"><i class="bi bi-envelope text-primary"></i> <?= SHOP_EMAIL ?></li>
        <li><i class="bi bi-clock text-primary"></i> 8:00 – 21:00, tất cả các ngày</li>
      </ul>
    </div></div>
    <div class="col-lg-7"><div class="box">
      <h2 class="h5 mb-3">Gửi tin nhắn cho chúng tôi</h2>
      <?php if ($sent): ?><div class="alert alert-success">Cảm ơn bạn! Chúng tôi sẽ phản hồi trong vòng 24 giờ.</div><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
      <form method="post"><?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Họ tên</label><input class="form-control" name="ten" required></div>
          <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
          <div class="col-12"><label class="form-label">Nội dung</label><textarea class="form-control" name="noidung" rows="4" required></textarea></div>
          <div class="col-12"><button class="btn btn-brand">Gửi tin nhắn</button></div>
        </div>
      </form>
    </div></div>
  </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
