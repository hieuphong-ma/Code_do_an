<?php
require_once __DIR__ . '/../config/app.php';
if (current_user()) redirect('index.php');
$error = null;
if (is_post()) { csrf_check(); $error = AuthController::register(); }
$pageTitle = 'Đăng ký';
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
    max-width: 1050px;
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
    flex: 0 0 40%;
    background: linear-gradient(135deg, var(--tz-black) 0%, var(--tz-sea-dark) 100%) !important;
    padding: 3rem;
    color: #FFFFFF !important;
    display: flex;
    flex-direction: column;
    justify-content: center;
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

  /* CỘT PHẢI: FORM ĐĂNG KÝ */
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
    margin-bottom: 1.5rem;
  }

  /* Form Controls */
  .form-label {
    font-weight: 600 !important;
    font-size: 0.85rem !important;
    color: var(--tz-ink) !important;
    margin-bottom: 0.4rem !important;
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
    padding: 0.6rem 1rem !important;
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
  .form-text {
    font-size: 0.75rem !important;
    color: var(--tz-mute) !important;
    margin-top: 0.25rem !important;
  }

  /* Nút Đăng ký */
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
  @media (max-width: 991px) {
    .tz-auth-container {
      flex-direction: column;
    }
    .tz-auth-left {
      padding: 2rem;
      text-align: center;
    }
    .tz-auth-left .perks {
      display: none; /* Ẩn bớt list trên mobile cho gọn */
    }
    .tz-auth-right {
      padding: 2rem;
    }
  }
</style>

<div class="tz-auth-wrapper">
  <div class="tz-auth-container">
    
    <!-- CỘT TRÁI: THÔNG TIN THƯƠNG HIỆU -->
    <div class="tz-auth-left">
      <div class="marketing-text">
        <h2>Bắt đầu hành trình!</h2>
        <p>Tạo tài khoản miễn phí để mua sắm dễ dàng hơn, nhận nhiều ưu đãi và theo dõi đơn hàng của bạn.</p>
        
        <ul class="perks">
          <li><i class="bi bi-check-circle-fill"></i> Thanh toán nhanh, an toàn</li>
          <li><i class="bi bi-check-circle-fill"></i> Nhận thông báo khuyến mãi sớm</li>
          <li><i class="bi bi-check-circle-fill"></i> Lưu thông tin giao hàng tự động</li>
        </ul>
      </div>
    </div>

    <!-- CỘT PHẢI: FORM ĐĂNG KÝ -->
    <div class="tz-auth-right">
      <h1>Tạo tài khoản</h1>
      <p class="subtitle">Điền thông tin bên dưới để đăng ký thành viên mới.</p>
      
      <?php if ($error): ?>
        <div class="tz-alert">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <?= csrf_field() ?>
        
        <!-- Họ và tên -->
        <div class="mb-3">
          <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
            <input class="form-control" name="hoten" value="<?= e(post('hoten')) ?>" placeholder="VD: Nguyễn Văn A" required>
          </div>
        </div>

        <!-- Tên đăng nhập & SĐT -->
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input class="form-control" name="username" value="<?= e(post('username')) ?>" placeholder="VD: nguyenvana" required>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-telephone"></i></span>
              <input class="form-control" name="sdt" id="sdt" inputmode="numeric" maxlength="11" pattern="0[0-9]{9,10}" value="<?= e(post('sdt')) ?>" placeholder="VD: 0901234567" required>
            </div>
          </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input class="form-control" type="email" name="email" value="<?= e(post('email')) ?>" placeholder="VD: email@example.com" required>
          </div>
        </div>

        <!-- Mật khẩu -->
        <div class="row g-2 mb-4">
          <div class="col-md-6">
            <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input class="form-control" type="password" name="password" id="pw1" minlength="8" placeholder="Tối thiểu 8 ký tự" required>
              <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="pw1" style="border-color: var(--tz-line); background: #FCFDFF; color: var(--tz-mute); border-left: 0; border-radius: 0 10px 10px 0;">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div class="form-text">Phải có ít nhất 1 ký tự đặc biệt (@, #, $...).</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nhập lại mật khẩu <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input class="form-control" type="password" name="password2" id="pw2" placeholder="Xác nhận mật khẩu" required>
              <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="pw2" style="border-color: var(--tz-line); background: #FCFDFF; color: var(--tz-mute); border-left: 0; border-radius: 0 10px 10px 0;">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
        </div>
        
        <button type="submit" class="tz-btn-primary w-100 mb-4">
          <i class="bi bi-person-plus-fill me-2"></i> Đăng ký ngay
        </button>
      </form>

      <div class="text-center small mt-2">
        <span class="text-muted">Đã có tài khoản?</span> 
        <a href="<?= url('auth/login.php') ?>" class="tz-link ms-1">Đăng nhập ngay</a>
      </div>
    </div>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // 1. Hiệu ứng ẩn/hiện mật khẩu cho cả 2 ô
    document.querySelectorAll('.toggle-pw').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const input = document.getElementById(targetId);
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
          input.type = 'text';
          icon.classList.remove('bi-eye');
          icon.classList.add('bi-eye-slash');
          this.style.color = 'var(--tz-sea)';
        } else {
          input.type = 'password';
          icon.classList.remove('bi-eye-slash');
          icon.classList.add('bi-eye');
          this.style.color = 'var(--tz-mute)';
        }
      });
    });

    // 2. Validate Số điện thoại (từ code cũ của bạn)
    const phone = document.getElementById('sdt');
    if (phone) {
      const re = /^0\d{9,10}$/;
      function checkPhone() {
        phone.value = phone.value.replace(/\D/g, ''); // Chỉ cho gõ số
        const ok = re.test(phone.value);
        phone.classList.toggle('is-invalid', phone.value !== '' && !ok);
        phone.classList.toggle('is-valid', ok);
      }
      phone.addEventListener('input', checkPhone);
      phone.addEventListener('blur', checkPhone);
      
      phone.form.addEventListener('submit', function (e) {
        if (!re.test(phone.value)) { 
          e.preventDefault(); 
          phone.classList.add('is-invalid'); 
          phone.focus(); 
        }
      });
    }
  });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>