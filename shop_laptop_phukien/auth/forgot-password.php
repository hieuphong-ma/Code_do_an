<?php
require_once __DIR__ . '/../config/app.php';
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::forgot(); }
$pageTitle = 'Quên mật khẩu';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container"><div class="auth-card box">
  <h1 class="h4 mb-1">Quên mật khẩu</h1>
  <p class="text-muted">Nhập email và số điện thoại đã đăng ký để xác minh danh tính. Tài khoản nhân viên vui lòng liên hệ quản trị viên.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
    <div class="mb-3"><label class="form-label">Số điện thoại</label><input class="form-control" name="sdt" maxlength="11" required></div>
    <button class="btn btn-brand w-100">Tiếp tục</button>
  </form>
  <p class="small mt-3 mb-0"><a href="<?= url('auth/login.php') ?>">Quay lại đăng nhập</a></p>
</div></div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
