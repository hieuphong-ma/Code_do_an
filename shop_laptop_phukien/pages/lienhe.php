<?php
require_once __DIR__ . '/../config/app.php';
$sent = false; $error = null;
if (is_post()) {
    csrf_check();
    if (mb_strlen(post('ten')) < 2 || !filter_var(post('email'), FILTER_VALIDATE_EMAIL) || mb_strlen(post('noidung')) < 10) {
        $error = 'Vui lòng nhập đủ họ tên (tối thiểu 2 ký tự), email hợp lệ và nội dung tối thiểu 10 ký tự.';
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
    --tz-success: #059669;
    --tz-success-soft: #D1FAE5;
  }

  .tz-contact-wrapper {
    background-color: var(--tz-paper) !important;
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif !important;
    min-height: 100vh;
    padding-bottom: 4rem;
  }

  /* Page Header */
  .tz-header-section {
    background: linear-gradient(180deg, #b6d2f8 0%, #5798f9 100%) !important;
    border-bottom: 1px solid var(--tz-sea-line) !important;
    padding: 3.5rem 0 4rem !important;
    text-align: center;
  }
  .tz-header-section h1 {
    font-family: "Space Grotesk", sans-serif !important;
    font-weight: 700 !important;
    font-size: 2.75rem !important;
    color: var(--tz-black) !important;
    letter-spacing: -1px !important;
    margin-bottom: 1rem !important;
  }
  .tz-header-section p {
    font-size: 1.1rem !important;
    color: var(--tz-slate) !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    line-height: 1.6 !important;
  }

  /* Card Style */
  .tz-card {
    background: #FFFFFF !important;
    border: 1px solid var(--tz-line) !important;
    border-radius: 16px !important;
    box-shadow: 0 8px 24px -10px rgba(10, 102, 194, 0.1) !important;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .tz-card-header {
    padding: 1.5rem 1.75rem !important;
    border-bottom: 1px solid var(--tz-line) !important;
    background: #FFFFFF !important;
  }
  .tz-card-header h2 {
    font-family: "Space Grotesk", sans-serif !important;
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: var(--tz-black) !important;
    margin: 0 !important;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .tz-card-body {
    padding: 1.75rem !important;
    flex: 1;
  }

  /* Form Controls */
  .form-label {
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    color: var(--tz-ink) !important;
    margin-bottom: 0.5rem !important;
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

  /* Button */
  .tz-btn-primary {
    background-color: var(--tz-sea) !important;
    color: white !important;
    border: 1px solid var(--tz-sea) !important;
    font-weight: 600 !important;
    border-radius: 10px !important;
    padding: 0.75rem 1.5rem !important;
    transition: all 0.2s !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
  }
  .tz-btn-primary:hover {
    background-color: var(--tz-sea-dark) !important;
    border-color: var(--tz-sea-dark) !important;
    transform: translateY(-1px);
  }

  /* Contact Info Items */
  .tz-info-item {
    display: flex !important;
    gap: 1rem !important;
    padding: 1.25rem 0 !important;
    border-bottom: 1px solid var(--tz-line) !important;
  }
  .tz-info-item:last-child {
    border-bottom: 0 !important;
    padding-bottom: 0 !important;
  }
  .tz-info-item .icon-box {
    width: 48px !important;
    height: 48px !important;
    border-radius: 12px !important;
    background: var(--tz-sea-soft) !important;
    color: var(--tz-sea) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1.25rem !important;
    flex-shrink: 0 !important;
  }
  .tz-info-item .content {
    flex: 1;
  }
  .tz-info-item .title {
    font-size: 0.85rem !important;
    font-weight: 600 !important;
    color: var(--tz-mute) !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    margin-bottom: 0.25rem !important;
  }
  .tz-info-item .value {
    font-size: 1rem !important;
    font-weight: 600 !important;
    color: var(--tz-black) !important;
    line-height: 1.5 !important;
  }

  /* Alerts */
  .tz-alert {
    border: 1px solid transparent !important;
    border-radius: 10px !important;
    padding: 1rem 1.25rem !important;
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.75rem !important;
    margin-bottom: 1.5rem !important;
    font-size: 0.95rem !important;
  }
  .tz-alert-success {
    background: var(--tz-success-soft) !important;
    color: #065F46 !important;
    border-color: #A7F3D0 !important;
  }
  .tz-alert-danger {
    background: var(--tz-danger-soft) !important;
    color: #7F1D1D !important;
    border-color: #FECACA !important;
  }

  /* Map */
  .tz-map {
    border-radius: 12px !important;
    overflow: hidden !important;
    border: 1px solid var(--tz-line) !important;
    height: 220px;
    margin-top: 1.5rem;
  }
  .tz-map iframe {
    width: 100% !important;
    height: 100% !important;
    border: 0 !important;
  }
</style>

<div class="tz-contact-wrapper">
  
  <!-- Page Header -->
  <div class="tz-header-section">
    <div class="container" style=" border-radius: 20px; padding: 30px;">
      <h1>Liên hệ với chúng tôi</h1>
      <p>Bạn cần tư vấn cấu hình laptop hay có thắc mắc về đơn hàng? Hãy để lại thông tin, TECHZONE sẽ phản hồi ngay.</p>
    </div>
  </div>

  <!-- Nội dung chính -->
  <div class="container" style="margin-top: -2rem; position: relative; z-index: 10;border-radius: 20px; ">
    
    <!-- Hiển thị thông báo -->
    <?php if ($sent): ?>
      <div class="tz-alert tz-alert-success mx-auto" style="max-width: 900px; padding: 20px;">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>Cảm ơn bạn! Tin nhắn đã được ghi nhận. Chúng tôi sẽ phản hồi trong vòng 24 giờ.</div>
      </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
      <div class="tz-alert tz-alert-danger mx-auto" style="max-width: 900px;padding: 20px;">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= e($error) ?></div>
      </div>
    <?php endif; ?>

    <div class="row g-4">
      
      <!-- CỘT TRÁI: FORM LIÊN HỆ -->
      <div class="col-lg-7">
        <div class="tz-card">
          <div class="tz-card-header">
            <h2><i class="bi bi-chat-dots-fill" style="color: var(--tz-sea);"></i> Gửi tin nhắn cho chúng tôi</h2>
          </div>
          <div class="tz-card-body">
            <form method="post">
              <?= csrf_field() ?>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="ten" placeholder="VD: Nguyễn Văn A" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Địa chỉ Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" name="email" placeholder="VD: email@example.com" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Nội dung tin nhắn <span class="text-danger">*</span></label>
                  <textarea class="form-control" name="noidung" rows="6" placeholder="Nhập nội dung bạn cần hỗ trợ (tối thiểu 10 ký tự)..." required></textarea>
                </div>
                <div class="col-12 mt-2">
                  <button type="submit" class="tz-btn-primary w-100 py-3">
                    <i class="bi bi-send-fill"></i> Gửi tin nhắn ngay
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- CỘT PHẢI: THÔNG TIN LIÊN HỆ -->
      <div class="col-lg-5">
        <div class="tz-card">
          <div class="tz-card-header">
            <h2><i class="bi bi-info-circle-fill" style="color: var(--tz-sea);"></i> Thông tin liên hệ</h2>
          </div>
          <div class="tz-card-body">
            
            <!-- Địa chỉ -->
            <div class="tz-info-item">
              <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
              <div class="content">
                <div class="title">Địa chỉ cửa hàng</div>
                <div class="value"><?= SHOP_ADDRESS ?></div>
              </div>
            </div>

            <!-- Hotline -->
            <div class="tz-info-item">
              <div class="icon-box"><i class="bi bi-telephone-fill"></i></div>
              <div class="content">
                <div class="title">Hotline hỗ trợ</div>
                <div class="value">
                  <a href="tel:<?= SHOP_PHONE ?>" class="text-decoration-none" style="color: var(--tz-sea) !important;"><?= SHOP_PHONE ?></a>
                </div>
              </div>
            </div>

            <!-- Email -->
            <div class="tz-info-item">
              <div class="icon-box"><i class="bi bi-envelope-fill"></i></div>
              <div class="content">
                <div class="title">Email</div>
                <div class="value">
                  <a href="mailto:<?= SHOP_EMAIL ?>" class="text-decoration-none" style="color: var(--tz-sea) !important;"><?= SHOP_EMAIL ?></a>
                </div>
              </div>
            </div>

            <!-- Giờ làm việc -->
            <div class="tz-info-item">
              <div class="icon-box"><i class="bi bi-clock-fill"></i></div>
              <div class="content">
                <div class="title">Giờ làm việc</div>
                <div class="value">8:00 – 21:00, tất cả các ngày</div>
              </div>
            </div>

            <!-- Bản đồ Google Maps -->
            <div class="tz-map">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.429826068341!2d106.69285331533424!3d10.779785492321023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f38f9ed887b%3A0x39744ce5bd983b3a!2zMTI4IE5ndXnhu4VuIFRo4buLIE1pbmggS2hhaSwgUGjGsOG7nW5nIDYsIFF14bqtbiAzLCBUaMOgbmggcGjhu5EgSOG7kyBDaMOtIE1pbmgsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1680000000000!5m2!1svi!2s" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>