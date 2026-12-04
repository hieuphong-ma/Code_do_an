<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$id = (int)get('id');
$sp = $id ? SanPham::find($id) : null;
if ($id && !$sp) { flash('danger', 'Không tìm thấy sản phẩm.'); redirect('admin/sanpham/index.php'); }
$error = null;
if (is_post()) { csrf_check(); $error = SanPhamController::save($id); }
$cats = DanhMuc::all();
$v = fn($k, $d = '') => is_post() ? post($k) : ($sp[$k] ?? $d);
$adminTitle = $id ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; $active = 'sanpham';
include ROOT_PATH . '/includes/admin_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <?= csrf_field() ?>
  <div class="col-lg-8"><div class="card-box row g-3">
    <div class="col-12"><label class="form-label">Tên sản phẩm</label><input class="form-control" name="TenSanPham" value="<?= e($v('TenSanPham')) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Danh mục</label><select class="form-select" name="MaDanhMuc" required><option value="">— Chọn —</option>
      <?php foreach ($cats as $c): ?>
    <?php $isLaptop = stripos($c['TenDanhMuc'], 'Laptop') === 0; ?>
    <option
        value="<?= $c['MaDanhMuc'] ?>"
        data-laptop="<?= $isLaptop ? '1' : '0' ?>"
        <?= $v('MaDanhMuc') == $c['MaDanhMuc'] ? 'selected' : '' ?>
    >
        <?= e($c['TenDanhMuc']) ?>
    </option>
<?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label">Mã SKU</label><input class="form-control text-uppercase" name="MaSKU" value="<?= e($v('MaSKU')) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Giá nhập (₫)</label><input class="form-control" type="number" min="0" step="1000" name="GiaNhap" value="<?= e($v('GiaNhap', 0)) ?>"></div>
    <div class="col-md-4"><label class="form-label">Giá bán (₫)</label><input class="form-control" type="number" min="1" step="1000" name="GiaBan" value="<?= e($v('GiaBan')) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Tồn kho</label>
      <?php if ($id): ?><input class="form-control" value="<?= (int)$sp['SoLuongTon'] ?>" disabled><div class="form-text">Thay đổi tồn kho qua phiếu nhập/xuất.</div>
      <?php else: ?><input class="form-control" type="number" min="0" name="SoLuongTon" value="<?= e($v('SoLuongTon', 0)) ?>"><?php endif; ?></div>
   
<!-- Cấu hình laptop: chỉ hiển thị khi chọn danh mục Laptop -->
<div id="laptopConfig" class="col-12" style="display:none;">
    <div class="border rounded p-3 bg-light">
        <h6 class="mb-3 fw-bold">Cấu hình laptop</h6>

        <div class="row g-3">
            <!-- RAM -->
            <div class="col-md-4">
                <label class="form-label">RAM</label>
                <select class="form-select" name="RAM">
                    <option value="">-- Chọn RAM --</option>
                    <?php foreach (['8GB', '16GB', '32GB', '64GB'] as $ram): ?>
                        <option value="<?= $ram ?>"
                            <?= $v('RAM') === $ram ? 'selected' : '' ?>>
                            <?= $ram ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- VGA -->
            <div class="col-md-4">
                <label class="form-label">Card đồ họa (VGA)</label>
                <select class="form-select" name="VGA">
                    <option value="">-- Chọn VGA --</option>
                    <?php foreach ([
                        'Onboard',
                        'RTX 3050',
                        'RTX 4050',
                        'RTX 4060',
                        'RTX 4070',
                        'RTX 4080',
                        'RTX 4090'
                    ] as $vga): ?>
                        <option value="<?= $vga ?>"
                            <?= $v('VGA') === $vga ? 'selected' : '' ?>>
                            <?= $vga ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- SSD -->
            <div class="col-md-4">
                <label class="form-label">Ổ cứng SSD</label>
                <select class="form-select" name="SSD">
                    <option value="">-- Chọn SSD --</option>
                    <?php foreach (['256GB', '512GB', '1TB', '2TB'] as $ssd): ?>
                        <option value="<?= $ssd ?>"
                            <?= $v('SSD') === $ssd ? 'selected' : '' ?>>
                            <?= $ssd ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

        <div class="col-12"><label class="form-label">Mô tả</label><textarea class="form-control" name="MoTa" rows="7" placeholder="Cấu hình, tính năng, bảo hành…"><?= e($v('MoTa')) ?></textarea></div>
  </div></div>
  <div class="col-lg-4"><div class="card-box">
    <label class="form-label">Hình ảnh</label>
    <img id="pv" class="img-fluid rounded border mb-2 w-100" style="aspect-ratio:4/3;object-fit:contain;background:#eef1f6" src="<?= e(product_image($sp['HinhAnh'] ?? null)) ?>" alt="">
    <input class="form-control mb-3" type="file" name="HinhAnh" accept="image/*" data-preview="#pv">
    <label class="form-label">Trạng thái</label>
    <select class="form-select mb-3" name="TrangThai"><option value="HIEN" <?= $v('TrangThai', 'HIEN') === 'HIEN' ? 'selected' : '' ?>>Hiển thị trên website</option><option value="AN" <?= $v('TrangThai') === 'AN' ? 'selected' : '' ?>>Ẩn khỏi website</option></select>
    <button class="btn btn-brand w-100">Lưu sản phẩm</button>
    <a class="btn btn-link w-100" href="index.php">Hủy</a>
  </div></div>
  
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.querySelector('select[name="MaDanhMuc"]');
    const laptopConfig = document.getElementById('laptopConfig');

    function toggleLaptopConfig() {
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const isLaptop = selectedOption &&
            selectedOption.dataset.laptop === '1';

        laptopConfig.style.display = isLaptop ? 'block' : 'none';
    }

    categorySelect.addEventListener('change', toggleLaptopConfig);
    toggleLaptopConfig();
});
</script>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
