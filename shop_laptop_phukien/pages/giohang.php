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
$pageTitle = 'Giỏ hàng';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <h1 class="h4 mb-3">Giỏ hàng của bạn</h1>
  <?php if (!$items): ?>
    <div class="box text-center py-5"><i class="bi bi-bag fs-1 text-muted"></i><p class="my-2">Giỏ hàng đang trống.</p><a class="btn btn-brand" href="<?= url('pages/sanpham.php') ?>">Tiếp tục mua sắm</a></div>
  <?php else: ?>
  <div class="row g-4">
    <div class="col-lg-8"><div class="box p-0">
      <?php foreach ($items as $i): $bad = $i['TrangThai'] !== 'HIEN' || $i['SoLuongTon'] < $i['SoLuong']; ?>
      <div class="d-flex gap-3 align-items-center p-3 border-bottom flex-wrap">
        <img class="thumb" src="<?= e(product_image($i['HinhAnh'])) ?>" alt="">
        <div class="flex-grow-1" style="min-width:180px">
          <a class="fw-semibold text-dark" href="<?= url('pages/chitietsanpham.php?id=' . $i['MaSanPham']) ?>"><?= e($i['TenSanPham']) ?></a>
          <div class="text-muted small"><?= money($i['GiaBan']) ?></div>
          <?php if ($i['TrangThai'] !== 'HIEN'): ?><div class="text-danger small">Sản phẩm đã ngừng kinh doanh — hãy xóa khỏi giỏ.</div>
          <?php elseif ($bad): ?><div class="text-danger small">Chỉ còn <?= (int)$i['SoLuongTon'] ?> sản phẩm — hãy giảm số lượng.</div><?php endif; ?>
        </div>
        <form method="post" data-autosubmit>
          <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $i['MaSanPham'] ?>">
          <div class="qty-box"><button type="button" data-step="-">−</button><input type="number" name="qty" value="<?= $i['SoLuong'] ?>" min="1" max="<?= max(1, $i['SoLuongTon']) ?>"><button type="button" data-step="+">+</button></div>
        </form>
        <div class="fw-bold text-end" style="min-width:110px"><?= money($i['GiaBan'] * $i['SoLuong']) ?></div>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="id" value="<?= $i['MaSanPham'] ?>">
          <button class="btn btn-sm btn-outline-danger" aria-label="Xóa"><i class="bi bi-trash"></i></button></form>
      </div>
      <?php endforeach; ?>
    </div></div>
    <div class="col-lg-4"><div class="box">
      <h2 class="h6">Tóm tắt đơn hàng</h2>
      <div class="d-flex justify-content-between"><span>Tạm tính</span><span><?= money($sub) ?></span></div>
      <div class="d-flex justify-content-between"><span>Phí vận chuyển</span><span><?= $ship ? money($ship) : 'Miễn phí' ?></span></div>
      <?php if ($ship): ?><div class="small text-muted">Mua thêm <?= money(FREE_SHIP_FROM - $sub) ?> để được miễn phí vận chuyển.</div><?php endif; ?>
      <hr><div class="d-flex justify-content-between fw-bold fs-5"><span>Tổng cộng</span><span class="text-danger"><?= money($sub + $ship) ?></span></div>
      <?php $hasBad = (bool)array_filter($items, fn($i) => $i['TrangThai'] !== 'HIEN' || $i['SoLuongTon'] < $i['SoLuong']); ?>
      <a class="btn btn-brand w-100 mt-3 <?= $hasBad ? 'disabled' : '' ?>" <?= $hasBad ? 'aria-disabled="true" tabindex="-1"' : '' ?> href="<?= url('pages/thanhtoan.php') ?>">Tiến hành thanh toán</a>
      <?php if ($hasBad): ?><div class="small text-danger mt-1">Vui lòng xử lý các sản phẩm được báo đỏ trước khi thanh toán.</div><?php endif; ?>
      <form method="post" class="mt-2" data-confirm="Xóa toàn bộ giỏ hàng?"><?= csrf_field() ?><input type="hidden" name="action" value="clear"><button class="btn btn-link btn-sm text-muted w-100">Xóa giỏ hàng</button></form>
    </div></div>
  </div>
  <?php endif; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
