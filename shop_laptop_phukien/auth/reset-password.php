<?php
require_once __DIR__ . '/../config/app.php';
if (empty($_SESSION['reset_uid']) || ($_SESSION['reset_exp'] ?? 0) < time()) {
    flash('warning', 'Phiên đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
    redirect('auth/forgot-password.php');
}
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::reset(); }
$pageTitle = 'Đặt lại mật khẩu';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container"><div class="auth-card box">
  <h1 class="h4 mb-3">Đặt mật khẩu mới</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Mật khẩu mới</label><input class="form-control" type="password" name="password" minlength="8" required></div>
    <div class="mb-3"><label class="form-label">Nhập lại mật khẩu</label><input class="form-control" type="password" name="password2" required></div>
    <button class="btn btn-brand w-100">Lưu mật khẩu</button>
  </form>
</div></div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
