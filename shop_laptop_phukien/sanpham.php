<?php
require_once __DIR__ . '/includes/functions.php';

$danhmuc = get_categories($pdo);

$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['danhmuc'] ?? 0);

$sql = "
    SELECT sp.*, dm.TenDanhMuc
    FROM SanPham sp
    JOIN DanhMuc dm
        ON sp.MaDanhMuc = dm.MaDanhMuc
    WHERE sp.TrangThai = 'HIEN'
      AND dm.TrangThai = 'HIEN'
";

$params = [];

if ($search !== '') {
    $sql .= " AND sp.TenSanPham LIKE ?";
    $params[] = '%' . $search . '%';
}

if ($category > 0) {
    $sql .= " AND sp.MaDanhMuc = ?";
    $params[] = $category;
}

$sql .= " ORDER BY sp.MaSanPham DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$sanpham = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Đồng bộ bảng màu với trang giỏ hàng & thanh toán */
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
    --tz-danger: #DC2626;
    --tz-danger-soft: #FEE2E2;
    --tz-success: #059669;
  }

  .tz-wrapper {
    background-color: var(--tz-paper);
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
    color: var(--tz-ink);
    min-height: 100vh;
    padding-bottom: 3rem;
  }

  /* Page Header */
  .tz-page-header {
    background: #fff;
    border-bottom: 1px solid var(--tz-line);
    padding: 2rem 0;
    margin-bottom: 2rem;
  }
  .tz-page-header h1 {
    font-family: "Space Grotesk", sans-serif;
    font-weight: 700;
    color: var(--tz-black);
    margin-bottom: 0.5rem;
    font-size: 2rem;
  }
  .tz-page-header p {
    color: var(--tz-slate);
    margin: 0;
  }

  /* Filter Box */
  .tz-filter {
    background: #fff;
    border: 1px solid var(--tz-line);
    border-radius: 14px;
    padding: 1.25rem;
    margin-bottom: 2rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.02);
  }
  .tz-filter .form-control,
  .tz-filter .form-select {
    border: 1px solid var(--tz-line);
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s;
  }
  .tz-filter .form-control:focus,
  .tz-filter .form-select:focus {
    border-color: var(--tz-sea);
    box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1);
  }
  .tz-filter .btn-search {
    background-color: var(--tz-sea);
    color: white;
    border: 1px solid var(--tz-sea);
    border-radius: 8px;
    font-weight: 600;
    padding: 0.6rem 1rem;
    transition: all 0.2s;
  }
  .tz-filter .btn-search:hover {
    background-color: var(--tz-sea-dark);
    border-color: var(--tz-sea-dark);
  }

  /* Product Card */
  .tz-product-card {
    background: #fff;
    border: 1px solid var(--tz-line);
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
  }
  .tz-product-card:hover {
    transform: translateY(-4px);
    border-color: var(--tz-sea-line);
    box-shadow: 0 12px 24px -8px rgba(10, 102, 194, 0.15);
  }
  .tz-product-card .img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    background: var(--tz-paper);
    overflow: hidden;
  }
  .tz-product-card .img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }
  .tz-product-card:hover .img-wrap img {
    transform: scale(1.05);
  }
  .tz-product-card .badge-cat {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(4px);
    color: var(--tz-sea);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.3rem 0.6rem;
    border-radius: 6px;
    border: 1px solid var(--tz-sea-line);
  }
  .tz-product-card .card-body {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    flex: 1;
  }
  .tz-product-card .product-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--tz-black);
    margin-bottom: 0.5rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.8em;
  }
  .tz-product-card .product-price {
    font-family: "Space Grotesk", sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--tz-sea);
    margin-bottom: 0.5rem;
  }
  .tz-product-card .product-stock {
    font-size: 0.8rem;
    color: var(--tz-mute);
    margin-bottom: 1rem;
  }
  .tz-product-card .product-stock .dot {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--tz-success);
    margin-right: 4px;
    vertical-align: middle;
  }
  .tz-product-card .product-stock.out .dot {
    background: var(--tz-danger);
  }
  .tz-product-card .btn-detail {
    margin-top: auto;
    background-color: #fff;
    color: var(--tz-sea);
    border: 1px solid var(--tz-sea-line);
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s;
  }
  .tz-product-card .btn-detail:hover {
    background-color: var(--tz-sea);
    color: #fff;
    border-color: var(--tz-sea);
  }

  /* Empty state */
  .tz-empty {
    background: #fff;
    border: 1px solid var(--tz-line);
    border-radius: 14px;
    padding: 4rem 2rem;
    text-align: center;
  }
  .tz-empty .ring {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--tz-sea-soft);
    color: var(--tz-sea);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
  }

  /* Utilities */
  .text-tz-black { color: var(--tz-black) !important; }
  .text-tz-sea { color: var(--tz-sea) !important; }
  .text-tz-danger { color: var(--tz-danger) !important; }
  .text-tz-success { color: var(--tz-success) !important; }
  .bg-tz-paper { background-color: var(--tz-paper) !important; }
</style>

<div class="tz-wrapper">

  <!-- Page Header -->
  <div class="tz-page-header">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb mb-0" style="font-size: 0.9rem;">
          <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-tz-slate"><i class="bi bi-arrow-left me-1"></i>Trang chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
        </ol>
      </nav>
      <h1>Danh sách sản phẩm</h1>
      <p>Tìm kiếm và khám phá các mẫu laptop, phụ kiện công nghệ chính hãng tại TECHZONE.</p>
    </div>
  </div>

  <div class="container">

    <!-- Filter Box -->
    <form method="GET" class="tz-filter">
      <div class="row g-3 align-items-center">
        <div class="col-md-6">
          <div class="position-relative">
            <input type="text" name="search" class="form-control ps-5" placeholder="Tìm kiếm sản phẩm (VD: RTX 4060, MacBook...)" value="<?= e($search) ?>">
            <i class="bi bi-search position-absolute text-muted" style="left: 1rem; top: 50%; transform: translateY(-50%);"></i>
          </div>
        </div>
        <div class="col-md-4">
          <select name="danhmuc" class="form-select">
            <option value="0">Tất cả danh mục</option>
            <?php foreach ($danhmuc as $dm): ?>
              <option value="<?= (int)$dm['MaDanhMuc'] ?>" <?= $category == $dm['MaDanhMuc'] ? 'selected' : '' ?>>
                <?= e($dm['TenDanhMuc']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-search w-100">
            <i class="bi bi-funnel me-1"></i> Lọc
          </button>
        </div>
      </div>
      <?php if ($search || $category): ?>
        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center" style="font-size: 0.9rem;">
          <span class="text-muted">
            Tìm thấy <strong class="text-tz-black"><?= count($sanpham) ?></strong> sản phẩm phù hợp
          </span>
          <a href="sanpham.php" class="text-decoration-none text-tz-danger fw-semibold">
            <i class="bi bi-x-circle me-1"></i> Xóa bộ lọc
          </a>
        </div>
      <?php endif; ?>
    </form>

    <!-- Danh sách sản phẩm -->
    <?php if (count($sanpham) > 0): ?>
      
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted" style="font-size: 0.9rem;">
          Hiển thị <strong class="text-tz-black"><?= count($sanpham) ?></strong> sản phẩm
        </span>
      </div>

      <div class="row g-4">
        <?php foreach ($sanpham as $sp): ?>
          <?php
          $img = !empty($sp['HinhAnh'])
              ? '/shop_laptop_phukien/' . ltrim($sp['HinhAnh'], '/')
              : '';
          $outOfStock = (int)$sp['SoLuongTon'] <= 0;
          ?>
          
          <div class="col-6 col-md-4 col-lg-3">
            <div class="tz-product-card">
              <a href="chitietsanpham.php?id=<?= (int)$sp['MaSanPham'] ?>" class="text-decoration-none">
                <div class="img-wrap">
                  <?php if ($img): ?>
                    <img src="<?= e($img) ?>" 
                         alt="<?= e($sp['TenSanPham']) ?>"
                         onerror="this.onerror=null;this.src='/shop_laptop_phukien/assets/images/no-image.jpg';">
                  <?php else: ?>
                    <img src="/shop_laptop_phukien/assets/images/no-image.jpg" alt="Không có ảnh">
                  <?php endif; ?>
                  <span class="badge-cat"><?= e($sp['TenDanhMuc']) ?></span>
                </div>
              </a>
              
              <div class="card-body">
                <a href="chitietsanpham.php?id=<?= (int)$sp['MaSanPham'] ?>" class="text-decoration-none">
                  <h6 class="product-title"><?= e($sp['TenSanPham']) ?></h6>
                </a>
                
                <div class="product-price"><?= format_price($sp['GiaBan']) ?></div>
                
                <div class="product-stock <?= $outOfStock ? 'out' : '' ?>">
                  <span class="dot"></span>
                  <?= $outOfStock ? 'Hết hàng' : 'Còn ' . (int)$sp['SoLuongTon'] . ' sản phẩm' ?>
                </div>
                
                <a href="chitietsanpham.php?id=<?= (int)$sp['MaSanPham'] ?>" class="btn btn-detail w-100">
                  <i class="bi bi-eye me-1"></i> Xem chi tiết
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php else: ?>
      
      <!-- Empty state -->
      <div class="tz-empty">
        <div class="ring">
          <i class="bi bi-search" style="font-size: 2rem;"></i>
        </div>
        <h4 class="fw-bold text-tz-black">Không tìm thấy sản phẩm</h4>
        <p class="text-muted mb-4">Rất tiếc, chúng tôi không tìm thấy sản phẩm nào phù hợp với bộ lọc của bạn.</p>
        <a href="sanpham.php" class="btn btn-search px-4">
          <i class="bi bi-arrow-counterclockwise me-1"></i> Xem tất cả sản phẩm
        </a>
      </div>

    <?php endif; ?>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>