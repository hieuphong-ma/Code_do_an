<?php
require_once __DIR__ . '/../config/app.php';
if (current_user()) redirect(is_staff() ? 'admin/index.php' : 'index.php');
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::login(); }
$pageTitle = 'Đăng nhập';
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Đồng bộ bảng màu */
  :root {
    --tz-black: #0B0F14;
    --tz-ink: #111827;
    --tz-slate: #475569;
    --tz-mute: #94A3B8;
    --tz-line: #E5E9F0;
    --tz-white: #FFFFFF;
    --tz-paper: #F7FAFF;
    --tz-sea: #0A66C2;
    --tz-sea-dark: #084F97;
    --tz-sea-soft: #E6F0FF;
    --tz-sea-line: #BFD7F5;
    --tz-danger: #DC2626;
    --tz-danger-soft: #FEE2E2;
  }

  .tz-auth-wrapper {
    background-color: var(--tz-paper) !important;
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif !important;
    min-height: calc(100vh - 72px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 1rem;
  }

  .tz-auth-container {
    width: 100%;
    max-width: 1000px;
    background: #FFFFFF !important;
    border-radius: 20px !important;
    box-shadow: 0 20px 40px -15px rgba(10, 102, 194, 0.15) !important;
    overflow: hidden;
    display: flex;
    flex-direction: row;
    border: 1px solid var(--tz-line);
  }

  /* CỘT TRÁI: HÌNH NỀN & GIỚI THIỆU */
  .tz-auth-left {
    flex: 1;
    background: linear-gradient(135deg, var(--tz-black) 0%, var(--tz-sea-dark) 100%) !important;
    padding: 3rem;
    color: #FFFFFF !important;
    display: flex;
    flex-direction: column;
    justify-content: center; /* Căn giữa nội dung theo chiều dọc */
    position: relative;
    overflow: hidden;
  }
  .tz-auth-left::before {
    content: '';
    position: absolute;
    top: -30%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(10, 102, 194, 0.4) 0%, transparent 70%);
    border-radius: 50%;
  }
  
  .tz-auth-left h2 {
    font-family: "Space Grotesk", sans-serif;
    font-size: 2.25rem;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 1rem;
    color: #FFFFFF !important;
    position: relative;
    z-index: 1;
  }
  .tz-auth-left p {
    color: #C7D2E0 !important;
    font-size: 1.05rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    position: relative;
    z-index: 1;
  }
  .tz-auth-left .perks {
    list-style: none;
    padding: 0;
    margin: 0;
    position: relative;
    z-index: 1;
  }
  .tz-auth-left .perks li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1rem;
    font-size: 0.95rem;
    color: #E2E8F0 !important;
  }
  .tz-auth-left .perks li i {
    color: #60A5FA !important;
    font-size: 1.25rem;
  }

  /* CỘT PHẢI: FORM ĐĂNG NHẬP */
  .tz-auth-right {
    flex: 1;
    padding: 3rem 3.5rem;
    background: #FFFFFF !important;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .tz-auth-right h1 {
    font-family: "Space Grotesk", sans-serif;
    font-weight: 700;
    font-size: 1.75rem;
    color: var(--tz-black) !important;
    margin-bottom: 0.5rem;
  }
  .tz-auth-right .subtitle {
    color: var(--tz-slate) !important;
    font-size: 0.95rem;
    margin-bottom: 2rem;
  }

  /* Form Controls */
  .form-label {
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    color: var(--tz-ink) !important;
    margin-bottom: 0.5rem !important;
  }
  .input-group-text {
    background: #FCFDFF !important;
    border: 1px solid var(--tz-line) !important;
    border-right: 0 !important;
    color: var(--tz-mute) !important;
    border-radius: 10px 0 0 10px !important;
  }
  .form-control {
    border: 1px solid var(--tz-line) !important;
    border-radius: 10px !important;
    padding: 0.75rem 1rem !important;
    font-size: 0.95rem !important;
    transition: all 0.2s !important;
    background-color: #FCFDFF !important;
  }
  .form-control:focus {
    border-color: var(--tz-sea) !important;
    box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.15) !important;
    background-color: #FFFFFF !important;
  }
  .input-group:focus-within .input-group-text {
    border-color: var(--tz-sea) !important;
    color: var(--tz-sea) !important;
  }
  .input-group .form-control {
    border-left: 0 !important;
    border-radius: 0 10px 10px 0 !important;
  }

  /* Nút Đăng nhập */
  .tz-btn-primary {
    background-color: var(--tz-sea) !important;
    color: white !important;
    border: 1px solid var(--tz-sea) !important;
    font-weight: 600 !important;
    border-radius: 10px !important;
    padding: 0.85rem 1.5rem !important;
    font-size: 1rem !important;
    transition: all 0.2s !important;
  }
  .tz-btn-primary:hover {
    background-color: var(--tz-sea-dark) !important;
    border-color: var(--tz-sea-dark) !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(10, 102, 194, 0.3);
  }

  /* Alert */
  .tz-alert {
    background: var(--tz-danger-soft) !important;
    color: #7F1D1D !important;
    border: 1px solid #FECACA !important;
    border-radius: 10px !important;
    padding: 0.85rem 1rem !important;
    font-size: 0.9rem !important;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 1.5rem;
  }

  /* Links */
  .tz-link {
    color: var(--tz-sea) !important;
    text-decoration: none !important;
    font-weight: 600;
    font-size: 0.9rem;
    transition: color 0.2s;
  }
  .tz-link:hover {
    color: var(--tz-sea-dark) !important;
    text-decoration: underline !important;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .tz-auth-container {
      flex-direction: column;
    }
    .tz-auth-left {
      padding: 2rem;
      text-align: center;
    }
    .tz-auth-left .perks {
      display: none;
    }
    .tz-auth-right {
      padding: 2rem;
    }
  }
</style>

<div class="tz-auth-wrapper">
  <div class="tz-auth-container">
    
    <!-- CỘT TRÁI: THÔNG TIN THƯƠNG HIỆU (Đã bỏ logo) -->
    <div class="tz-auth-left">
      <div class="marketing-text">
        <h2>Chào mừng !</h2>
        <p>Đăng nhập để theo dõi đơn hàng, nhận ưu đãi độc quyền và quản lý tài khoản của bạn một cách dễ dàng.</p>
        
        <ul class="perks">
          <li><i class="bi bi-check-circle-fill"></i> Theo dõi đơn hàng trực tuyến</li>
          <li><i class="bi bi-check-circle-fill"></i> Sản phẩm chính hãng 100%</li>
          <li><i class="bi bi-check-circle-fill"></i> Bảo hành điện tử nhanh chóng</li>
        </ul>
      </div>
    </div>

    <!-- CỘT PHẢI: FORM ĐĂNG NHẬP -->
    <div class="tz-auth-right">
      <h1>Đăng nhập</h1>
      <p class="subtitle">Nhân viên và quản trị viên cũng đăng nhập tại đây.</p>
      
      <?php if ($error): ?>
        <div class="tz-alert">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <?= csrf_field() ?>
        
        <!-- Tên đăng nhập -->
        <div class="mb-3">
          <label class="form-label" for="login">Tên đăng nhập hoặc email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input class="form-control" id="login" name="login" value="<?= e(post('login')) ?>" placeholder="Nhập tên đăng nhập..." required autofocus>
          </div>
        </div>
        
        <!-- Mật khẩu -->
        <div class="mb-4">
          <label class="form-label" for="pw">Mật khẩu</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input class="form-control" type="password" id="pw" name="password" placeholder="Nhập mật khẩu..." required>
            <button type="button" class="btn btn-outline-secondary" id="togglePassword" style="border-color: var(--tz-line); background: #FCFDFF; color: var(--tz-mute); border-left: 0; border-radius: 0 10px 10px 0;">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        
        <button type="submit" class="tz-btn-primary w-100 mb-4">
          <i class="bi bi-box-arrow-in-right me-2"></i> Đăng nhập
        </button>
      </form>

      <div class="d-flex justify-content-between align-items-center small">
        <a href="<?= url('auth/forgot-password.php') ?>" class="tz-link">Quên mật khẩu?</a>
        <span class="text-muted">Chưa có tài khoản? <a href="<?= url('auth/register.php') ?>" class="tz-link ms-1">Đăng ký ngay</a></span>
      </div>
    </div>

  </div>
</div>

<script>
  // Hiệu ứng ẩn/hiện mật khẩu
  document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('pw');

    togglePassword.addEventListener('click', function () {
      // Chuyển đổi type của input
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      
      // Chuyển đổi icon
      const icon = this.querySelector('i');
      if (type === 'text') {
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
        this.style.color = 'var(--tz-sea)';
      } else {
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
        this.style.color = 'var(--tz-mute)';
      }
    });
  });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>