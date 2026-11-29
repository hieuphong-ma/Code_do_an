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
<div class="container">
  <h1 class="h4 mb-3">Thanh toán</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="row g-4">
    <?= csrf_field() ?>
    <div class="col-lg-7">
      <div class="box mb-3">
        <h2 class="h6 mb-3">Thông tin giao hàng</h2>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Họ tên người nhận</label><input class="form-control" name="ten" value="<?= e($v('ten', $kh['HoTen'])) ?>" required></div>
          <div class="col-md-6"><label class="form-label">Số điện thoại</label><input class="form-control" name="sdt" maxlength="10" value="<?= e($v('sdt', $kh['SoDienThoai'] ?? '')) ?>" required></div>
          <div class="col-12"><label class="form-label">Địa chỉ giao hàng</label><input class="form-control" name="diachi" value="<?= e($v('diachi', $kh['DiaChi'] ?? '')) ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required></div>
          <div class="col-12"><label class="form-label">Ghi chú (không bắt buộc)</label><textarea class="form-control" name="ghichu" rows="2"><?= e($v('ghichu')) ?></textarea></div>
        </div>
      </div>
      <div class="box">
        <h2 class="h6 mb-3">Phương thức thanh toán</h2>
        <div class="form-check mb-2"><input class="form-check-input" type="radio" name="phuongthuc" id="cod" value="COD" <?= $v('phuongthuc', 'COD') === 'COD' ? 'checked' : '' ?>><label class="form-check-label" for="cod">Thanh toán khi nhận hàng (COD)</label></div>
        <div class="form-check"><input class="form-check-input" type="radio" name="phuongthuc" id="ck" value="CHUYEN_KHOAN" <?= $v('phuongthuc') === 'CHUYEN_KHOAN' ? 'checked' : '' ?>><label class="form-check-label" for="ck">Chuyển khoản ngân hàng</label>
          <div class="small text-muted"><?= e(BANK_INFO) ?>. Nội dung: mã đơn hàng (hiển thị sau khi đặt).</div></div>
      </div>
    </div>
    <div class="col-lg-5"><div class="box">
      <h2 class="h6">Đơn hàng (<?= count($items) ?> sản phẩm)</h2>
      <?php foreach ($items as $i): ?>
        <div class="d-flex justify-content-between small py-1"><span><?= e($i['TenSanPham']) ?> × <?= $i['SoLuong'] ?></span><span><?= money($i['GiaBan'] * $i['SoLuong']) ?></span></div>
      <?php endforeach; ?>
      <hr>
      <div class="d-flex justify-content-between"><span>Tạm tính</span><span><?= money($sub) ?></span></div>
      <div class="d-flex justify-content-between"><span>Phí vận chuyển</span><span><?= $ship ? money($ship) : 'Miễn phí' ?></span></div>
      <hr><div class="d-flex justify-content-between fw-bold fs-5"><span>Tổng thanh toán</span><span class="text-danger"><?= money($sub + $ship) ?></span></div>
      <button class="btn btn-brand w-100 mt-3">Đặt hàng</button>
      <a class="btn btn-link w-100" href="<?= url('pages/giohang.php') ?>">Quay lại giỏ hàng</a>
    </div></div>
  </form>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
