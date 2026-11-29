<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/includes/product_card.php';
$pageTitle = 'Laptop & phụ kiện chính hãng';
$new = SanPham::search(['visible' => true, 'sort' => 'moi'], 1, 8)['rows'];
$best = SanPham::bestSellers(4);
$cats = DanhMuc::all(true);
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <section class="hero">
    <div class="hero-inner">
      <h1>Laptop chuẩn cấu hình, phụ kiện đúng nhu cầu.</h1>
      <p>Hàng chính hãng, bảo hành rõ ràng, giá niêm yết minh bạch. Đặt hôm nay, nhận hàng trong 1–3 ngày.</p>
      <a class="btn btn-brand btn-lg" href="<?= url('pages/sanpham.php') ?>">Xem sản phẩm</a>
    </div>
    <div class="hero-art" aria-hidden="true">
      <svg viewBox="0 0 520 340" fill="none"><rect x="90" y="40" width="340" height="215" rx="16" fill="#16294a" stroke="#1e6bff" stroke-width="4"/><rect x="110" y="60" width="300" height="175" rx="6" fill="#0b1426"/><path d="M135 205l45-60 38 38 35-52 60 74" stroke="#1e6bff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="355" cy="105" r="14" fill="#ff6a00"/><path d="M40 275h440l-26 28H66z" fill="#1e6bff" opacity=".85"/></svg>
    </div>
  </section>

  <div class="perks mt-4">
    <div class="perk"><i class="bi bi-patch-check"></i><div><b>Chính hãng 100%</b><span>Hóa đơn VAT đầy đủ</span></div></div>
    <div class="perk"><i class="bi bi-truck"></i><div><b>Giao nhanh toàn quốc</b><span>Miễn phí từ <?= money(FREE_SHIP_FROM) ?></span></div></div>
    <div class="perk"><i class="bi bi-shield-check"></i><div><b>Bảo hành tận nơi</b><span>Đổi mới trong 7 ngày lỗi NSX</span></div></div>
    <div class="perk"><i class="bi bi-headset"></i><div><b>Hỗ trợ <?= SHOP_PHONE ?></b><span>8:00 – 21:00 mỗi ngày</span></div></div>
  </div>

  <div class="section-title"><h2>Danh mục sản phẩm</h2></div>
  <div class="row g-3">
    <?php foreach ($cats as $c): ?>
      <div class="col-6 col-md-4 col-lg-2"><a class="cat-tile" href="<?= url('pages/sanpham.php?danhmuc=' . $c['MaDanhMuc']) ?>"><b><?= e($c['TenDanhMuc']) ?></b><small><?= $c['SoSP'] ?> sản phẩm</small></a></div>
    <?php endforeach; ?>
  </div>

  <div class="section-title"><h2>Sản phẩm mới</h2><a href="<?= url('pages/sanpham.php?sort=moi') ?>">Xem tất cả</a></div>
  <div class="row g-3"><?php foreach ($new as $p) product_card($p); ?></div>
  <?php if (!$new): ?><div class="box text-center text-muted">Chưa có sản phẩm nào. Hãy chạy <code>install.php</code> để nạp dữ liệu mẫu.</div><?php endif; ?>

  <?php if ($best): ?>
  <div class="section-title"><h2>Bán chạy</h2></div>
  <div class="row g-3"><?php foreach ($best as $p) product_card($p); ?></div>
  <?php endif; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
