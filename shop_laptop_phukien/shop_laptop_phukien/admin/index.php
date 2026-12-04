<?php
require_once __DIR__ . '/../config/app.php';
require_staff();
$s = DonHang::dashboard();
$recent = DonHang::recent(6);
$low = SanPham::lowStock(6);
$adminTitle = 'Tổng quan'; $active = 'dashboard';
include ROOT_PATH . '/includes/admin_header.php';
?>
<div class="row g-3 mb-3">
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Doanh thu hôm nay</div><div class="v text-success"><?= money($s['doanhthu_homnay']) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Doanh thu tháng này</div><div class="v"><?= money($s['doanhthu_thang']) ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Đơn chờ xác nhận</div><div class="v text-warning"><?= (int)$s['cho_xac_nhan'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Đơn đang xử lý / giao</div><div class="v"><?= (int)$s['dang_giao'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Khách hàng</div><div class="v"><?= (int)$s['khach_hang'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Sản phẩm đang bán</div><div class="v"><?= (int)$s['san_pham'] ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="stat"><div class="l">Sản phẩm sắp hết (≤ 5)</div><div class="v text-danger"><?= (int)$s['sap_het'] ?></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="card-box">
    <div class="d-flex justify-content-between mb-2"><h2 class="h6 mb-0">Đơn hàng mới nhất</h2><a href="<?= url('admin/donhang/index.php') ?>">Xem tất cả</a></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mã đơn</th><th>Người nhận</th><th>Tổng</th><th>Trạng thái</th></tr></thead><tbody>
    <?php foreach ($recent as $o): ?><tr><td><a href="<?= url('admin/donhang/detail.php?id=' . $o['MaDonHang']) ?>"><?= e($o['MaDonHangCode']) ?></a></td><td><?= e($o['HoTenNguoiNhan']) ?></td><td><?= money($o['TongThanhToan']) ?></td><td><?= badge($o['TrangThai']) ?></td></tr><?php endforeach; ?>
    <?php if (!$recent): ?><tr><td colspan="4" class="text-center text-muted py-3">Chưa có đơn hàng.</td></tr><?php endif; ?>
    </tbody></table></div>
  </div></div>
  <div class="col-lg-5"><div class="card-box">
    <div class="d-flex justify-content-between mb-2"><h2 class="h6 mb-0">Cần nhập thêm hàng</h2><a href="<?= url('admin/kho/index.php') ?>">Vào kho</a></div>
    <table class="table mb-0"><tbody>
    <?php foreach ($low as $p): ?><tr><td><?= e($p['TenSanPham']) ?></td><td class="text-end"><span class="badge text-bg-<?= $p['SoLuongTon'] == 0 ? 'danger' : 'warning' ?>">Còn <?= $p['SoLuongTon'] ?></span></td></tr><?php endforeach; ?>
    <?php if (!$low): ?><tr><td class="text-center text-muted py-3">Tồn kho đều ổn.</td></tr><?php endif; ?>
    </tbody></table>
  </div></div>
</div>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
