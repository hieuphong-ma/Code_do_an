<?php
require_once __DIR__ . '/../config/app.php';
if (current_user()) redirect('index.php');
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::register(); }
$pageTitle = 'Đăng ký';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container"><div class="auth-card box">
  <h1 class="h4 mb-3">Tạo tài khoản khách hàng</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Họ và tên</label><input class="form-control" name="hoten" value="<?= e(post('hoten')) ?>" required></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label">Tên đăng nhập</label><input class="form-control" name="username" value="<?= e(post('username')) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Số điện thoại</label>
  <input class="form-control" name="sdt" id="sdt" inputmode="numeric" maxlength="11"
         pattern="0[0-9]{9,10}" title="Số điện thoại gồm 10 hoặc 11 chữ số và bắt đầu bằng 0"
         value="<?= e(post('sdt')) ?>" required>
 
  <div class="invalid-feedback">Số điện thoại phải gồm 10 hoặc 11 chữ số và bắt đầu bằng 0.</div>
</div>
      </div>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e(post('email')) ?>" required></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label">Mật khẩu</label>
  <input class="form-control" type="password" name="password" minlength="8" required>
  <div class="form-text">Tối thiểu 8 ký tự, có ít nhất 1 ký tự đặc biệt.</div></div>
      <div class="col-md-6"><label class="form-label">Nhập lại mật khẩu</label><input class="form-control" type="password" name="password2" required></div>
    </div>
    <button class="btn btn-brand w-100">Đăng ký</button>
  </form>
  <p class="small mt-3 mb-0">Đã có tài khoản? <a href="<?= url('auth/login.php') ?>">Đăng nhập</a></p>
</div></div>
<script>
(function () {
  const phone = document.getElementById('sdt');
  const re = /^0\d{9,10}$/;
  function check() {
    // Chỉ cho gõ số
    phone.value = phone.value.replace(/\D/g, '');
    const ok = re.test(phone.value);
    phone.classList.toggle('is-invalid', phone.value !== '' && !ok);
    phone.classList.toggle('is-valid', ok);
  }
  phone.addEventListener('input', check);
  phone.addEventListener('blur', check);
  phone.form.addEventListener('submit', function (e) {
    if (!re.test(phone.value)) { e.preventDefault(); phone.classList.add('is-invalid'); phone.focus(); }
  });
})();
</script>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
