
<?php
/** Thẻ sản phẩm dùng chung: product_card($row) */
function product_card(array $p): void
{
    $stock = (int)($p['SoLuongTon'] ?? 0);
    $out = $stock < 1;
    $u = current_user();
    ?>
    <div class="col-6 col-md-4 col-xl-3">
      <article class="product-card h-100">
        <a href="<?= url('pages/chitietsanpham.php?id=' . $p['MaSanPham']) ?>" class="pc-img">
          <img src="<?= e(product_image($p['HinhAnh'])) ?>"
               alt="<?= e($p['TenSanPham']) ?>" loading="lazy">

          <?php if ($out): ?>
            <span class="pc-flag">Hết hàng</span>
          <?php endif; ?>
        </a>

        <div class="pc-body">
          <div class="pc-cat"><?= e($p['TenDanhMuc'] ?? '') ?></div>

          <h3 class="pc-title">
            <a href="<?= url('pages/chitietsanpham.php?id=' . $p['MaSanPham']) ?>">
              <?= e($p['TenSanPham']) ?>
            </a>
          </h3>

          <?php if (!empty($p['SoDanhGia'])): ?>
            <div class="stars small">
              <?= str_repeat('★', (int)round($p['Sao'])) . str_repeat('☆', 5 - (int)round($p['Sao'])) ?>
              <span class="text-muted">(<?= $p['SoDanhGia'] ?>)</span>
            </div>
          <?php endif; ?>

          <div class="pc-price"><?= money($p['GiaBan']) ?></div>

          <!-- HIỂN THỊ SỐ LƯỢNG TỒN KHO -->
          <div class="small mt-1 mb-2">
            <?php if ($out): ?>
              <span class="text-secondary">
                <i class="bi bi-x-circle"></i> Tạm hết hàng
              </span>
            <?php elseif ($stock <= 5): ?>
              <span class="text-danger fw-semibold">
                <i class="bi bi-exclamation-circle"></i>
                Chỉ còn <?= number_format($stock) ?> sản phẩm
              </span>
            <?php else: ?>
              <span class="text-success">
                <i class="bi bi-check-circle"></i>
                Còn <?= number_format($stock) ?> sản phẩm
              </span>
            <?php endif; ?>
          </div>

          <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>
          <form method="post" action="<?= url('pages/giohang.php') ?>" class="mt-2">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= $p['MaSanPham'] ?>">
            <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">

            <button class="btn btn-brand btn-sm w-100" <?= $out ? 'disabled' : '' ?>>
              <i class="bi bi-bag-plus"></i> Thêm vào giỏ
            </button>
          </form>
          <?php endif; ?>
        </div>
      </article>
    </div>
    <?php
}
