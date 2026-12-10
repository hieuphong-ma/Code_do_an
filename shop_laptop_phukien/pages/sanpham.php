<?php
require_once __DIR__ . '/../config/app.php';
require_once ROOT_PATH . '/includes/product_card.php';
$f = [
    'visible' => true,
    'q' => get('q'),
    'danhmuc' => (int)get('danhmuc'),
    'min' => get('min'),
    'max' => get('max'),
    'ram' => get('ram'),
    'vga' => '', // bộ lọc VGA cũ đã bỏ, thay bằng vga_hang + vga_dong
    'ssd' => get('ssd'),
    'hang' => get('hang'),
    'cpu_hang' => get('cpu_hang'),
    'cpu_dong' => get('cpu_dong'),
    'vga_hang' => get('vga_hang'),
    'vga_dong' => get('vga_dong'),
    'sort' => get('sort', 'moi')
];

// ===== Lọc hãng laptop / CPU / GPU =====
if (!function_exists('laptop_has')) {
    function laptop_has(string $text, array $keywords): bool {
        foreach ($keywords as $kw) {
            if ($kw !== '' && preg_match('/(?<![\p{L}\p{N}])' . preg_quote($kw, '/') . '/iu', $text)) return true;
        }
        return false;
    }
}
if (!function_exists('laptop_match')) {
    function laptop_match(array $row, array $f): bool {
        $name = (string)($row['TenSanPham'] ?? '');
        if ($f['hang'] !== '' && !laptop_has($name, [$f['hang']])) return false;
        if ($f['cpu_hang'] !== '') {
            $kws = $f['cpu_hang'] === 'Intel' ? ['Intel', 'Core', 'Celeron', 'Pentium'] : ['AMD', 'Ryzen', 'Athlon'];
            if (!laptop_has($name, $kws)) return false;
        }
        if ($f['cpu_dong'] !== '') {
            $pool = $f['cpu_hang'] !== '' ? (LAPTOP_CPU_DONG[$f['cpu_hang']] ?? []) : array_merge(...array_values(LAPTOP_CPU_DONG));
            if (isset($pool[$f['cpu_dong']]) && !laptop_has($name, [$pool[$f['cpu_dong']]])) return false;
        }
        if ($f['vga_hang'] !== '') {
            $map = [
                'NVIDIA' => ['NVIDIA', 'GeForce', 'RTX', 'GTX', 'Quadro'],
                'AMD'    => ['Radeon', 'Vega'],
                'Intel'  => ['Iris', 'UHD', 'Intel Arc', 'HD Graphics'],
            ];
            if (!laptop_has($name, $map[$f['vga_hang']] ?? [])) return false;
        }
        if ($f['vga_dong'] !== '') {
            $pool = $f['vga_hang'] !== '' ? (LAPTOP_VGA_DONG[$f['vga_hang']] ?? []) : array_merge(...array_values(LAPTOP_VGA_DONG));
            if (isset($pool[$f['vga_dong']]) && !laptop_has($name, [$pool[$f['vga_dong']]])) return false;
        }
        return true;
    }
}

$extraKeys = ['hang', 'cpu_hang', 'cpu_dong', 'vga_hang', 'vga_dong'];
foreach ($extraKeys as $k) $f[$k] = (string)$f[$k];
$hasExtra = false;
foreach ($extraKeys as $k) if ($f[$k] !== '') $hasExtra = true;
$curPage = max(1, (int)get('page', 1));

if ($hasExtra) {
    $base = $f;
    foreach ($extraKeys as $k) $base[$k] = '';
    $all = [];
    $p = 1;
    do {
        $r = SanPham::search($base, $p);
        $all = array_merge($all, $r['rows']);
        $p++;
    } while ($p <= (int)$r['pages'] && $p <= 100);
    $all = array_values(array_filter($all, fn($row) => laptop_match($row, $f)));
    $total = count($all);
    $pages = max(1, (int)ceil($total / PER_PAGE));
    $curPage = min($curPage, $pages);
    $res = ['rows' => array_slice($all, ($curPage - 1) * PER_PAGE, PER_PAGE), 'total' => $total, 'page' => $curPage, 'pages' => $pages];
} else {
    $res = SanPham::search($f, $curPage);
}
$cats = DanhMuc::all(true);
$curCat = $f['danhmuc'] ? DanhMuc::find($f['danhmuc']) : null;
$pageTitle = $curCat ? $curCat['TenDanhMuc'] : ($f['q'] !== '' ? 'Tìm "' . $f['q'] . '"' : 'Tất cả sản phẩm');
$keep = array_filter([
    'q' => $f['q'],
    'danhmuc' => $f['danhmuc'],
    'min' => $f['min'],
    'max' => $f['max'],
    'ram' => $f['ram'],
    'ssd' => $f['ssd'],
    'hang' => $f['hang'],
    'cpu_hang' => $f['cpu_hang'],
    'cpu_dong' => $f['cpu_dong'],
    'vga_hang' => $f['vga_hang'],
    'vga_dong' => $f['vga_dong'],
    'sort' => $f['sort']
], fn($v) => $v !== '' && $v !== 0);
include ROOT_PATH . '/includes/header.php';
?>

<!-- Nhúng Bootstrap 5 & Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
  /* Đồng bộ bảng màu */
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
    --tz-success: #059669;
  }

  .tz-shop-wrapper {
    background-color: var(--tz-paper) !important;
    font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif !important;
    min-height: 100vh;
    padding-bottom: 4rem;
  }

  /* Sidebar Filter */
  .tz-sidebar {
    background: #FFFFFF !important;
    border: 1px solid var(--tz-line) !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 12px -4px rgba(10, 102, 194, 0.05) !important;
    position: sticky;
    top: 90px;
    padding: 1.5rem;
  }
  
  .tz-filter-group {
    margin-bottom: 1.25rem;
  }
  .tz-filter-title {
    font-size: 0.85rem !important;
    font-weight: 700 !important;
    color: var(--tz-black) !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    margin-bottom: 0.5rem !important;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .tz-filter-title i {
    color: var(--tz-sea) !important;
  }
  
  /* Custom Select & Input */
  .tz-sidebar .form-select, .tz-sidebar .form-control {
    border: 1px solid var(--tz-line) !important;
    border-radius: 8px !important;
    padding: 0.5rem 0.75rem !important;
    font-size: 0.9rem !important;
    background-color: #FCFDFF !important;
    color: var(--tz-ink) !important;
    transition: all 0.2s !important;
  }
  .tz-sidebar .form-select:focus, .tz-sidebar .form-control:focus {
    border-color: var(--tz-sea) !important;
    box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1) !important;
    background-color: #FFF !important;
  }
  .tz-sidebar .form-select:disabled {
    background-color: #F1F5F9 !important;
    color: var(--tz-mute) !important;
    cursor: not-allowed;
  }

  /* Danh mục list */
  .tz-cat-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .tz-cat-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    color: var(--tz-slate);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.15s;
  }
  .tz-cat-list a:hover {
    background: var(--tz-sea-soft);
    color: var(--tz-sea);
  }
  .tz-cat-list a.active {
    background: var(--tz-sea);
    color: #FFF;
    font-weight: 600;
  }
  .tz-cat-list a .badge {
    background: rgba(0,0,0,0.05);
    color: inherit;
    font-weight: 600;
    border-radius: 99px;
    padding: 0.2rem 0.5rem;
    font-size: 0.75rem;
  }
  .tz-cat-list a.active .badge {
    background: rgba(255,255,255,0.2);
  }

  /* Nút Apply */
  .tz-btn-apply {
    background-color: var(--tz-sea) !important;
    color: white !important;
    border: 1px solid var(--tz-sea) !important;
    font-weight: 600 !important;
    border-radius: 8px !important;
    padding: 0.6rem 1rem !important;
    transition: all 0.2s !important;
  }
  .tz-btn-apply:hover {
    background-color: var(--tz-sea-dark) !important;
  }

  /* Tiêu đề trang */
  .tz-page-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--tz-line);
  }
  .tz-page-head h1 {
    font-family: "Space Grotesk", sans-serif !important;
    font-weight: 700 !important;
    font-size: 1.75rem !important;
    color: var(--tz-black) !important;
    margin: 0 !important;
  }
  .tz-page-head .count {
    color: var(--tz-slate) !important;
    font-size: 0.95rem !important;
  }

  /* Grid sản phẩm */
  .tz-product-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 cột */
    gap: 1.25rem;
  }
  @media (max-width: 1200px) {
    .tz-product-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 768px) {
    .tz-product-grid { grid-template-columns: 1fr; }
    .tz-sidebar { position: static; margin-bottom: 1.5rem; }
  }

  /* Làm đẹp Product Card mặc định (nếu file product_card.php đang dùng Bootstrap cũ) */
  .tz-product-grid .card {
    border: 1px solid var(--tz-line) !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    transition: all 0.25s ease !important;
    height: 100% !important;
  }
  .tz-product-grid .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(10, 102, 194, 0.15) !important;
    border-color: var(--tz-sea-line) !important;
  }
  .tz-product-grid .card-img-top {
    aspect-ratio: 1/1;
    object-fit: cover;
    background: var(--tz-paper);
  }
  .tz-product-grid .card-body {
    padding: 1rem !important;
    display: flex;
    flex-direction: column;
  }
  .tz-product-grid .card-title {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    color: var(--tz-black) !important;
    line-height: 1.4;
    margin-bottom: 0.5rem;
  }
  .tz-product-grid .price {
    font-family: "Space Grotesk", sans-serif !important;
    font-size: 1.15rem !important;
    font-weight: 700 !important;
    color: var(--tz-sea) !important;
    margin-top: auto;
  }
  .tz-product-grid .btn-outline-primary {
    color: var(--tz-sea);
    border-color: var(--tz-sea-line);
    font-weight: 600;
    font-size: 0.85rem;
    border-radius: 8px;
    margin-top: 0.75rem;
  }
  .tz-product-grid .btn-outline-primary:hover {
    background-color: var(--tz-sea);
    border-color: var(--tz-sea);
    color: #FFF;
  }

  /* Empty state */
  .tz-empty {
    background: #FFF;
    border: 1px solid var(--tz-line);
    border-radius: 14px;
    padding: 4rem 2rem;
    text-align: center;
  }
  .tz-empty .icon-wrap {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: var(--tz-sea-soft);
    color: var(--tz-sea);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 1rem;
  }
</style>

<div class="tz-shop-wrapper">
  <div class="container" style="margin-top: 2rem;">
    <div class="row g-4">
      
      <!-- CỘT TRÁI: SIDEBAR BỘ LỌC -->
      <aside class="col-lg-3">
        <div class="tz-sidebar">
          
          <!-- Danh mục -->
          <div class="tz-filter-group">
            <div class="tz-filter-title"><i class="bi bi-grid-3x3-gap-fill"></i> Danh mục</div>
            <ul class="tz-cat-list">
              <li><a class="<?= !$f['danhmuc'] ? 'active' : '' ?>" href="?">Tất cả</a></li>
              <?php foreach ($cats as $c): ?>
                <li>
                  <a class="<?= $f['danhmuc'] == $c['MaDanhMuc'] ? 'active' : '' ?>" href="?danhmuc=<?= (int)$c['MaDanhMuc'] ?>">
                    <?= e($c['TenDanhMuc']) ?> 
                    <span class="badge"><?= (int)$c['SoSP'] ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <hr class="my-4 text-muted">

          <!-- Form Lọc Chi Tiết -->
          <form method="get">
            <input type="hidden" name="danhmuc" value="<?= $f['danhmuc'] ?: '' ?>">
            <input type="hidden" name="q" value="<?= e($f['q']) ?>">

            <!-- Hãng laptop -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-laptop"></i> Hãng laptop</label>
              <select class="form-select form-select-sm" name="hang">
                <option value="">Tất cả hãng</option>
                <?php foreach (LAPTOP_HANG as $v): ?>
                  <option value="<?= e($v) ?>" <?= $f['hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Hãng CPU -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-cpu"></i> Hãng CPU</label>
              <select class="form-select form-select-sm" name="cpu_hang">
                <option value="">Intel &amp; AMD</option>
                <?php foreach (LAPTOP_CPU_HANG as $v): ?>
                  <option value="<?= e($v) ?>" <?= $f['cpu_hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Dòng CPU -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-cpu-fill"></i> Dòng CPU</label>
              <select class="form-select form-select-sm" name="cpu_dong" data-selected="<?= e($f['cpu_dong']) ?>" <?= $f['cpu_hang'] ? '' : 'disabled' ?>>
                <option value="">Chọn hãng CPU trước</option>
              </select>
            </div>

            <!-- Hãng VGA -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-gpu-card"></i> Hãng Card đồ họa</label>
              <select class="form-select form-select-sm" name="vga_hang">
                <option value="">Tất cả hãng GPU</option>
                <?php foreach (LAPTOP_VGA_HANG as $v): ?>
                  <option value="<?= e($v) ?>" <?= $f['vga_hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Dòng VGA -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-gpu-card-fill"></i> Dòng Card đồ họa</label>
              <select class="form-select form-select-sm" name="vga_dong" data-selected="<?= e($f['vga_dong']) ?>" <?= $f['vga_hang'] ? '' : 'disabled' ?>>
                <option value="">Chọn hãng GPU trước</option>
              </select>
            </div>

            <!-- RAM & SSD -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-memory"></i> RAM</label>
              <select class="form-select form-select-sm" name="ram">
                <option value="">Tất cả RAM</option>
                <?php foreach (LAPTOP_RAM as $v): ?>
                  <option value="<?= e($v) ?>" <?= $f['ram'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-device-hdd"></i> Ổ cứng SSD</label>
              <select class="form-select form-select-sm" name="ssd">
                <option value="">Tất cả SSD</option>
                <?php foreach (LAPTOP_SSD as $v): ?>
                  <option value="<?= e($v) ?>" <?= $f['ssd'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Khoảng giá -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-cash-coin"></i> Khoảng giá (₫)</label>
              <div class="input-group input-group-sm">
                <input class="form-control" type="number" min="0" name="min" placeholder="Từ" value="<?= e($f['min']) ?>">
                <span class="input-group-text bg-transparent px-1 border-0 text-muted">-</span>
                <input class="form-control" type="number" min="0" name="max" placeholder="Đến" value="<?= e($f['max']) ?>">
              </div>
            </div>

            <!-- Sắp xếp -->
            <div class="tz-filter-group">
              <label class="tz-filter-title"><i class="bi bi-sort-down"></i> Sắp xếp</label>
              <select class="form-select form-select-sm" name="sort">
                <?php foreach (['moi' => 'Mới nhất', 'gia_tang' => 'Giá tăng dần', 'gia_giam' => 'Giá giảm dần', 'ten' => 'Tên A–Z'] as $k => $v): ?>
                  <option value="<?= $k ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <button type="submit" class="tz-btn-apply w-100 mt-2">
              <i class="bi bi-funnel me-1"></i> Áp dụng bộ lọc
            </button>
          </form>
        </div>
      </aside>

      <!-- CỘT PHẢI: DANH SÁCH SẢN PHẨM -->
      <section class="col-lg-9">
        
        <!-- Page Header -->
        <div class="tz-page-head">
          <h1><?= e($pageTitle) ?></h1>
          <span class="count"><strong><?= $res['total'] ?></strong> sản phẩm</span>
        </div>

        <?php if ($res['rows']): ?>
          
          <!-- Grid sản phẩm -->
          <div class="tz-product-grid">
            <?php foreach ($res['rows'] as $p) product_card($p); ?>
          </div>

          <!-- Phân trang -->
          <div class="mt-4 d-flex justify-content-center">
            <?= paginate_html($res['page'], $res['pages'], $keep) ?>
          </div>

        <?php else: ?>
          
          <!-- Empty state -->
          <div class="tz-empty">
            <div class="icon-wrap"><i class="bi bi-search"></i></div>
            <h4 class="fw-bold text-tz-black mb-2">Không tìm thấy sản phẩm</h4>
            <p class="text-muted mb-4">Rất tiếc, không có sản phẩm nào phù hợp với bộ lọc hiện tại của bạn.</p>
            <a href="?" class="tz-btn-apply d-inline-flex align-items-center px-4">
              <i class="bi bi-arrow-counterclockwise me-2"></i> Xóa bộ lọc
            </a>
          </div>

        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<script>
(function () {
  var CPU = <?= json_encode(array_map('array_keys', LAPTOP_CPU_DONG), JSON_UNESCAPED_UNICODE) ?>;
  var GPU = <?= json_encode(array_map('array_keys', LAPTOP_VGA_DONG), JSON_UNESCAPED_UNICODE) ?>;

  function bind(brandName, lineName, data, allText, hintText) {
    var brand = document.querySelector('select[name="' + brandName + '"]');
    var line = document.querySelector('select[name="' + lineName + '"]');
    if (!brand || !line) return;
    
    function fill(selected) {
      var list = data[brand.value] || [];
      line.innerHTML = '';
      var first = document.createElement('option');
      first.value = '';
      first.textContent = list.length ? allText : hintText;
      line.appendChild(first);
      list.forEach(function (name) {
        var o = document.createElement('option');
        o.value = name;
        o.textContent = name;
        if (name === selected) o.selected = true;
        line.appendChild(o);
      });
      line.disabled = list.length === 0;
    }
    brand.addEventListener('change', function () { fill(''); });
    fill(line.getAttribute('data-selected') || '');
  }

  bind('cpu_hang', 'cpu_dong', CPU, 'Tất cả dòng CPU', 'Chọn hãng CPU trước');
  bind('vga_hang', 'vga_dong', GPU, 'Tất cả dòng GPU', 'Chọn hãng GPU trước');
})();
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>