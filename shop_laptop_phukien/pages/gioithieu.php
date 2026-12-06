<?php
require_once __DIR__ . '/../config/app.php';
$pageTitle = 'Giới thiệu';
include ROOT_PATH . '/includes/header.php';
?>
<div class="container" style="max-width:860px">
  <div class="box">
    <h1 class="h3">Về <?= APP_NAME ?></h1>
    <p class="lead">Chúng tôi bán laptop và phụ kiện công nghệ chính hãng cho học sinh, sinh viên, dân văn phòng và game thủ.</p>
    <p>Mỗi sản phẩm đều có giá niêm yết rõ ràng, thông tin bảo hành minh bạch và được kiểm tra kỹ trước khi giao. Nếu sản phẩm lỗi do nhà sản xuất, bạn được đổi mới trong 7 ngày đầu.</p>
    <div class="row g-3 mt-2">
      <div class="col-md-4"><div class="perk"><i class="bi bi-patch-check"></i><div><b>Chính hãng</b><span>Nguồn nhập có hóa đơn</span></div></div></div>
      <div class="col-md-4"><div class="perk"><i class="bi bi-truck"></i><div><b>Giao tận nhà</b><span>Toàn quốc 1–3 ngày</span></div></div></div>
      <div class="col-md-4"><div class="perk"><i class="bi bi-headset"></i><div><b>Tư vấn thật</b><span>Chọn đúng cấu hình cần dùng</span></div></div></div>
    </div>
  </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
