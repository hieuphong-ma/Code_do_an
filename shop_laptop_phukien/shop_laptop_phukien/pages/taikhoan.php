<?php
require_once __DIR__ . '/../config/app.php';
require_customer();
$u = current_user();
$khId = (int)$u['kh_id'];

DonHangController::customerCancel($u);
DonHangController::customerConfirmReceived($u);

$msg = null;
if (is_post() && post('action') === 'profile') {
    csrf_check();
    $email = strtolower(post('email')); $phone = post('sdt');
    if (mb_strlen(post('hoten')) < 2) $msg = ['danger', 'Họ tên không hợp lệ.'];
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $msg = ['danger', 'Email không hợp lệ.'];
    elseif (!validate_phone($phone)) $msg = ['danger', 'Số điện thoại không hợp lệ.'];
    elseif (TaiKhoan::exists('Email', $email, (int)$u['id'])) $msg = ['danger', 'Email đã được dùng bởi tài khoản khác.'];
    else {
        $old = KhachHang::find($khId);
        KhachHang::update($khId, ['HoTen' => post('hoten'), 'NgaySinh' => post('ngaysinh'), 'GioiTinh' => post('gioitinh'), 'DiaChi' => post('diachi'), 'GhiChu' => $old['GhiChu']]);
        TaiKhoan::updateContact((int)$u['id'], $email, $phone);
        $_SESSION['user']['name'] = post('hoten'); $_SESSION['user']['email'] = $email;
        flash('success', 'Đã cập nhật thông tin cá nhân.'); redirect('pages/taikhoan.php');
    }
}
if (is_post() && post('action') === 'password') {
    csrf_check();
    $err = AuthController::changePassword((int)$u['id']);
    if ($err) $msg = ['danger', $err]; else { flash('success', 'Đã đổi mật khẩu.'); redirect('pages/taikhoan.php?tab=matkhau'); }
}

$tab = in_array(get('tab'), ['donhang', 'matkhau'], true) ? get('tab') : 'thongtin';
$kh = KhachHang::find($khId);
$pageTitle = 'Tài khoản của tôi';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3"><div class="list-group">
      <a class="list-group-item list-group-item-action <?= $tab === 'thongtin' ? 'active' : '' ?>" href="?tab=thongtin"><i class="bi bi-person"></i> Thông tin cá nhân</a>
      <a class="list-group-item list-group-item-action <?= $tab === 'donhang' ? 'active' : '' ?>" href="?tab=donhang"><i class="bi bi-box-seam"></i> Đơn hàng của tôi</a>
      <a class="list-group-item list-group-item-action <?= $tab === 'matkhau' ? 'active' : '' ?>" href="?tab=matkhau"><i class="bi bi-key"></i> Đổi mật khẩu</a>
    </div></aside>
    <section class="col-lg-9">
    <?php if ($msg): ?><div class="alert alert-<?= $msg[0] ?>"><?= e($msg[1]) ?></div><?php endif; ?>

    <?php if ($tab === 'thongtin'): ?>
      <div class="box"><h1 class="h5 mb-3">Thông tin cá nhân</h1>
      <form method="post" class="row g-3"><?= csrf_field() ?><input type="hidden" name="action" value="profile">
        <div class="col-md-6"><label class="form-label">Tên đăng nhập</label><input class="form-control" value="<?= e($kh['TenDangNhap']) ?>" disabled></div>
        <div class="col-md-6"><label class="form-label">Họ tên</label><input class="form-control" name="hoten" value="<?= e($kh['HoTen']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e($kh['Email']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Số điện thoại</label><input class="form-control" name="sdt" maxlength="10" value="<?= e($kh['SoDienThoai']) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Ngày sinh</label><input class="form-control" type="date" name="ngaysinh" value="<?= e($kh['NgaySinh']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Giới tính</label><select class="form-select" name="gioitinh"><option value="">—</option>
          <?php foreach (['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'] as $k => $l): ?><option value="<?= $k ?>" <?= $kh['GioiTinh'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
        <div class="col-12"><label class="form-label">Địa chỉ</label><input class="form-control" name="diachi" value="<?= e($kh['DiaChi']) ?>"></div>
        <div class="col-12"><button class="btn btn-brand">Lưu thay đổi</button></div>
      </form></div>

    <?php elseif ($tab === 'matkhau'): ?>
      <div class="box" style="max-width:480px"><h1 class="h5 mb-3">Đổi mật khẩu</h1>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password">
        <div class="mb-3"><label class="form-label">Mật khẩu hiện tại</label><input class="form-control" type="password" name="old" required></div>
        <div class="mb-3"><label class="form-label">Mật khẩu mới</label><input class="form-control" type="password" name="password" minlength="6" required></div>
        <div class="mb-3"><label class="form-label">Nhập lại mật khẩu mới</label><input class="form-control" type="password" name="password2" required></div>
        <button class="btn btn-brand">Đổi mật khẩu</button></form></div>

    <?php else:
      $oid = (int)get('id'); $o = $oid ? DonHang::find($oid) : null;
      if ($o && (int)$o['MaKhachHang'] !== $khId) $o = null;
      if ($o): $its = DonHang::items($oid); $pay = DonHang::payment($oid); $hist = DonHang::history($oid); ?>
        <?php if (get('moi')): ?>
          <div class="alert alert-success"><b>Đặt hàng thành công!</b> Mã đơn <b><?= e($o['MaDonHangCode']) ?></b>. Chúng tôi sẽ sớm liên hệ xác nhận.
          <?php if ($pay['PhuongThuc'] === 'CHUYEN_KHOAN'): ?><br>Vui lòng chuyển khoản <b><?= money($o['TongThanhToan']) ?></b> tới <?= e(BANK_INFO) ?>, nội dung: <b><?= e($o['MaDonHangCode']) ?></b>.<?php endif; ?></div>
        <?php endif; ?>
        <div class="box mb-3">
          <div class="d-flex justify-content-between flex-wrap gap-2">
            <div><h1 class="h5 mb-1">Đơn <?= e($o['MaDonHangCode']) ?></h1><small class="text-muted">Đặt lúc <?= date('H:i d/m/Y', strtotime($o['NgayDat'])) ?></small></div>
            <div><?= badge($o['TrangThai']) ?> <?= badge($pay['TrangThai'], PAY_STATUS) ?></div>
          </div>
          <hr>
          <div class="row"><div class="col-md-6"><b>Giao tới</b><br><?= e($o['HoTenNguoiNhan']) ?> · <?= e($o['SoDienThoaiNhan']) ?><br><?= e($o['DiaChiGiaoHang']) ?>
            <?php if ($o['GhiChu']): ?><br><small class="text-muted">Ghi chú: <?= e($o['GhiChu']) ?></small><?php endif; ?></div>
            <div class="col-md-6"><b>Thanh toán</b><br><?= e(PAY_METHOD[$pay['PhuongThuc']]) ?></div></div>
        </div>
        <div class="box mb-3 p-0">
          <?php foreach ($its as $i): ?>
            <div class="d-flex gap-3 align-items-center p-3 border-bottom"><img class="thumb" src="<?= e(product_image($i['HinhAnh'])) ?>" alt="">
              <div class="flex-grow-1"><a class="text-dark fw-semibold" href="<?= url('pages/chitietsanpham.php?id=' . $i['MaSanPham']) ?>"><?= e($i['TenSanPhamLucDat']) ?></a><div class="small text-muted"><?= money($i['DonGia']) ?> × <?= $i['SoLuong'] ?></div></div>
              <b><?= money($i['ThanhTien']) ?></b></div>
          <?php endforeach; ?>
          <div class="p-3 text-end"><div>Tạm tính: <?= money($o['TongTienHang']) ?></div><div>Vận chuyển: <?= money($o['PhiVanChuyen']) ?></div>
            <div class="fs-5 fw-bold text-danger">Tổng: <?= money($o['TongThanhToan']) ?></div></div>
        </div>
        <div class="box mb-3"><h2 class="h6">Tiến trình đơn hàng</h2><ul class="timeline mb-0">
          <?php foreach ($hist as $h): ?><li><?= badge($h['TrangThaiMoi']) ?> <small class="text-muted"><?= date('H:i d/m/Y', strtotime($h['ThoiGian'])) ?></small><?php if ($h['GhiChu']): ?><div class="small"><?= e($h['GhiChu']) ?></div><?php endif; ?></li><?php endforeach; ?></ul></div>
        
<div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-outline-secondary" href="?tab=donhang">
        Tất cả đơn hàng
    </a>

    <?php if ($o['TrangThai'] === 'DANG_GIAO'): ?>
        <form method="post"
              data-confirm="Bạn xác nhận đã nhận đầy đủ sản phẩm?">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="confirm_received">
            <input type="hidden" name="id" value="<?= $oid ?>">

            <button class="btn btn-success">
                <i class="bi bi-check-circle"></i>
                Xác nhận đã nhận hàng
            </button>
        </form>
    <?php endif; ?>

    <?php if ($o['TrangThai'] === 'CHO_XAC_NHAN'): ?>
        <form method="post"
              data-confirm="Bạn chắc chắn muốn hủy đơn hàng này?">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="cancel">
            <input type="hidden" name="id" value="<?= $oid ?>">
            <button class="btn btn-outline-danger">Hủy đơn hàng</button>
        </form>
    <?php endif; ?>
</div>

      <?php else: $orders = DonHang::byCustomer($khId); ?>
        <div class="box"><h1 class="h5 mb-3">Đơn hàng của tôi</h1>
        <?php if (!$orders): ?><p class="text-muted mb-0">Bạn chưa có đơn hàng nào. <a href="<?= url('pages/sanpham.php') ?>">Mua sắm ngay</a></p>
        <?php else: ?><div class="table-responsive"><table class="table align-middle mb-0">
          <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>SL</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead><tbody>
          <?php foreach ($orders as $d): ?><tr><td><b><?= e($d['MaDonHangCode']) ?></b></td><td><?= date('d/m/Y', strtotime($d['NgayDat'])) ?></td><td><?= $d['SoSP'] ?></td>
            <td><?= money($d['TongThanhToan']) ?></td><td><?= badge($d['TrangThai']) ?></td><td><a class="btn btn-sm btn-outline-brand" href="?tab=donhang&id=<?= $d['MaDonHang'] ?>">Chi tiết</a></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?></div>
      <?php endif; ?>
    <?php endif; ?>
    </section>
  </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
