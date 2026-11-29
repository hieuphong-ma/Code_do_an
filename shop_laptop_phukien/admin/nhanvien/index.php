<?php
require_once __DIR__ . '/../../config/app.php';
require_staff(true);
NhanVienController::handle();
$list = NhanVien::all();
$adminTitle = 'Quản lý nhân viên'; $active = 'nhanvien';
include ROOT_PATH . '/includes/admin_header.php';
?>
<div class="d-flex justify-content-between mb-3"><span class="text-muted"><?= count($list) ?> nhân viên</span>
  <button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#nv-new"><i class="bi bi-plus-lg"></i> Thêm nhân viên</button></div>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Nhân viên</th><th>Chức vụ</th><th>Liên hệ</th><th>Vào làm</th><th>Quyền</th><th>Tình trạng</th><th></th></tr></thead><tbody>
  <?php foreach ($list as $n): ?><tr>
    <td><div class="fw-semibold"><?= e($n['HoTen']) ?></div><small class="text-muted">@<?= e($n['TenDangNhap']) ?></small></td>
    <td><?= e($n['ChucVu']) ?></td><td><?= e($n['Email']) ?><div class="small text-muted"><?= e($n['SoDienThoai']) ?></div></td>
    <td><?= $n['NgayVaoLam'] ? date('d/m/Y', strtotime($n['NgayVaoLam'])) : '' ?></td>
    <td><?= $n['VaiTro'] === 'QUAN_TRI' ? '<span class="badge text-bg-danger">Quản trị</span>' : '<span class="badge text-bg-primary">Nhân viên</span>' ?></td>
    <td><?= $n['TrangThai'] === 'DANG_LAM' ? '<span class="badge text-bg-success">Đang làm</span>' : '<span class="badge text-bg-secondary">Nghỉ việc</span>' ?></td>
    <td class="text-end"><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#nv-edit" data-id="<?= $n['MaNhanVien'] ?>" data-hoten="<?= e($n['HoTen']) ?>" data-chucvu="<?= e($n['ChucVu']) ?>" data-ngayvaolam="<?= e($n['NgayVaoLam']) ?>" data-diachi="<?= e($n['DiaChi']) ?>" data-trangthai="<?= $n['TrangThai'] ?>" data-role="<?= $n['VaiTro'] ?>">Sửa</button></td></tr><?php endforeach; ?>
</tbody></table></div></div>

<div class="modal fade" id="nv-new" tabindex="-1"><div class="modal-dialog modal-lg"><form method="post" class="modal-content">
  <?= csrf_field() ?><input type="hidden" name="action" value="create">
  <div class="modal-header"><h5 class="modal-title">Thêm nhân viên</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Họ tên</label><input class="form-control" name="HoTen" required></div>
    <div class="col-md-6"><label class="form-label">Chức vụ</label><input class="form-control" name="ChucVu" placeholder="Nhân viên bán hàng, Thủ kho…"></div>
    <div class="col-md-4"><label class="form-label">Tên đăng nhập</label><input class="form-control" name="username" required></div>
    <div class="col-md-4"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
    <div class="col-md-4"><label class="form-label">Số điện thoại</label><input class="form-control" name="sdt" maxlength="10"></div>
    <div class="col-md-4"><label class="form-label">Mật khẩu</label><input class="form-control" type="password" name="password" minlength="6" required></div>
    <div class="col-md-4"><label class="form-label">Quyền</label><select class="form-select" name="role"><option value="NHAN_VIEN">Nhân viên</option><option value="QUAN_TRI">Quản trị viên</option></select></div>
    <div class="col-md-4"><label class="form-label">Ngày vào làm</label><input class="form-control" type="date" name="NgayVaoLam" value="<?= date('Y-m-d') ?>"></div>
    <div class="col-12"><label class="form-label">Địa chỉ</label><input class="form-control" name="DiaChi"></div>
  </div><div class="modal-footer"><button class="btn btn-brand">Tạo nhân viên</button></div>
</form></div></div>

<div class="modal fade" id="nv-edit" tabindex="-1"><div class="modal-dialog"><form method="post" class="modal-content">
  <?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" id="nv-id">
  <div class="modal-header"><h5 class="modal-title">Sửa nhân viên</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Họ tên</label><input class="form-control" name="HoTen" id="nv-hoten" required></div>
    <div class="col-md-6"><label class="form-label">Chức vụ</label><input class="form-control" name="ChucVu" id="nv-chucvu"></div>
    <div class="col-md-6"><label class="form-label">Ngày vào làm</label><input class="form-control" type="date" name="NgayVaoLam" id="nv-ngayvaolam"></div>
    <div class="col-md-6"><label class="form-label">Tình trạng</label><select class="form-select" name="TrangThai" id="nv-trangthai"><option value="DANG_LAM">Đang làm</option><option value="NGHI_VIEC">Nghỉ việc (khóa tài khoản)</option></select></div>
    <div class="col-md-6"><label class="form-label">Quyền</label><select class="form-select" name="role" id="nv-role"><option value="NHAN_VIEN">Nhân viên</option><option value="QUAN_TRI">Quản trị viên</option></select></div>
    <div class="col-12"><label class="form-label">Địa chỉ</label><input class="form-control" name="DiaChi" id="nv-diachi"></div>
  </div><div class="modal-footer"><button class="btn btn-brand">Lưu</button></div>
</form></div></div>
<?php $extraScripts = "<script>document.getElementById('nv-edit').addEventListener('show.bs.modal',function(e){var d=e.relatedTarget.dataset;
['id','hoten','chucvu','ngayvaolam','diachi','trangthai','role'].forEach(function(k){document.getElementById('nv-'+k).value=d[k]||'';});});</script>";
include ROOT_PATH . '/includes/admin_footer.php'; ?>
