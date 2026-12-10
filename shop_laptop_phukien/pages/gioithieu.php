<?php
require_once __DIR__ . '/../config/app.php';
$pageTitle = 'Giới thiệu';
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Sử dụng biến riêng để tránh xung đột */
  :root {
    --tz-black: #0B0F14;
    --tz-ink: #111827;
    --tz-slate: #475569;
    --tz-mute: #94A3B8;
    --tz-line: #E5E9F0;
    --tz-white: #FFFFFF;
    --tz-paper: #F7FAFF;
    --tz-sea: #0A66C2;
    --tz-sea-dark: #084F97;
    --tz-sea-soft: #E6F0FF;
    --tz-sea-line: #BFD7F5;
  }

  .tz-about-wrapper {
    background-color: var(--tz-paper) !important;
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif !important;
    min-height: 100vh;
    padding-bottom: 4rem;
  }

  /* Hero Section - Sáng màu, an toàn tuyệt đối */
  .tz-hero-light {
    background: linear-gradient(180deg, #92c1ff 0%, #a1c5fa 100%) !important;
    border-bottom: 1px solid var(--tz-sea-line) !important;
    padding: 5rem 0 7rem !important; /* Padding lớn để tạo không gian */
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  
  .tz-hero-light h1 {
    font-family: "Space Grotesk", sans-serif !important;
    font-weight: 700 !important;
    font-size: 3rem !important;
    color: var(--tz-black) !important;
    letter-spacing: -1.5px !important;
    margin-bottom: 1.5rem !important;
  }

  .tz-hero-light .lead {
    font-size: 1.15rem !important;
    color: var(--tz-slate) !important;
    max-width: 700px !important;
    margin: 0 auto !important;
    line-height: 1.7 !important;
  }

  .tz-hero-light .badge-hero {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--tz-sea-soft) !important;
    border: 1px solid var(--tz-sea-line) !important;
    color: var(--tz-sea) !important;
    padding: 0.5rem 1.25rem;
    border-radius: 99px;
    font-size: 0.9rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
  }

  /* Khối nội dung nổi lên trên Hero */
  .tz-content-box {
    background: #FFFFFF !important;
    border: 1px solid var(--tz-line) !important;
    border-radius: 16px !important;
    padding: 3rem !important;
    margin-top: -4rem !important; /* Đẩy lên đè vào Hero */
    position: relative;
    z-index: 10;
    box-shadow: 0 16px 40px -12px rgba(10, 102, 194, 0.15) !important;
  }

  .tz-title {
    font-family: "Space Grotesk", sans-serif !important;
    font-weight: 700 !important;
    font-size: 1.6rem !important;
    color: var(--tz-black) !important;
    margin-bottom: 1.25rem !important;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }
  .tz-title::before {
    content: '' !important;
    display: block !important;
    width: 5px !important;
    height: 26px !important;
    background: var(--tz-sea) !important;
    border-radius: 3px !important;
  }

  .tz-content-box p {
    font-size: 1.05rem !important;
    line-height: 1.8 !important;
    color: var(--tz-ink) !important;
    margin-bottom: 1.25rem !important;
  }

  /* Thẻ Perks */
  .tz-perk-card {
    background: #FFFFFF !important;
    border: 1px solid var(--tz-line) !important;
    border-radius: 16px !important;
    padding: 2rem !important;
    height: 100% !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02) !important;
  }
  .tz-perk-card:hover {
    border-color: var(--tz-sea) !important;
    transform: translateY(-5px) !important;
    box-shadow: 0 12px 24px -8px rgba(10, 102, 194, 0.2) !important;
  }
  
  .tz-perk-card .icon-wrap {
    width: 64px !important;
    height: 64px !important;
    border-radius: 14px !important;
    background: var(--tz-sea-soft) !important;
    color: var(--tz-sea) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1.8rem !important;
    margin-bottom: 1.25rem !important;
  }
  
  .tz-perk-card h3 {
    font-size: 1.2rem !important;
    font-weight: 700 !important;
    color: var(--tz-black) !important;
    margin-bottom: 0.75rem !important;
  }
  
  .tz-perk-card p {
    font-size: 0.95rem !important;
    color: var(--tz-slate) !important;
    line-height: 1.6 !important;
    margin: 0 !important;
  }

  /* Danh sách tính năng */
  .tz-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  .tz-list li {
    display: flex !important;
    align-items: flex-start !important;
    gap: 0.75rem !important;
    padding: 0.85rem 0 !important;
    border-bottom: 1px dashed var(--tz-line) !important;
    font-size: 1rem !important;
    color: var(--tz-ink) !important;
  }
  .tz-list li:last-child {
    border-bottom: 0 !important;
  }
  .tz-list li i {
    color: var(--tz-sea) !important;
    font-size: 1.2rem !important;
    margin-top: 2px !important;
  }

  /* Nút CTA */
  .tz-btn-cta {
    display: inline-flex !important;
    align-items: center !important;
    gap: 0.75rem !important;
    background: var(--tz-sea) !important;
    color: white !important;
    font-weight: 700 !important;
    font-size: 1.1rem !important;
    padding: 1rem 2.5rem !important;
    border-radius: 12px !important;
    text-decoration: none !important;
    transition: all 0.2s !important;
    border: 2px solid var(--tz-sea) !important;
  }
  .tz-btn-cta:hover {
    background: var(--tz-sea-dark) !important;
    border-color: var(--tz-sea-dark) !important;
    color: white !important;
    transform: translateY(-2px) !important;
  }
</style>

<div class="tz-about-wrapper">

  <!-- Hero Section (Nền sáng) -->
  <section class="tz-hero-light">
    <div class="container" style="border-radius: 20px; padding: 20px;">
      <span class="badge-hero"><i class="bi bi-stars"></i> Về chúng tôi</span>
      <h1>Chào mừng đến với <?= APP_NAME ?></h1>
      <p class="lead">
        Chúng tôi bán laptop và phụ kiện công nghệ chính hãng cho học sinh, sinh viên, dân văn phòng và game thủ. 
        Sứ mệnh của chúng tôi là mang công nghệ chất lượng đến tay mọi người với giá cả hợp lý và dịch vụ tận tâm.
      </p>
    </div>
  </section>

  <!-- Nội dung chính -->
  <div class="container" style="max-width: 1000px;">
    
    <!-- Khối đè lên Hero -->
    <div class="tz-content-box">
      <h2 class="tz-title">Cam kết của chúng tôi</h2>
      <p>
        Mỗi sản phẩm đều có giá niêm yết rõ ràng, thông tin bảo hành minh bạch và được kiểm tra kỹ trước khi giao. 
        Nếu sản phẩm lỗi do nhà sản xuất, bạn được đổi mới trong <strong class="text-primary" style="color: var(--tz-sea) !important;">7 ngày đầu</strong>.
      </p>
      <p>
        Chúng tôi tin rằng một chiếc laptop tốt không chỉ là thông số kỹ thuật mạnh mẽ, mà còn là sự đồng hành 
        tin cậy trong suốt quá trình học tập, làm việc và giải trí của bạn. Mỗi khách hàng đến với chúng tôi đều 
        được tư vấn tận tình để chọn đúng sản phẩm phù hợp nhất.
      </p>
    </div>

    <!-- 3 Thẻ Perks -->
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="tz-perk-card">
          <div class="icon-wrap"><i class="bi bi-patch-check-fill"></i></div>
          <h3>Chính hãng 100%</h3>
          <p>Nguồn nhập có hóa đơn, bảo hành chính thức từ nhà sản xuất, không bán hàng giả hàng nhái.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="tz-perk-card">
          <div class="icon-wrap"><i class="bi bi-truck"></i></div>
          <h3>Giao tận nhà</h3>
          <p>Giao hàng toàn quốc từ 1–3 ngày. Kiểm tra máy trước khi thanh toán, miễn phí đổi trả nếu lỗi.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="tz-perk-card">
          <div class="icon-wrap"><i class="bi bi-headset"></i></div>
          <h3>Tư vấn thật</h3>
          <p>Đội ngũ tư vấn am hiểu công nghệ, giúp bạn chọn đúng cấu hình phù hợp với nhu cầu và ngân sách.</p>
        </div>
      </div>
    </div>

    <!-- 2 Khối Danh sách -->
    <div class="row g-4 mt-4">
      <div class="col-lg-6">
        <div class="tz-perk-card" style="padding: 2.5rem !important;">
          <h2 class="tz-title">Vì sao chọn <?= APP_NAME ?>?</h2>
          <ul class="tz-list">
            <li><i class="bi bi-check-circle-fill"></i> Giá niêm yết minh bạch, không phụ phí ẩn</li>
            <li><i class="bi bi-check-circle-fill"></i> Sản phẩm được kiểm tra kỹ trước khi giao</li>
            <li><i class="bi bi-check-circle-fill"></i> Bảo hành chính hãng, hỗ trợ nhanh chóng</li>
            <li><i class="bi bi-check-circle-fill"></i> Đổi mới trong 7 ngày nếu lỗi nhà sản xuất</li>
            <li><i class="bi bi-check-circle-fill"></i> Hỗ trợ trả góp 0% qua thẻ tín dụng</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="tz-perk-card" style="padding: 2.5rem !important;">
          <h2 class="tz-title">Dịch vụ hậu mãi</h2>
          <ul class="tz-list">
            <li><i class="bi bi-shield-check"></i> Bảo hành theo tiêu chuẩn nhà sản xuất</li>
            <li><i class="bi bi-gear-fill"></i> Miễn phí vệ sinh, tra keo tản nhiệt định kỳ</li>
            <li><i class="bi bi-chat-dots-fill"></i> Hỗ trợ kỹ thuật qua hotline và chat trực tuyến</li>
            <li><i class="bi bi-arrow-repeat"></i> Hỗ trợ nâng cấp RAM, SSD chính hãng</li>
            <li><i class="bi bi-cash-coin"></i> Thu cũ đổi mới với giá ưu đãi</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5 pt-3">
      <h2 class="tz-title" style="justify-content: center; font-size: 2rem !important;">Sẵn sàng khám phá?</h2>
      <p style="color: var(--tz-slate) !important; font-size: 1.1rem !important; margin-bottom: 2rem !important;">
        Hàng trăm mẫu laptop và phụ kiện chính hãng đang chờ bạn. Đặt hàng ngay hôm nay!
      </p>
      <a href="<?= url('pages/sanpham.php') ?>" class="tz-btn-cta">
        <i class="bi bi-bag-check"></i> Khám phá sản phẩm ngay
      </a>
    </div>

  </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>