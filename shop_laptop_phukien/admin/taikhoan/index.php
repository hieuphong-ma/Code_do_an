<?php
require_once __DIR__ . '/../../config/app.php';
require_staff(true);
$me = (int)current_user()['id'];
if (is_post()) {
    csrf_check();
    $id = (int)post('id'); $tk = TaiKhoan::find($id);
    if (!$tk) flash('danger', 'Không tìm thấy tài khoản.');
    elseif (post('action') === 'toggle') {
        if ($id === $me) flash('danger', 'Không thể tự khóa tài khoản của chính bạn.');
        else { $n = $tk['TrangThai'] === 'HOAT_DONG' ? 'KHOA' : 'HOAT_DONG'; TaiKhoan::setStatus($id, $n); flash('success', $n === 'KHOA' ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.'); }
    } elseif (post('action') === 'reset') {
        $pw = $_POST['password'] ?? '';
        if (strlen($pw) < 6) flash('danger', 'Mật khẩu mới tối thiểu 6 ký tự.');
        else { TaiKhoan::setPassword($id, $pw); flash('success', 'Đã đặt lại mật khẩu cho @' . $tk['TenDangNhap'] . '.'); }
    }
    redirect($_SERVER['REQUEST_URI']);
}
$q = get('q'); $role = get('role');
$list = TaiKhoan::all($q, $role);
$roles = ['KHACH_HANG' => ['Khách hàng', 'secondary'], 'NHAN_VIEN' => ['Nhân viên', 'primary'], 'QUAN_TRI' => ['Quản trị', 'danger']];
$adminTitle = 'Quản lý tài khoản'; $active = 'taikhoan';
include ROOT_PATH . '/includes/admin_header.php';
?>
<form class="card-box mb-3 row g-2" method="get">
  <div class="col-md-5"><input class="form-control" name="q" placeholder="Tìm tên đăng nhập, email, SĐT" value="<?= e($q) ?>"></div>
  <div class="col-md-3"><select class="form-select" name="role"><option value="">Mọi vai trò</option><?php foreach ($roles as $k => [$l]): ?><option value="<?= $k ?>" <?= $role === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><button class="btn btn-outline-secondary">Lọc</button></div>
</form>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>#</th><th>Tên đăng nhập</th><th>Email</th><th>SĐT</th><th>Vai trò</th><th>Trạng thái</th><th>Ngày tạo</th><th></th></tr></thead><tbody>
  <?php foreach ($list as $t): [$rl, $rc] = $roles[$t['VaiTro']]; ?><tr>
    <td><?= $t['MaTaiKhoan'] ?></td><td class="fw-semibold"><?= e($t['TenDangNhap']) ?></td><td><?= e($t['Email']) ?></td><td><?= e($t['SoDienThoai']) ?></td>
    <td><span class="badge text-bg-<?= $rc ?>"><?= $rl ?></span></td>
    <td><?= $t['TrangThai'] === 'HOAT_DONG' ? '<span class="badge text-bg-success">Hoạt động</span>' : '<span class="badge text-bg-danger">Đã khóa</span>' ?></td>
    <td><?= date('d/m/Y', strtotime($t['NgayTao'])) ?></td>
    <td class="text-end text-nowrap">
      <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#rs" data-id="<?= $t['MaTaiKhoan'] ?>" data-user="<?= e($t['TenDangNhap']) ?>">Đặt lại MK</button>
      <?php if ((int)$t['MaTaiKhoan'] !== $me): ?><form method="post" class="d-inline" data-confirm="Đổi trạng thái tài khoản này?"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $t['MaTaiKhoan'] ?>">
        <button class="btn btn-sm btn-outline-<?= $t['TrangThai'] === 'HOAT_DONG' ? 'danger' : 'success' ?>"><?= $t['TrangThai'] === 'HOAT_DONG' ? 'Khóa' : 'Mở khóa' ?></button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="modal fade" id="rs" tabindex="-1"><div class="modal-dialog modal-sm"><form method="post" class="modal-content">
  <?= csrf_field() ?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" id="rs-id">
  <div class="modal-header"><h5 class="modal-title">Đặt lại mật khẩu <span id="rs-user"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><input class="form-control" type="text" name="password" minlength="6" placeholder="Mật khẩu mới" required></div>
  <div class="modal-footer"><button class="btn btn-brand">Lưu</button></div></form></div></div>
<?php $extraScripts = "<script>document.getElementById('rs').addEventListener('show.bs.modal',function(e){var d=e.relatedTarget.dataset;document.getElementById('rs-id').value=d.id;document.getElementById('rs-user').textContent='@'+d.user;});</script>";
include ROOT_PATH . '/includes/admin_footer.php'; ?>
