<?php
require_once __DIR__ . '/../config/app.php';
if (current_user()) redirect(is_staff() ? 'admin/index.php' : 'index.php');
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::login(); }
$pageTitle = 'Đăng nhập';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container"><div class="auth-card box">
  <h1 class="h4 mb-1">Đăng nhập</h1>
  <p class="text-muted">Nhân viên và quản trị viên cũng đăng nhập tại đây.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="login">Tên đăng nhập hoặc email</label>
      <input class="form-control" id="login" name="login" value="<?= e(post('login')) ?>" required autofocus></div>
    <div class="mb-3"><label class="form-label" for="pw">Mật khẩu</label>
      <input class="form-control" type="password" id="pw" name="password" required></div>
    <button class="btn btn-brand w-100">Đăng nhập</button>
  </form>
  <div class="d-flex justify-content-between mt-3 small">
    <a href="<?= url('auth/forgot-password.php') ?>">Quên mật khẩu?</a>
    <a href="<?= url('auth/register.php') ?>">Tạo tài khoản mới</a>
  </div>
</div></div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
