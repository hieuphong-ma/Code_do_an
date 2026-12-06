<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$f = ['status' => get('status'), 'q' => get('q'), 'from' => get('from'), 'to' => get('to')];
$res = DonHang::list($f, max(1, (int)get('page', 1)));
$keep = array_filter($f, fn($v) => $v !== '');
$adminTitle = 'Quản lý đơn hàng'; $active = 'donhang';
include ROOT_PATH . '/includes/admin_header.php';
?>
<form class="card-box mb-3 row g-2" method="get">
  <div class="col-md-3"><input class="form-control" name="q" placeholder="Mã đơn / tên / SĐT" value="<?= e($f['q']) ?>"></div>
  <div class="col-md-2"><select class="form-select" name="status"><option value="">Mọi trạng thái</option><?php foreach (ORDER_STATUS as $k => [$l]): ?><option value="<?= $k ?>" <?= $f['status'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><input class="form-control" type="date" name="from" value="<?= e($f['from']) ?>" title="Từ ngày"></div>
  <div class="col-md-2"><input class="form-control" type="date" name="to" value="<?= e($f['to']) ?>" title="Đến ngày"></div>
  <div class="col-md-3"><button class="btn btn-outline-secondary">Lọc</button> <a class="btn btn-link" href="?">Xóa lọc</a></div>
</form>
<div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle">
  <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Người nhận</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead><tbody>
  <?php foreach ($res['rows'] as $o): ?><tr>
    <td class="fw-semibold"><?= e($o['MaDonHangCode']) ?></td><td><?= date('d/m/Y H:i', strtotime($o['NgayDat'])) ?></td>
    <td><?= e($o['HoTenNguoiNhan']) ?><div class="small text-muted"><?= e($o['SoDienThoaiNhan']) ?></div></td><td><?= money($o['TongThanhToan']) ?></td>
    <td><?= e(PAY_METHOD[$o['PhuongThuc']] ?? '') ?><div><?= $o['TTThanhToan'] ? badge($o['TTThanhToan'], PAY_STATUS) : '' ?></div></td>
    <td><?= badge($o['TrangThai']) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= $o['MaDonHang'] ?>">Xử lý</a></td></tr><?php endforeach; ?>
  <?php if (!$res['rows']): ?><tr><td colspan="7" class="text-center text-muted py-4">Không có đơn hàng.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?= paginate_html($res['page'], $res['pages'], $keep) ?></div>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
