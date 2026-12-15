<?php
require_once __DIR__ . '/../config/app.php';

if (is_post()) {
    csrf_check();
    require_customer();
    $kh = (int)current_user()['kh_id'];
    $act = post('action'); $sp = (int)post('id'); $back = safe_next(post('back')) ?? url('pages/giohang.php');
    if ($act === 'add') {
        $err = GioHang::add($kh, $sp, max(1, (int)post('qty', 1)));
        if ($err) { flash('danger', $err); redirect($back); }
        flash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
        redirect(post('buynow') ? 'pages/giohang.php' : $back);
    } elseif ($act === 'update') {
        if ($err = GioHang::setQty($kh, $sp, (int)post('qty'))) flash('warning', $err);
    } elseif ($act === 'remove') {
        GioHang::remove($kh, $sp);
        flash('success', 'Đã xóa sản phẩm khỏi giỏ.');
    } elseif ($act === 'clear') {
        GioHang::clear($kh);
    }
    redirect('pages/giohang.php');
}

require_customer();
$kh = (int)current_user()['kh_id'];
$items = GioHang::items($kh);
$sub = GioHang::subtotal($items); $ship = GioHang::shipping($sub);
$cartQty = 0; foreach ($items as $i) { $cartQty += (int)$i['SoLuong']; }
$hasBad = (bool)array_filter($items, fn($i) => $i['TrangThai'] !== 'HIEN' || $i['SoLuongTon'] < $i['SoLuong']);
$pageTitle = 'Giỏ hàng';
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Tùy chỉnh màu sắc chủ đạo: Trắng - Xanh biển - Đen */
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

  .tz-wrapper {
    background-color: var(--tz-paper);
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
    color: var(--tz-ink);
    min-height: 100vh;
    padding-bottom: 3rem;
  }

  /* Card Style */
  .tz-card { border: 1px solid var(--tz-line); border-radius: 14px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.02); overflow: hidden; }
  .tz-card-header { background: linear-gradient(180deg, #fff, var(--tz-paper)); border-bottom: 1px solid var(--tz-line); padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; }
  .tz-card-header h2 { font-size: 1.1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 0.5rem; color: var(--tz-black); }
  
  /* Item Style */
  .tz-item { display: flex; align-items: center; gap: 1rem; padding: 1.25rem; border-bottom: 1px solid var(--tz-line); flex-wrap: wrap; }
  .tz-item:last-child { border-bottom: 0; }
  .tz-item:hover { background-color: #fcfdff; }
  .tz-item .thumb { width: 96px; height: 96px; border-radius: 10px; border: 1px solid var(--tz-line); object-fit: cover; flex-shrink: 0; }
  .tz-item .info { flex: 1; min-width: 200px; }
  .tz-item .name { font-size: 1.05rem; font-weight: 600; color: var(--tz-black); text-decoration: none; display: block; margin-bottom: 0.25rem; transition: color 0.2s; }
  .tz-item .name:hover { color: var(--tz-sea); }
  .tz-item .sku { font-family: monospace; font-size: 0.8rem; color: var(--tz-mute); }

  /* Qty Control */
  .tz-qty { display: inline-flex; align-items: center; border: 1px solid var(--tz-line); border-radius: 8px; overflow: hidden; background: #fff; }
  .tz-qty button { border: 0; background: transparent; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--tz-ink); transition: all 0.15s; }
  .tz-qty button:hover { background-color: var(--tz-sea-soft); color: var(--tz-sea); }
  .tz-qty input { width: 44px; height: 36px; border: 0; border-left: 1px solid var(--tz-line); border-right: 1px solid var(--tz-line); text-align: center; font-weight: 700; font-family: monospace; padding: 0; }
  .tz-qty input:focus { outline: none; }

  /* Buttons */
  .tz-btn-primary { background-color: var(--tz-sea); color: white; border: 1px solid var(--tz-sea); font-weight: 600; border-radius: 8px; transition: all 0.2s; }
  .tz-btn-primary:hover, .tz-btn-primary:focus { background-color: var(--tz-sea-dark); border-color: var(--tz-sea-dark); color: white; }
  
  .tz-btn-outline { background-color: transparent; color: var(--tz-slate); border: 1px solid var(--tz-line); border-radius: 8px; transition: all 0.2s; }
  .tz-btn-outline:hover { border-color: var(--tz-sea); color: var(--tz-sea); }

  /* Price Text */
  .tz-price { text-align: right; min-width: 130px; }
  .tz-price .now { font-size: 1.25rem; font-weight: 700; color: var(--tz-sea); font-family: "Space Grotesk", sans-serif; }
  .tz-price .unit { font-size: 0.85rem; color: var(--tz-mute); }

  /* Badges */
  .tz-badge { font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.6rem; border-radius: 99px; display: inline-flex; align-items: center; gap: 0.25rem; }
  .tz-badge-ok { background: var(--tz-success-soft); color: var(--tz-success); }
  .tz-badge-bad { background: var(--tz-danger-soft); color: var(--tz-danger); }
  .tz-badge-off { background: #f1f5f9; color: var(--tz-slate); }

  /* Summary Box */
  .tz-summary { position: sticky; top: 90px; }
  .tz-summary-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem; margin-bottom: 0.75rem; color: var(--tz-slate); }
  .tz-summary-row .val { color: var(--tz-black); font-weight: 600; font-family: monospace; }
  .tz-summary-total { font-size: 1.5rem; font-weight: 700; color: var(--tz-sea); font-family: "Space Grotesk", sans-serif; }
  .tz-hint { background: var(--tz-sea-soft); border: 1px solid var(--tz-sea-line); color: var(--tz-sea-dark); padding: 0.75rem; border-radius: 8px; font-size: 0.85rem; }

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
          <li class="breadcrumb-item active" aria-current="page">Giỏ hàng</li>
        </ol>
      </nav>
      <span class="text-muted"><?= count($items) ?> sản phẩm · <?= $cartQty ?> món</span>
    </div>
  </div>

  <div class="container mt-4">
    <div class="mb-4">
      <h1 class="fw-bold mb-1" style="font-family: 'Space Grotesk', sans-serif;">Giỏ hàng của bạn</h1>
      <p class="text-muted mb-0">Kiểm tra lại sản phẩm, số lượng và tiến hành thanh toán an toàn.</p>
    </div>

    <?php if (function_exists('flash_render')) flash_render(); ?>

    <?php if (!$items): ?>
      <!-- Empty State -->
      <div class="tz-card text-center py-5">
        <div class="py-4">
          <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; border-radius: 50%; background: var(--tz-sea-soft); color: var(--tz-sea);">
            <i class="bi bi-bag" style="font-size: 2.5rem;"></i>
          </div>
          <h3 class="fw-bold text-tz-black">Giỏ hàng đang trống</h3>
          <p class="text-muted mb-4">Bạn chưa có sản phẩm nào trong giỏ. Hãy khám phá các mẫu laptop mới nhất tại TECHZONE.</p>
          <a href="<?= url('pages/sanpham.php') ?>" class="tz-btn-primary btn px-4 py-2">
            <i class="bi bi-arrow-right me-2"></i>Tiếp tục mua sắm
          </a>
        </div>
      </div>
    <?php else: ?>
      
      <div class="row g-4">
        <!-- CỘT TRÁI: DANH SÁCH SẢN PHẨM -->
        <div class="col-lg-8">
          <div class="tz-card mb-4">
            <div class="tz-card-header">
              <h2><i class="bi bi-cart3 text-tz-sea"></i> Sản phẩm trong giỏ (<?= count($items) ?>)</h2>
              <span class="text-muted" style="font-size: 0.85rem;">Tổng <?= $cartQty ?> món</span>
            </div>

            <?php foreach ($items as $i):
              $bad = $i['TrangThai'] !== 'HIEN' || $i['SoLuongTon'] < $i['SoLuong'];
              $off = $i['TrangThai'] !== 'HIEN';
            ?>
            <div class="tz-item">
              <a href="<?= url('pages/chitietsanpham.php?id=' . $i['MaSanPham']) ?>">
                <img src="<?= e(product_image($i['HinhAnh'])) ?>" alt="<?= e($i['TenSanPham']) ?>" class="thumb">
              </a>
              
              <div class="info">
                <a href="<?= url('pages/chitietsanpham.php?id=' . $i['MaSanPham']) ?>" class="name"><?= e($i['TenSanPham']) ?></a>
                <div class="sku mb-2">SKU: SP-<?= (int)$i['MaSanPham'] ?></div>
                <?php if ($off): ?>
                  <span class="tz-badge tz-badge-off"><i class="bi bi-slash-circle"></i> Ngừng kinh doanh</span>
                <?php elseif ($bad): ?>
                  <span class="tz-badge tz-badge-bad"><i class="bi bi-exclamation-circle-fill"></i> Chỉ còn <?= (int)$i['SoLuongTon'] ?> máy</span>
                <?php else: ?>
                  <span class="tz-badge tz-badge-ok"><i class="bi bi-check-circle-fill"></i> Còn hàng</span>
                <?php endif; ?>
              </div>

              <!-- Bộ điều khiển số lượng & Giá -->
              <div class="d-flex align-items-center gap-3 ms-auto">
                <form method="post" data-autosubmit class="m-0">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?= $i['MaSanPham'] ?>">
                  <div class="tz-qty">
                    <button type="button" data-step="-" aria-label="Giảm"><i class="bi bi-dash"></i></button>
                    <input type="number" name="qty" value="<?= (int)$i['SoLuong'] ?>" min="1" max="<?= max(1, (int)$i['SoLuongTon']) ?>">
                    <button type="button" data-step="+" aria-label="Tăng"><i class="bi bi-plus"></i></button>
                  </div>
                </form>

                <div class="tz-price">
                  <div class="now"><?= money($i['GiaBan'] * $i['SoLuong']) ?></div>
                  <div class="unit"><?= money($i['GiaBan']) ?> / máy<?php if (!empty($i['PhanTramGiam'])): ?> <s class="text-muted"><?= money($i['GiaGoc']) ?></s> <span class="text-danger">-<?= GiamGia::fmtPct((float)$i['PhanTramGiam']) ?>%</span><?php endif; ?></div>
                </div>

                <form method="post" onsubmit="return confirm('Xóa sản phẩm khỏi giỏ hàng?');" class="m-0">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="id" value="<?= $i['MaSanPham'] ?>">
                  <button type="submit" class="btn btn-outline-danger border-0 p-2" style="border-radius: 8px;" aria-label="Xóa">
                    <i class="bi bi-trash3"></i>
                  </button>
                </form>
              </div>
            </div>
            <?php endforeach; ?>

            <!-- Footer của Card sản phẩm -->
            <div class="bg-tz-paper border-top p-3 d-flex justify-content-between align-items-center">
              <a href="<?= url('pages/sanpham.php') ?>" class="text-decoration-none fw-semibold text-tz-sea"><i class="bi bi-arrow-left me-1"></i>Tiếp tục mua sắm</a>
              
              <form method="post" onsubmit="return confirm('Xóa toàn bộ giỏ hàng?');" class="m-0">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn btn-link text-muted text-decoration-none p-0 fw-semibold"><i class="bi bi-trash3 me-1"></i>Xóa giỏ hàng</button>
              </form>
            </div>
          </div>

          <!-- Chính sách -->
          <div class="tz-card p-4">
            <div class="d-flex align-items-center gap-2 mb-3 text-tz-black">
              <i class="bi bi-shield-check text-tz-sea fs-5"></i>
              <span>Bảo hành chính hãng, đổi mới 15 ngày nếu lỗi nhà sản xuất</span>
            </div>
            <div class="d-flex align-items-center gap-2 mb-3 text-tz-black">
              <i class="bi bi-truck text-tz-sea fs-5"></i>
              <span>Giao nhanh 2 giờ nội thành TP.HCM, kiểm tra máy trước khi thanh toán</span>
            </div>
            <div class="d-flex align-items-center gap-2 text-tz-black">
              <i class="bi bi-credit-card text-tz-sea fs-5"></i>
              <span>Hỗ trợ trả góp 0% qua thẻ tín dụng</span>
            </div>
          </div>
        </div>

        <!-- CỘT PHẢI: TÓM TẮT ĐƠN HÀNG -->
        <div class="col-lg-4">
          <div class="tz-summary">
            <div class="tz-card">
              <div class="tz-card-header">
                <h2><i class="bi bi-receipt text-tz-sea"></i> Tóm tắt đơn hàng</h2>
              </div>
              
              <div class="p-4">
                <div class="tz-summary-row">
                  <span>Tạm tính (<?= $cartQty ?> món)</span>
                  <span class="val"><?= money($sub) ?></span>
                </div>
                <div class="tz-summary-row">
                  <span>Phí vận chuyển</span>
                  <span class="val <?= $ship ? '' : 'text-tz-success' ?>"><?= $ship ? money($ship) : 'Miễn phí' ?></span>
                </div>

                <?php if ($ship): ?>
                  <div class="tz-hint mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i> Mua thêm <strong><?= money(FREE_SHIP_FROM - $sub) ?></strong> để được <strong>miễn phí vận chuyển</strong>.
                  </div>
                <?php endif; ?>

                <hr class="my-3 text-muted">

                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="fw-bold text-tz-black">Tổng cộng</span>
                  <span class="tz-summary-total"><?= money($sub + $ship) ?></span>
                </div>

                <?php if ($hasBad): ?>
                  <div class="alert alert-danger d-flex gap-2 align-items-start py-2 px-3 mb-3" style="font-size: 0.85rem; border-radius: 8px;">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <span>Vui lòng xử lý các sản phẩm được báo đỏ trước khi thanh toán.</span>
                  </div>
                <?php endif; ?>

                <a href="<?= url('pages/thanhtoan.php') ?>" class="btn tz-btn-primary w-100 py-3 mb-3 fs-6 <?= $hasBad ? 'disabled' : '' ?>" <?= $hasBad ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                  <i class="bi bi-bag-check me-2"></i> Tiến hành thanh toán
                </a>
                
                <div class="text-center text-muted" style="font-size: 0.8rem;">
                  <i class="bi bi-lock-fill me-1"></i> Thanh toán an toàn & bảo mật
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Xử lý nút tăng/giảm số lượng
    document.querySelectorAll('.tz-qty [data-step]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var wrap = btn.closest('.tz-qty');
        var input = wrap.querySelector('input[name="qty"]');
        if (!input) return;
        var v = parseInt(input.value, 10) || 1;
        var min = parseInt(input.min, 10) || 1;
        var max = parseInt(input.max, 10) || 999;
        
        v = btn.dataset.step === '-' ? Math.max(min, v - 1) : Math.min(max, v + 1);
        input.value = v;
        
        var form = btn.closest('form[data-autosubmit]');
        if (form) form.submit();
      });
    });
  });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>