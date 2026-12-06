<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();

// Chỉ ADMIN được thực hiện thao tác POST (ẩn/hiện sản phẩm)
if (is_post()) {
    require_admin();
}

SanPhamController::handleList();

$isAdmin = current_user()['role'] === 'QUAN_TRI';
$f = ['q' => get('q'), 'danhmuc' => (int)get('danhmuc'), 'status' => get('status'), 'stock' => get('stock'), 'sort' => get('sort', 'moi')];
$res = SanPham::search($f, max(1, (int)get('page', 1)), 15);
$cats = DanhMuc::all();
$keep = array_filter($f, fn($v) => $v !== '' && $v !== 0);
$adminTitle = 'Quản lý sản phẩm'; $active = 'sanpham';
include ROOT_PATH . '/includes/admin_header.php';
?>
<form class="card-box mb-3 row g-2 align-items-end" method="get">
  <div class="col-md-3"><input class="form-control" name="q" placeholder="Tìm tên hoặc SKU" value="<?= e($f['q']) ?>"></div>
  <div class="col-md-2"><select class="form-select" name="danhmuc"><option value="">Mọi danh mục</option><?php foreach ($cats as $c): ?><option value="<?= $c['MaDanhMuc'] ?>" <?= $f['danhmuc'] == $c['MaDanhMuc'] ? 'selected' : '' ?>><?= e($c['TenDanhMuc']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><select class="form-select" name="status"><option value="">Mọi trạng thái</option><option value="HIEN" <?= $f['status'] === 'HIEN' ? 'selected' : '' ?>>Đang hiện</option><option value="AN" <?= $f['status'] === 'AN' ? 'selected' : '' ?>>Đang ẩn</option></select></div>
  <div class="col-md-2"><select class="form-select" name="stock"><option value="">Mọi tồn kho</option><option value="low" <?= $f['stock'] === 'low' ? 'selected' : '' ?>>Sắp hết (1–5)</option><option value="out" <?= $f['stock'] === 'out' ? 'selected' : '' ?>>Hết hàng</option></select></div>
  <div class="col-md-3 d-flex gap-2"><button class="btn btn-outline-secondary">Lọc</button>
  <?php if ($isAdmin): ?>
<a class="btn btn-brand ms-auto" href="form.php">
    <i class="bi bi-plus-lg"></i> Thêm sản phẩm
</a>
<?php endif; ?>
</div>
</form>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th></th><th>Sản phẩm</th><th>Danh mục</th><th>Giá nhập</th><th>Giá bán</th><th>Tồn</th><th>Hiển thị</th><th></th></tr></thead><tbody>
  <?php foreach ($res['rows'] as $p): ?><tr>
    <td><img class="thumb-sm" src="<?= e(product_image($p['HinhAnh'])) ?>" alt=""></td>
    <td><div class="fw-semibold"><?= e($p['TenSanPham']) ?></div><small class="text-muted"><?= e($p['MaSKU']) ?></small></td>
    <td><?= e($p['TenDanhMuc']) ?></td><td><?= money($p['GiaNhap']) ?></td><td><?= money($p['GiaBan']) ?></td>
    <td><span class="badge text-bg-<?= $p['SoLuongTon'] == 0 ? 'danger' : ($p['SoLuongTon'] <= 5 ? 'warning' : 'light text-dark border') ?>"><?= $p['SoLuongTon'] ?></span></td>
    <td>
    <?php if ($isAdmin): ?>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="id" value="<?= $p['MaSanPham'] ?>">

            <button class="btn btn-sm <?= $p['TrangThai'] === 'HIEN' ? 'btn-success' : 'btn-outline-secondary' ?>">
                <?= $p['TrangThai'] === 'HIEN' ? 'Đang hiện' : 'Đã ẩn' ?>
            </button>
        </form>
    <?php else: ?>
        <span class="text-muted">
            <?= $p['TrangThai'] === 'HIEN' ? 'Đang hiện' : 'Đã ẩn' ?>
        </span>
    <?php endif; ?>
</td>
    <td class="text-end">
    <?php if ($isAdmin): ?>
        <a class="btn btn-sm btn-outline-primary"
           href="form.php?id=<?= $p['MaSanPham'] ?>">
            Sửa
        </a>
    <?php else: ?>
        <span class="text-muted small">Chỉ xem</span>
    <?php endif; ?>
</td>
  </tr><?php endforeach; ?>
  <?php if (!$res['rows']): ?><tr><td colspan="8" class="text-center text-muted py-4">Không có sản phẩm.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?= paginate_html($res['page'], $res['pages'], $keep) ?></div>

<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
