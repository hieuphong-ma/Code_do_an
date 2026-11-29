<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
DonHangController::handleAdmin();
$id = (int)get('id'); $o = DonHang::find($id);
if (!$o) { flash('danger', 'Không tìm thấy đơn hàng.'); redirect('admin/donhang/index.php'); }
$items = DonHang::items($id); $pay = DonHang::payment($id); $hist = DonHang::history($id);
$next = DonHang::FLOW[$o['TrangThai']];
$adminTitle = 'Đơn ' . $o['MaDonHangCode']; $active = 'donhang';
include ROOT_PATH . '/includes/admin_header.php';
?>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card-box mb-3">
      <div class="d-flex justify-content-between flex-wrap gap-2"><div><b><?= e($o['MaDonHangCode']) ?></b><div class="small text-muted">Đặt lúc <?= date('H:i d/m/Y', strtotime($o['NgayDat'])) ?></div></div>
        <div><?= badge($o['TrangThai']) ?> <?= $pay ? badge($pay['TrangThai'], PAY_STATUS) : '' ?></div></div>
      <hr><div class="row">
        <div class="col-md-6"><b>Người nhận</b><br><?= e($o['HoTenNguoiNhan']) ?><br><?= e($o['SoDienThoaiNhan']) ?><br><?= e($o['DiaChiGiaoHang']) ?><?php if ($o['GhiChu']): ?><br><em class="text-muted">“<?= e($o['GhiChu']) ?>”</em><?php endif; ?></div>
        <div class="col-md-6"><b>Khách hàng</b><br><?= e($o['TenKhach']) ?> · <?= e($o['Email']) ?><br><b>Thanh toán:</b> <?= e(PAY_METHOD[$pay['PhuongThuc']] ?? '') ?><br><b>NV xử lý:</b> <?= e($o['TenNhanVien'] ?? 'Chưa có') ?></div></div>
    </div>
    <div class="card-box p-0 mb-3"><table class="table mb-0 align-middle"><thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th class="text-end">Thành tiền</th></tr></thead><tbody>
      <?php foreach ($items as $i): ?><tr><td><img class="thumb-sm me-2" src="<?= e(product_image($i['HinhAnh'])) ?>" alt=""><?= e($i['TenSanPhamLucDat']) ?> <small class="text-muted">(<?= e($i['MaSKULucDat']) ?>)</small></td><td><?= money($i['DonGia']) ?></td><td><?= $i['SoLuong'] ?></td><td class="text-end"><?= money($i['ThanhTien']) ?></td></tr><?php endforeach; ?>
      </tbody><tfoot><tr><td colspan="3" class="text-end">Tạm tính</td><td class="text-end"><?= money($o['TongTienHang']) ?></td></tr>
        <tr><td colspan="3" class="text-end">Vận chuyển</td><td class="text-end"><?= money($o['PhiVanChuyen']) ?></td></tr>
        <tr><td colspan="3" class="text-end fw-bold">Tổng thanh toán</td><td class="text-end fw-bold text-danger"><?= money($o['TongThanhToan']) ?></td></tr></tfoot></table></div>
  </div>
  <div class="col-lg-4">
    <div class="card-box mb-3"><h2 class="h6">Cập nhật trạng thái</h2>
      <?php if ($next): ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $id ?>">
        <select class="form-select mb-2" name="status"><?php foreach ($next as $n): ?><option value="<?= $n ?>"><?= ORDER_STATUS[$n][0] ?></option><?php endforeach; ?></select>
        <input class="form-control mb-2" name="note" placeholder="Ghi chú (không bắt buộc)">
        <button class="btn btn-brand w-100">Cập nhật</button>
        <div class="form-text">Hủy đơn / trả hàng sẽ tự cộng lại tồn kho.</div></form>
      <?php else: ?><p class="text-muted mb-0">Đơn đã kết thúc, không thể đổi trạng thái.</p><?php endif; ?>
      <?php if ($pay && $pay['TrangThai'] === 'CHO_THANH_TOAN' && !in_array($o['TrangThai'], ['DA_HUY', 'TRA_HANG'], true)): ?>
      <form method="post" class="mt-2" data-confirm="Xác nhận đã nhận đủ tiền?"><?= csrf_field() ?><input type="hidden" name="action" value="paid"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn btn-outline-success w-100">Ghi nhận đã thanh toán</button></form>
      <?php endif; ?>
    </div>
    <div class="card-box"><h2 class="h6">Lịch sử đơn hàng</h2>
      <?php foreach ($hist as $h): ?><div class="mb-2 pb-2 border-bottom"><?= badge($h['TrangThaiMoi']) ?> <small class="text-muted"><?= date('H:i d/m/Y', strtotime($h['ThoiGian'])) ?></small>
        <?php if ($h['TenNhanVien']): ?><div class="small">Bởi <?= e($h['TenNhanVien']) ?></div><?php endif; ?><?php if ($h['GhiChu']): ?><div class="small text-muted"><?= e($h['GhiChu']) ?></div><?php endif; ?></div><?php endforeach; ?></div>
    <a class="btn btn-link mt-2" href="index.php">← Danh sách đơn hàng</a>
  </div>
</div>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
