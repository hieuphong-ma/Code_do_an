<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();

// Chỉ ADMIN được phép xử lý các thao tác POST
if (is_post()) {
    require_admin();
}

KhachHangController::handle();
$q = get('q'); $list = KhachHang::all($q);
$adminTitle = 'Quản lý khách hàng'; $active = 'khachhang';
$orderStatus = [
    'CHO_XAC_NHAN' => ['Chờ xác nhận', 'warning'],
    'DA_XAC_NHAN' => ['Đã xác nhận', 'info'],
    'DANG_GIAO' => ['Đang giao hàng', 'primary'],
    'DA_DEN_KHU_VUC' => ['Đã đến khu vực', 'info'],
    'DA_GIAO' => ['Đã giao hàng', 'success'],
    'DA_HUY' => ['Đã hủy', 'danger'],
    'TRA_HANG' => ['Trả hàng', 'secondary']
];
include ROOT_PATH . '/includes/admin_header.php';
?>
<form class="card-box mb-3 d-flex gap-2" method="get"><input class="form-control" name="q" placeholder="Tìm theo tên, email, SĐT, tên đăng nhập" value="<?= e($q) ?>"><button class="btn btn-outline-secondary">Tìm</button></form>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead>
<tr>
    <th>Khách hàng</th>
    <th>Liên hệ</th>
    <th>Đơn hàng</th>
    <th>Đơn hoàn thành</th>
    <th>Đã mua</th>
    <th>Tài khoản</th>
    <th>Đơn hàng chi tiết</th>
    <th></th>
</tr>
</thead><tbody>
  
<?php foreach ($list as $k): ?>

<tr>
    <td>
        <div class="fw-semibold"><?= e($k['HoTen']) ?></div>
        <small class="text-muted">@<?= e($k['TenDangNhap']) ?></small>
    </td>

    <td>
        <?= e($k['Email']) ?>
        <div class="small text-muted"><?= e($k['SoDienThoai']) ?></div>
    </td>

    <td><?= (int)$k['SoDon'] ?></td>
<td>
    <span class="badge text-bg-success">
        <?= (int)($k['SoDonHoanThanh'] ?? 0) ?>
    </span>
</td>
    <td><?= money($k['TongMua']) ?></td>

    <td>
        <?php if ($k['TrangThaiTK'] === 'HOAT_DONG'): ?>
            <span class="badge text-bg-success">Hoạt động</span>
        <?php else: ?>
            <span class="badge text-bg-danger">Đã khóa</span>
        <?php endif; ?>
    </td>

    <td>
        <button class="btn btn-sm btn-outline-primary"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#orders-<?= (int)$k['MaKhachHang'] ?>">
            <i class="bi bi-receipt"></i> Xem đơn hàng
        </button>
    </td>

    <td class="text-end text-nowrap">
        <?php if (current_user()['role'] === 'ADMIN'): ?>

            <button class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#kh"
                data-id="<?= $k['MaKhachHang'] ?>"
                data-hoten="<?= e($k['HoTen']) ?>"
                data-ngaysinh="<?= e($k['NgaySinh']) ?>"
                data-gioitinh="<?= e($k['GioiTinh']) ?>"
                data-diachi="<?= e($k['DiaChi']) ?>"
                data-ghichu="<?= e($k['GhiChu']) ?>">
                Sửa
            </button>

            <form method="post" class="d-inline"
                data-confirm="Đổi trạng thái tài khoản khách hàng này?">

                <?= csrf_field() ?>
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= $k['MaKhachHang'] ?>">

                <button class="btn btn-sm btn-outline-<?= $k['TrangThaiTK'] === 'HOAT_DONG' ? 'danger' : 'success' ?>">
                    <?= $k['TrangThaiTK'] === 'HOAT_DONG' ? 'Khóa' : 'Mở khóa' ?>
                </button>
            </form>

        <?php else: ?>
            <span class="text-muted small">Chỉ xem</span>
        <?php endif; ?>
    </td>
</tr>

<!-- Danh sách đơn hàng của khách hàng -->
<tr class="collapse" id="orders-<?= (int)$k['MaKhachHang'] ?>">
    <td colspan="7" class="bg-light p-3">

        <?php
        $orders = DonHang::byCustomer((int)$k['MaKhachHang']);
        ?>

        <h6 class="fw-bold mb-3">
            <i class="bi bi-receipt"></i>
            Đơn hàng của <?= e($k['HoTen']) ?>
        </h6>

        <?php if (!$orders): ?>

            <div class="text-center text-muted py-3">
                Khách hàng chưa có đơn hàng.
            </div>

        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-sm bg-white align-middle">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Số sản phẩm</th>
                            <th>Tổng thanh toán</th>
                            <th>Trạng thái</th>
                            <th>Chi tiết</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($orders as $o): ?>

                        <?php
                        $statusInfo = $orderStatus[$o['TrangThai']]
                            ?? ['Không xác định', 'secondary'];
                        ?>

                        <tr>
                            <td class="fw-semibold">
                                <?= e($o['MaDonHangCode']) ?>
                            </td>

                            <td>
                                <?= date('d/m/Y H:i', strtotime($o['NgayDat'])) ?>
                            </td>

                            <td><?= (int)$o['SoSP'] ?></td>

                            <td class="text-danger fw-semibold">
                                <?= money($o['TongThanhToan']) ?>
                            </td>

                            <td>
                                <span class="badge text-bg-<?= $statusInfo[1] ?>">
                                    <?= $statusInfo[0] ?>
                                </span>
                            </td>

                            <td>
                                <a class="btn btn-sm btn-outline-primary"
                                   href="<?= url('admin/donhang/detail.php?id=' . (int)$o['MaDonHang']) ?>">
                                    <i class="bi bi-eye"></i> Xem
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </td>
</tr>

<?php endforeach; ?>

  <?php if (!$list): ?><tr><td colspan="6" class="text-center text-muted py-4">Không có khách hàng.</td></tr><?php endif; ?>
</tbody></table></div></div>

<?php if (current_user()['role'] === 'ADMIN'): ?>

<div class="modal fade" id="kh" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" class="modal-content">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="kh-id">

            <div class="modal-header">
                <h5 class="modal-title">Sửa thông tin khách hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">Họ tên</label>
                    <input class="form-control" name="HoTen" id="kh-hoten" required>
                </div>

                <div class="col-6">
                    <label class="form-label">Ngày sinh</label>
                    <input class="form-control" type="date" name="NgaySinh" id="kh-ngaysinh">
                </div>

                <div class="col-6">
                    <label class="form-label">Giới tính</label>
                    <select class="form-select" name="GioiTinh" id="kh-gioitinh">
                        <option value="">—</option>
                        <option value="NAM">Nam</option>
                        <option value="NU">Nữ</option>
                        <option value="KHAC">Khác</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Địa chỉ</label>
                    <input class="form-control" name="DiaChi" id="kh-diachi">
                </div>

                <div class="col-12">
                    <label class="form-label">Ghi chú nội bộ</label>
                    <textarea class="form-control" name="GhiChu" id="kh-ghichu" rows="2"></textarea>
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
document.getElementById('kh').addEventListener('show.bs.modal',function(e){
    var d=e.relatedTarget.dataset;
    ['id','hoten','ngaysinh','gioitinh','diachi','ghichu'].forEach(function(k){
        document.getElementById('kh-'+k).value=d[k]||'';
    });
});
</script>";
?>

<?php endif; ?>

<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>