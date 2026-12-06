<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$products = SanPham::options();
$error = null;
if (is_post()) {
    csrf_check();
    $lines = [];
    foreach ($_POST['sp'] ?? [] as $i => $spId) {
        $q = (int)($_POST['qty'][$i] ?? 0);
        if ((int)$spId > 0 && $q > 0) {
            $k = (int)$spId;
            $lines[$k] = [$k, ($lines[$k][1] ?? 0) + $q, ''];
        }
    }
    $type = in_array(post('loai'), ['BAN_HANG', 'DIEU_CHUYEN', 'HU_HONG', 'KHAC'], true) ? post('loai') : 'KHAC';
    if (!$lines) $error = 'Phiếu xuất cần ít nhất một sản phẩm với số lượng lớn hơn 0.';
    elseif (mb_strlen(post('lydo')) < 3) $error = 'Vui lòng nhập lý do xuất kho.';
    else {
        try {
            Kho::createExport((int)current_user()['nv_id'], $type, array_values($lines), post('lydo'));
            flash('success', 'Đã tạo phiếu xuất. Hãy xác nhận phiếu để trừ tồn kho.');
            redirect('admin/kho/index.php?tab=xuat');
        } catch (PDOException $e) {
            $error = 'Không thể lưu phiếu xuất: sản phẩm không hợp lệ.';
        }
    }
}
$adminTitle = 'Tạo phiếu xuất kho'; $active = 'kho';
include ROOT_PATH . '/includes/admin_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card-box">
  <?= csrf_field() ?>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label">Loại xuất</label><select class="form-select" name="loai"><option value="BAN_HANG">Bán tại quầy</option><option value="DIEU_CHUYEN">Điều chuyển</option><option value="HU_HONG">Hư hỏng / mất</option><option value="KHAC" selected>Khác</option></select></div>
    <div class="col-md-8"><label class="form-label">Lý do</label><input class="form-control" name="lydo" required></div>
  </div>
  <div id="lines"></div>
  <template id="line-tpl"><div class="row g-2 mb-2 line">
    <div class="col-md-8"><select class="form-select" name="sp[]"><option value="">— Chọn sản phẩm —</option><?php foreach ($products as $p): ?><option value="<?= $p['MaSanPham'] ?>"><?= e($p['TenSanPham']) ?> (<?= e($p['MaSKU']) ?>) – tồn <?= $p['SoLuongTon'] ?></option><?php endforeach; ?></select></div>
    <div class="col-8 col-md-3"><input class="form-control" type="number" name="qty[]" min="1" placeholder="Số lượng"></div>
    <div class="col-4 col-md-1"><button type="button" class="btn btn-outline-danger rm-line" aria-label="Xóa dòng"><i class="bi bi-x-lg"></i></button></div></div></template>
  <button type="button" class="btn btn-outline-primary btn-sm" id="add-line"><i class="bi bi-plus"></i> Thêm dòng</button>
  <hr><div class="text-end"><a class="btn btn-link" href="index.php?tab=xuat">Hủy</a> <button class="btn btn-brand">Lưu phiếu xuất</button></div>
</form>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
