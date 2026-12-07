
<?php
require_once __DIR__ . '/../../config/app.php';

require_staff();

// Lấy thông tin tài khoản hiện tại
$user = current_user();

// Chỉ QUAN_TRI được thêm, sửa, xóa
if (is_post()) {
    if (($user['role'] ?? '') !== 'QUAN_TRI') {
        http_response_code(403);
        exit('Bạn không có quyền thực hiện chức năng này.');
    }
}

DanhMucController::handle();

// Kiểm tra quyền quản trị
$isAdmin = ($user['role'] ?? '') === 'QUAN_TRI';

$list = DanhMuc::all();

$adminTitle = 'Quản lý danh mục';
$active = 'danhmuc';

include ROOT_PATH . '/includes/admin_header.php';
?>




<div class="d-flex justify-content-between mb-3"><span class="text-muted"><?= count($list) ?> danh mục</span>
  <?php if ($isAdmin): ?>
<button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#dm" data-id="0">
    <i class="bi bi-plus-lg"></i> Thêm danh mục
</button>
<?php endif; ?>
</div>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>#</th><th>Tên danh mục</th><th>Mô tả</th><th>SP hiển thị</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($list as $d): ?><tr>
    <td><?= $d['MaDanhMuc'] ?></td><td class="fw-semibold"><?= e($d['TenDanhMuc']) ?></td><td class="text-muted"><?= e(mb_strimwidth((string)$d['MoTa'], 0, 70, '…')) ?></td>
    <td><?= $d['SoSP'] ?></td><td><?= $d['TrangThai'] === 'HIEN' ? '<span class="badge text-bg-success">Hiện</span>' : '<span class="badge text-bg-secondary">Ẩn</span>' ?></td>
    <td class="text-end text-nowrap">
    <?php if ($isAdmin): ?>

        <button class="btn btn-sm btn-outline-primary"
            data-bs-toggle="modal"
            data-bs-target="#dm"
            data-id="<?= $d['MaDanhMuc'] ?>"
            data-ten="<?= e($d['TenDanhMuc']) ?>"
            data-mota="<?= e($d['MoTa']) ?>"
            data-tt="<?= $d['TrangThai'] ?>">
            Sửa
        </button>

        <form method="post" class="d-inline"
            data-confirm="Xóa danh mục này?">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $d['MaDanhMuc'] ?>">
            <button class="btn btn-sm btn-outline-danger">Xóa</button>
        </form>

    <?php else: ?>

        <span class="text-muted small">Chỉ xem</span>

    <?php endif; ?>
</td>
  
  </tr><?php endforeach; ?>
  </tbody></table></div></div>

<?php if ($isAdmin): ?>

<div class="modal fade" id="dm" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="dm-id" value="0">

            <div class="modal-header">
                <h5 class="modal-title" id="dm-title">Danh mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tên danh mục</label>
                    <input class="form-control" name="TenDanhMuc" id="dm-ten" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea class="form-control" name="MoTa" id="dm-mota" rows="3"></textarea>
                </div>

                <div>
                    <label class="form-label">Trạng thái</label>
                    <select class="form-select" name="TrangThai" id="dm-tt">
                        <option value="HIEN">Hiện</option>
                        <option value="AN">Ẩn</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-brand">Lưu</button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = "<script>
document.getElementById('dm').addEventListener('show.bs.modal', function(e) {
    var b = e.relatedTarget;

    if (!b) return;

    var d = b.dataset;

    document.getElementById('dm-id').value = d.id || 0;
    document.getElementById('dm-ten').value = d.ten || '';
    document.getElementById('dm-mota').value = d.mota || '';
    document.getElementById('dm-tt').value = d.tt || 'HIEN';

    document.getElementById('dm-title').textContent =
        Number(d.id) > 0 ? 'Sửa danh mục' : 'Thêm danh mục';
});
</script>";
?>

<?php endif; ?>

<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
