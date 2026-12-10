<?php
require_once __DIR__ . '/../config/app.php';
require_customer();
$u = current_user(); $kh = KhachHang::find((int)$u['kh_id']);
$items = GioHang::items((int)$u['kh_id']);
if (!$items) { flash('warning', 'Giỏ hàng đang trống.'); redirect('pages/sanpham.php'); }
$error = null;
if (is_post()) { csrf_check(); $error = DonHangController::checkout($u); }
$sub = GioHang::subtotal($items); $ship = GioHang::shipping($sub);
$v = fn($k, $d = '') => is_post() ? post($k) : $d;
$pageTitle = 'Thanh toán';
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Đồng bộ bảng màu với trang giỏ hàng */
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
  }

  .tz-wrapper {
    background-color: var(--tz-paper);
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
    color: var(--tz-ink);
    min-height: 100vh;
    padding-bottom: 3rem;
  }

  /* Card Style */
  .tz-card { 
    border: 1px solid var(--tz-line); 
    border-radius: 14px; 
    background: #fff; 
    box-shadow: 0 1px 3px rgba(0,0,0,0.02); 
    overflow: hidden; 
    margin-bottom: 1.5rem;
  }
  .tz-card-header { 
    background: linear-gradient(180deg, #fff, var(--tz-paper)); 
    border-bottom: 1px solid var(--tz-line); 
    padding: 1rem 1.25rem; 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
  }
  .tz-card-header h2 { 
    font-size: 1.1rem; 
    font-weight: 700; 
    margin: 0; 
    display: flex; 
    align-items: center; 
    gap: 0.5rem; 
    color: var(--tz-black); 
  }
  .tz-card-body { padding: 1.25rem; }

  /* Form Controls */
  .form-label { font-weight: 600; font-size: 0.9rem; color: var(--tz-ink); margin-bottom: 0.5rem; }
  .form-control {
    border: 1px solid var(--tz-line);
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s;
  }
  .form-control:focus {
    border-color: var(--tz-sea);
    box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1);
  }
  
  /* Radio Payment Methods */
  .tz-payment-option {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    border: 1px solid var(--tz-line);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    margin-bottom: 0.75rem;
  }
  .tz-payment-option:hover {
    border-color: var(--tz-sea-line);
    background-color: var(--tz-paper);
  }
  .tz-payment-option.active {
    border-color: var(--tz-sea);
    background-color: var(--tz-sea-soft);
  }
  .tz-payment-option input[type="radio"] {
    margin-top: 0.25rem;
    accent-color: var(--tz-sea);
    width: 1.1rem;
    height: 1.1rem;
    cursor: pointer;
  }
  .tz-payment-option .info {
    flex: 1;
  }
  .tz-payment-option .title {
    font-weight: 600;
    color: var(--tz-black);
    margin-bottom: 0.25rem;
    display: block;
  }
  .tz-payment-option .desc {
    font-size: 0.85rem;
    color: var(--tz-slate);
    line-height: 1.4;
  }

  /* Order Summary Items */
  .tz-order-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    font-size: 0.9rem;
    padding: 0.5rem 0;
    border-bottom: 1px dashed var(--tz-line);
  }
  .tz-order-item:last-child { border-bottom: 0; }
  .tz-order-item .name {
    color: var(--tz-ink);
    flex: 1;
    padding-right: 1rem;
  }
  .tz-order-item .qty {
    font-weight: 600;
    color: var(--tz-sea);
    white-space: nowrap;
    margin-right: 1rem;
  }
  .tz-order-item .price {
    font-family: monospace;
    font-weight: 600;
    color: var(--tz-black);
    white-space: nowrap;
  }

  /* Buttons */
  .tz-btn-primary { 
    background-color: var(--tz-sea); 
    color: white; 
    border: 1px solid var(--tz-sea); 
    font-weight: 600; 
    border-radius: 8px; 
    transition: all 0.2s; 
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
  }
  .tz-btn-primary:hover, .tz-btn-primary:focus { 
    background-color: var(--tz-sea-dark); 
    border-color: var(--tz-sea-dark); 
    color: white; 
  }

  /* Summary Sticky */
  .tz-summary { position: sticky; top: 90px; }
  .tz-summary-total { 
    font-size: 1.5rem; 
    font-weight: 700; 
    color: var(--tz-sea); 
    font-family: "Space Grotesk", sans-serif; 
  }

  /* Utilities */
  .text-tz-black { color: var(--tz-black) !important; }
  .text-tz-sea { color: var(--tz-sea) !important; }
  .text-tz-danger { color: var(--tz-danger) !important; }
  .text-tz-success { color: var(--tz-success) !important; }
  .bg-tz-paper { background-color: var(--tz-paper) !important; }
</style>

<div class="tz-wrapper">
  <!-- Breadcrumb -->
  <div class="bg-white border-bottom">
    <div class="container py-3 d-flex justify-content-between align-items-center" style="font-size: 0.9rem;">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= url() ?>" class="text-decoration-none text-tz-slate"><i class="bi bi-arrow-left me-1"></i>Trang chủ</a></li>
          <li class="breadcrumb-item"><a href="<?= url('pages/giohang.php') ?>" class="text-decoration-none text-tz-slate">Giỏ hàng</a></li>
          <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
        </ol>
      </nav>
      <span class="text-muted"><i class="bi bi-shield-lock-fill me-1"></i>Thanh toán an toàn</span>
    </div>
  </div>

  <div class="container mt-4">
    <div class="mb-4">
      <h1 class="fw-bold mb-1" style="font-family: 'Space Grotesk', sans-serif;">Thanh toán đơn hàng</h1>
      <p class="text-muted mb-0">Vui lòng kiểm tra kỹ thông tin giao hàng và phương thức thanh toán.</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger d-flex gap-2 align-items-center mb-4" style="border-radius: 10px;">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= e($error) ?></div>
      </div>
    <?php endif; ?>

    <form method="post" class="row g-4">
      <?= csrf_field() ?>
      
      <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG & THANH TOÁN -->
      <div class="col-lg-7">
        <!-- Card 1: Thông tin giao hàng -->
        <div class="tz-card">
          <div class="tz-card-header">
            <h2><i class="bi bi-geo-alt-fill text-tz-sea"></i> Thông tin giao hàng</h2>
          </div>
          <div class="tz-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Họ tên người nhận</label>
                <input class="form-control" name="ten" value="<?= e($v('ten', $kh['HoTen'])) ?>" required placeholder="VD: Nguyễn Văn A">
              </div>
              <div class="col-md-6">
                <label class="form-label">Số điện thoại</label>
                <input class="form-control" name="sdt" maxlength="11" value="<?= e($v('sdt', $kh['SoDienThoai'] ?? '')) ?>" required placeholder="VD: 0901234567">
              </div>
              <div class="col-12">
                <label class="form-label">Địa chỉ giao hàng</label>
                <input class="form-control" name="diachi" value="<?= e($v('diachi', $kh['DiaChi'] ?? '')) ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required>
              </div>
              <div class="col-12">
                <label class="form-label">Ghi chú (không bắt buộc)</label>
                <textarea class="form-control" name="ghichu" rows="2" placeholder="VD: Giao ngoài giờ hành chính..."><?= e($v('ghichu')) ?></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2: Phương thức thanh toán -->
        <div class="tz-card">
          <div class="tz-card-header">
            <h2><i class="bi bi-wallet2 text-tz-sea"></i> Phương thức thanh toán</h2>
          </div>
          <div class="tz-card-body">
            
            <label class="tz-payment-option" id="opt-cod">
              <input type="radio" name="phuongthuc" value="COD" <?= $v('phuongthuc', 'COD') === 'COD' ? 'checked' : '' ?> onchange="togglePayment()">
              <div class="info">
                <span class="title">Thanh toán khi nhận hàng (COD)</span>
                <span class="desc">Bạn chỉ cần thanh toán bằng tiền mặt khi shipper giao hàng tận nơi.</span>
              </div>
            </label>

            <label class="tz-payment-option" id="opt-ck">
              <input type="radio" name="phuongthuc" value="CHUYEN_KHOAN" <?= $v('phuongthuc') === 'CHUYEN_KHOAN' ? 'checked' : '' ?> onchange="togglePayment()">
              <div class="info">
                <span class="title">Chuyển khoản ngân hàng</span>
                <span class="desc">
                  <?= e(BANK_INFO) ?>. <br>
                  <span class="text-tz-danger fw-semibold"><i class="bi bi-info-circle"></i> Nội dung chuyển khoản: Mã đơn hàng (hiển thị sau khi đặt).</span>
                </span>
              </div>
            </label>

          </div>
        </div>
      </div>

      <!-- CỘT PHẢI: TÓM TẮT ĐƠN HÀNG -->
      <div class="col-lg-5">
        <div class="tz-summary">
          <div class="tz-card">
            <div class="tz-card-header">
              <h2><i class="bi bi-receipt text-tz-sea"></i> Đơn hàng của bạn (<?= count($items) ?>)</h2>
            </div>
            
            <div class="tz-card-body">
              <!-- Danh sách sản phẩm -->
              <div class="mb-3">
                <?php foreach ($items as $i): ?>
                  <div class="tz-order-item">
                    <div class="name">
                      <?= e($i['TenSanPham']) ?>
                    </div>
                    <div class="qty">×<?= $i['SoLuong'] ?></div>
                    <div class="price"><?= money($i['GiaBan'] * $i['SoLuong']) ?></div>
                  </div>
                <?php endforeach; ?>
              </div>

              <!-- Tính tiền -->
              <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.95rem;">
                <span class="text-muted">Tạm tính</span>
                <span class="fw-semibold" style="font-family: monospace;"><?= money($sub) ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-3" style="font-size: 0.95rem;">
                <span class="text-muted">Phí vận chuyển</span>
                <span class="fw-semibold <?= $ship ? '' : 'text-tz-success' ?>" style="font-family: monospace;">
                  <?= $ship ? money($ship) : 'Miễn phí' ?>
                </span>
              </div>

              <hr class="my-3 text-muted">

              <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold text-tz-black fs-6">Tổng thanh toán</span>
                <span class="tz-summary-total"><?= money($sub + $ship) ?></span>
              </div>

              <!-- Nút Đặt hàng -->
              <button type="submit" class="btn tz-btn-primary w-100 mb-3">
                <i class="bi bi-bag-check me-2"></i> Xác nhận Đặt hàng
              </button>
              
              <a class="btn btn-link w-100 text-decoration-none text-muted" href="<?= url('pages/giohang.php') ?>">
                <i class="bi bi-arrow-left me-1"></i> Quay lại giỏ hàng
              </a>

              <div class="text-center text-muted mt-3" style="font-size: 0.8rem;">
                <i class="bi bi-lock-fill me-1"></i> Giao dịch được mã hóa & bảo mật
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  // Hiệu ứng highlight phương thức thanh toán được chọn
  function togglePayment() {
    document.querySelectorAll('.tz-payment-option').forEach(opt => {
      const radio = opt.querySelector('input[type="radio"]');
      if (radio.checked) {
        opt.classList.add('active');
      } else {
        opt.classList.remove('active');
      }
    });
  }
  // Chạy lần đầu khi tải trang
  document.addEventListener('DOMContentLoaded', togglePayment);
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>