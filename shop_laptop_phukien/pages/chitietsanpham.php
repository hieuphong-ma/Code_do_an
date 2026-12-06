<?php
require_once __DIR__ . '/../config/app.php';
require_once ROOT_PATH . '/includes/product_card.php';
$id = (int)get('id');
$p = SanPham::find($id, true);
if (!$p) { flash('warning', 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.'); redirect('pages/sanpham.php'); }
$u = current_user();

if (is_post() && post('action') === 'review') {
    csrf_check(); require_customer();
    $stars = (int)post('sosao');
    if ($stars < 1 || $stars > 5) flash('danger', 'Vui lòng chọn số sao.');
    elseif (!SanPham::hasPurchased((int)$u['kh_id'], $id)) flash('warning', 'Bạn cần mua và nhận hàng trước khi đánh giá.');
    else { SanPham::saveReview((int)$u['kh_id'], $id, $stars, post('noidung')); flash('success', 'Cảm ơn bạn đã đánh giá!'); }
    redirect('pages/chitietsanpham.php?id=' . $id . '#danhgia');
}

$reviews = SanPham::reviews($id);
$avg = $reviews ? round(array_sum(array_column($reviews, 'SoSao')) / count($reviews), 1) : 0;
$related = SanPham::relatedByPrice((int)$p['MaDanhMuc'], $id, (float)$p['GiaBan'], 0.20, 4);
$canReview = $u && $u['role'] === 'KHACH_HANG' && SanPham::hasPurchased((int)$u['kh_id'], $id);
$pageTitle = $p['TenSanPham'];
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= url() ?>">Trang chủ</a></li>
    <li class="breadcrumb-item"><a href="<?= url('pages/sanpham.php?danhmuc=' . $p['MaDanhMuc']) ?>"><?= e($p['TenDanhMuc']) ?></a></li>
    <li class="breadcrumb-item active"><?= e($p['TenSanPham']) ?></li>
  </ol></nav>

  <div class="row g-4">
    <div class="col-md-5"><div class="box"><img class="img-fluid w-100" style="aspect-ratio:4/3;object-fit:contain" src="<?= e(product_image($p['HinhAnh'])) ?>" alt="<?= e($p['TenSanPham']) ?>"></div></div>
    <div class="col-md-7">
      <h1 class="h3"><?= e($p['TenSanPham']) ?></h1>
      <div class="text-muted small mb-2">SKU: <?= e($p['MaSKU']) ?> · Danh mục: <?= e($p['TenDanhMuc']) ?></div>
      <?php if ($reviews): ?><div class="stars mb-2"><?= str_repeat('★', (int)round($avg)) . str_repeat('☆', 5 - (int)round($avg)) ?> <span class="text-muted small"><?= $avg ?>/5 · <?= count($reviews) ?> đánh giá</span></div><?php endif; ?>
      <div class="price-lg mb-3"><?= money($p['GiaBan']) ?></div>
      
<p class="mb-3">
    <?php if ($p['SoLuongTon'] > 0): ?>
        <span class="badge text-bg-success">Còn hàng</span>
        <span class="text-muted small ms-2">
            Số lượng còn: <strong class="text-success">
                <?= number_format($p['SoLuongTon']) ?>
            </strong> sản phẩm
        </span>
    <?php else: ?>
        <span class="badge text-bg-secondary">Tạm hết hàng</span>
        <span class="text-muted small ms-2">Số lượng còn: 0 sản phẩm</span>
    <?php endif; ?>
</p>

      <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>
      <form method="post" action="<?= url('pages/giohang.php') ?>" class="d-flex flex-wrap gap-2 align-items-center">
        <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
        <div class="qty-box"><button type="button" data-step="-">−</button><input type="number" name="qty" value="1" min="1" max="<?= max(1, $p['SoLuongTon']) ?>"><button type="button" data-step="+">+</button></div>
        <button class="btn btn-brand" <?= $p['SoLuongTon'] < 1 ? 'disabled' : '' ?>><i class="bi bi-bag-plus"></i> Thêm vào giỏ</button>
        <button class="btn btn-outline-brand" name="buynow" value="1" <?= $p['SoLuongTon'] < 1 ? 'disabled' : '' ?>>Mua ngay</button>
      </form>
      <?php endif; ?>
      <ul class="list-unstyled small text-muted mt-3 mb-0">
        <li><i class="bi bi-check2-circle text-success"></i> Hàng chính hãng, nguyên seal</li>
        <li><i class="bi bi-check2-circle text-success"></i> Miễn phí giao hàng từ <?= money(FREE_SHIP_FROM) ?></li>
      </ul>
    </div>
  </div>

  <div class="box mt-4"><h2 class="h5">Mô tả sản phẩm</h2><div class="desc"><?= $p['MoTa'] ? e($p['MoTa']) : 'Đang cập nhật.' ?></div></div>

  <div class="box mt-4" id="danhgia">
    <h2 class="h5">Đánh giá từ khách hàng</h2>
    <?php if ($canReview): ?>
    <form method="post" class="border rounded p-3 mb-3">
      <?= csrf_field() ?><input type="hidden" name="action" value="review">
      <div class="mb-2"><label class="form-label mb-1">Số sao</label>
        <select class="form-select form-select-sm w-auto" name="sosao"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> sao</option><?php endfor; ?></select></div>
      <textarea class="form-control mb-2" name="noidung" rows="2" placeholder="Chia sẻ trải nghiệm của bạn…"></textarea>
      <button class="btn btn-brand btn-sm">Gửi đánh giá</button>
    </form>
    <?php elseif (!$u): ?><p class="small text-muted">Đăng nhập và mua hàng để đánh giá sản phẩm.</p><?php endif; ?>
    <?php foreach ($reviews as $r): ?>
      <div class="border-top py-2"><b><?= e($r['HoTen']) ?></b> <span class="stars small"><?= str_repeat('★', $r['SoSao']) . str_repeat('☆', 5 - $r['SoSao']) ?></span>
        <small class="text-muted ms-1"><?= date('d/m/Y', strtotime($r['NgayDanhGia'])) ?></small>
        <?php if ($r['NoiDung']): ?><div><?= e($r['NoiDung']) ?></div><?php endif; ?></div>
    <?php endforeach; ?>
    <?php if (!$reviews): ?><p class="text-muted mb-0">Chưa có đánh giá nào.</p><?php endif; ?>
  </div>

  <?php if ($related): ?>
  <div class="section-title"><h2>Sản phẩm liên quan</h2></div>
  <div class="row g-3"><?php foreach ($related as $r) product_card($r); ?></div>
  <?php endif; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
