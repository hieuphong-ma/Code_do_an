<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$from = preg_match('/^\d{4}-\d{2}-\d{2}$/', get('from')) ? get('from') : date('Y-m-01');
$to   = preg_match('/^\d{4}-\d{2}-\d{2}$/', get('to')) ? get('to') : date('Y-m-d');
if ($from > $to) [$from, $to] = [$to, $from];
$byDay = DonHang::revenueByDay($from, $to);
$status = DonHang::statusCounts($from, $to);
$top = DonHang::topProducts($from, $to, 10);
$revenue = array_sum(array_column($byDay, 'DoanhThu'));
$orders = array_sum(array_column($byDay, 'SoDon'));
$profit = array_sum(array_column($top, 'LoiNhuan'));
$labels = array_map(fn($r) => date('d/m', strtotime($r['Ngay'])), $byDay);
$values = array_map(fn($r) => (float)$r['DoanhThu'], $byDay);
$adminTitle = 'Thống kê & báo cáo'; $active = 'thongke';
include ROOT_PATH . '/includes/admin_header.php';
?>
<form class="card-box mb-3 row g-2 align-items-end" method="get">
  <div class="col-md-3"><label class="form-label small">Từ ngày</label><input class="form-control" type="date" name="from" value="<?= e($from) ?>"></div>
  <div class="col-md-3"><label class="form-label small">Đến ngày</label><input class="form-control" type="date" name="to" value="<?= e($to) ?>"></div>
  <div class="col-md-3"><button class="btn btn-brand">Xem báo cáo</button></div>
</form>
<div class="row g-3 mb-3">
  <div class="col-md-4"><div class="stat"><div class="l">Doanh thu (đơn đã giao)</div><div class="v text-success"><?= money($revenue) ?></div></div></div>
  <div class="col-md-4"><div class="stat"><div class="l">Số đơn đã giao</div><div class="v"><?= $orders ?></div></div></div>
  <div class="col-md-4"><div class="stat"><div class="l">Lợi nhuận gộp (top 10 SP, ước tính)</div><div class="v"><?= money($profit) ?></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-8"><div class="card-box"><h2 class="h6">Doanh thu theo ngày</h2>
    <?php if ($byDay): ?><canvas id="chart" height="110"></canvas><?php else: ?><p class="text-muted mb-0">Chưa có đơn đã giao trong khoảng thời gian này.</p><?php endif; ?></div></div>
  <div class="col-lg-4"><div class="card-box"><h2 class="h6">Đơn hàng theo trạng thái</h2>
    <?php foreach (ORDER_STATUS as $k => [$l, $c]): ?><div class="d-flex justify-content-between py-1 border-bottom"><span><?= badge($k) ?></span><b><?= (int)($status[$k] ?? 0) ?></b></div><?php endforeach; ?></div></div>
  <div class="col-12"><div class="card-box p-0"><div class="p-3 pb-0"><h2 class="h6">Top sản phẩm bán chạy</h2></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Sản phẩm</th><th>Đã bán</th><th>Doanh thu</th><th>Lợi nhuận gộp</th></tr></thead><tbody>
    <?php foreach ($top as $t): ?><tr><td><?= e($t['Ten']) ?></td><td><?= $t['SoLuong'] ?></td><td><?= money($t['DoanhThu']) ?></td><td><?= money($t['LoiNhuan']) ?></td></tr><?php endforeach; ?>
    <?php if (!$top): ?><tr><td colspan="4" class="text-center text-muted py-3">Không có dữ liệu.</td></tr><?php endif; ?></tbody></table></div></div></div>
</div>
<?php
$extraScripts = '';
if ($byDay) {
    $extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
new Chart(document.getElementById("chart"),{type:"bar",data:{labels:' . json_encode($labels) . ',datasets:[{label:"Doanh thu (₫)",data:' . json_encode($values) . ',backgroundColor:"#1e6bff",borderRadius:4}]},
options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:function(v){return v.toLocaleString("vi-VN")}}}}}});</script>';
}
include ROOT_PATH . '/includes/admin_footer.php'; ?>
