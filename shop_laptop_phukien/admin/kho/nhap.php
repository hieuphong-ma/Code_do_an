<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$suppliers = Kho::suppliers(true);
$products = SanPham::options();
$error = null;
if (is_post()) {
    csrf_check();
    $lines = [];
    foreach ($_POST['sp'] ?? [] as $i => $spId) {
        $q = (int)($_POST['qty'][$i] ?? 0); $pr = (float)($_POST['price'][$i] ?? 0);
        if ((int)$spId > 0 && $q > 0 && $pr >= 0) $lines[(int)$spId] = [(int)$spId, $q, $pr];
    }
    if (!(int)post('ncc')) $error = 'Vui lòng chọn nhà cung cấp.';
    elseif (!$lines) $error = 'Phiếu nhập cần ít nhất một sản phẩm với số lượng lớn hơn 0.';
    else {
        try {
            Kho::createImport((int)post('ncc'), (int)current_user()['nv_id'], array_values($lines), post('ghichu'));
            flash('success', 'Đã tạo phiếu nhập. Hãy xác nhận phiếu để cộng tồn kho.');
            redirect('admin/kho/index.php?tab=nhap');
        } catch (PDOException $e) {
            $error = 'Không thể lưu phiếu nhập: nhà cung cấp hoặc sản phẩm không hợp lệ.';
        }
    }
}
$adminTitle = 'Tạo phiếu nhập kho'; $active = 'kho';
include ROOT_PATH . '/includes/admin_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$suppliers): ?><div class="alert alert-warning">Chưa có nhà cung cấp nào. <a href="index.php?tab=ncc">Thêm nhà cung cấp</a> trước.</div><?php endif; ?>
<form method="post" class="card-box">
  <?= csrf_field() ?>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label">Nhà cung cấp</label><select class="form-select" name="ncc" required><option value="">— Chọn —</option><?php foreach ($suppliers as $s): ?><option value="<?= $s['MaNhaCungCap'] ?>"><?= e($s['TenNhaCungCap']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-8"><label class="form-label">Ghi chú</label><input class="form-control" name="ghichu"></div>
  </div>
  <div id="lines"></div>
  <template id="line-tpl"><div class="row g-2 mb-2 line">
    <div class="col-md-6"><select class="form-select" name="sp[]"><option value="">— Chọn sản phẩm —</option><?php foreach ($products as $p): ?><option value="<?= $p['MaSanPham'] ?>" data-cost="<?= (int)$p['GiaNhap'] ?>"><?= e($p['TenSanPham']) ?> (<?= e($p['MaSKU']) ?>) – tồn <?= $p['SoLuongTon'] ?></option><?php endforeach; ?></select></div>
    <div class="col-5 col-md-2"><input class="form-control" type="number" name="qty[]" min="1" placeholder="Số lượng"></div>
    <div class="col-5 col-md-3"><input class="form-control" type="number" name="price[]" min="0" step="1000" placeholder="Đơn giá nhập"></div>
    <div class="col-2 col-md-1"><button type="button" class="btn btn-outline-danger rm-line" aria-label="Xóa dòng"><i class="bi bi-x-lg"></i></button></div></div></template>
  <button type="button" class="btn btn-outline-primary btn-sm" id="add-line"><i class="bi bi-plus"></i> Thêm dòng</button>
  <hr><div class="d-flex justify-content-between align-items-center"><div>Tổng tiền nhập: <b id="total">0₫</b></div>
    <div><a class="btn btn-link" href="index.php?tab=nhap">Hủy</a> <button class="btn btn-brand" <?= $suppliers ? '' : 'disabled' ?>>Lưu phiếu nhập</button></div></div>
</form>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
