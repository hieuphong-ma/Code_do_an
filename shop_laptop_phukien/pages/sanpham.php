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
// Lọc dựa trên TÊN sản phẩm (tên đã ghi đủ hãng, CPU, VGA, ví dụ "... Core i7-13650HX ... RTX 4060 8GB").
if (!function_exists('laptop_has')) {
    // true nếu $text chứa một trong các từ khóa (không phân biệt hoa thường, từ khóa phải bắt đầu ở đầu từ)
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
    // Lấy toàn bộ kết quả theo các bộ lọc cũ (danh mục, giá, RAM, SSD...), rồi lọc tiếp bằng PHP và tự chia trang.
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
<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3">
      <div class="box mb-3">
        <h2 class="h6">Danh mục</h2>
        <div class="list-group list-group-flush">
          <a class="list-group-item list-group-item-action px-0 <?= !$f['danhmuc'] ? 'fw-bold' : '' ?>" href="?">Tất cả</a>
          <?php foreach ($cats as $c): ?>
            <a class="list-group-item list-group-item-action px-0 <?= $f['danhmuc'] == $c['MaDanhMuc'] ? 'fw-bold text-primary' : '' ?>" href="?danhmuc=<?= (int)$c['MaDanhMuc'] ?>"><?= e($c['TenDanhMuc']) ?> <small class="text-muted">(<?= (int)$c['SoSP'] ?>)</small></a>
          <?php endforeach; ?>
        </div>
      </div>
      <form class="box" method="get">
        <input type="hidden" name="danhmuc" value="<?= $f['danhmuc'] ?: '' ?>">
        <input type="hidden" name="q" value="<?= e($f['q']) ?>">

        <h2 class="h6">Hãng laptop</h2>
        <select class="form-select form-select-sm mb-3" name="hang">
          <option value="">Tất cả hãng</option>
          <?php foreach (LAPTOP_HANG as $v): ?>
            <option value="<?= e($v) ?>" <?= $f['hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>

        <h2 class="h6">Hãng CPU</h2>
        <select class="form-select form-select-sm mb-3" name="cpu_hang">
          <option value="">Intel &amp; AMD</option>
          <?php foreach (LAPTOP_CPU_HANG as $v): ?>
            <option value="<?= e($v) ?>" <?= $f['cpu_hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>

        <h2 class="h6">Dòng CPU</h2>
        <select class="form-select form-select-sm mb-3" name="cpu_dong" data-selected="<?= e($f['cpu_dong']) ?>" <?= $f['cpu_hang'] ? '' : 'disabled' ?>>
          <option value="">Chọn hãng CPU trước</option>
        </select>

        <h2 class="h6">Hãng card đồ họa</h2>
        <select class="form-select form-select-sm mb-3" name="vga_hang">
          <option value="">Tất cả hãng GPU</option>
          <?php foreach (LAPTOP_VGA_HANG as $v): ?>
            <option value="<?= e($v) ?>" <?= $f['vga_hang'] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select>

        <h2 class="h6">Dòng card đồ họa</h2>
        <select class="form-select form-select-sm mb-3" name="vga_dong" data-selected="<?= e($f['vga_dong']) ?>" <?= $f['vga_hang'] ? '' : 'disabled' ?>>
          <option value="">Chọn hãng GPU trước</option>
        </select>

        <?php foreach (['ram' => ['RAM', 'Tất cả RAM', LAPTOP_RAM], 'ssd' => ['Ổ cứng SSD', 'Tất cả SSD', LAPTOP_SSD]] as $name => [$label, $all, $opts]): ?>
          <h2 class="h6"><?= $label ?></h2>
          <select class="form-select form-select-sm mb-3" name="<?= $name ?>">
            <option value=""><?= $all ?></option>
            <?php foreach ($opts as $v): ?>
              <option value="<?= e($v) ?>" <?= $f[$name] === $v ? 'selected' : '' ?>><?= e($v) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endforeach; ?>
        <h2 class="h6">Khoảng giá (₫)</h2>
        <div class="input-group input-group-sm mb-3">
          <input class="form-control" type="number" min="0" name="min" placeholder="Từ" value="<?= e($f['min']) ?>">
          <input class="form-control" type="number" min="0" name="max" placeholder="Đến" value="<?= e($f['max']) ?>">
        </div>
        <h2 class="h6">Sắp xếp</h2>
        <select class="form-select form-select-sm mb-3" name="sort">
          <?php foreach (['moi' => 'Mới nhất', 'gia_tang' => 'Giá tăng dần', 'gia_giam' => 'Giá giảm dần', 'ten' => 'Tên A–Z'] as $k => $v): ?>
            <option value="<?= $k ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-brand btn-sm w-100">Áp dụng bộ lọc</button>
      </form>
    </aside>
    <section class="col-lg-9">
      <div class="d-flex justify-content-between align-items-end mb-3">
        <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
        <span class="text-muted small"><?= $res['total'] ?> sản phẩm</span>
      </div>
      <?php if ($res['rows']): ?>
        <div class="row g-3"><?php foreach ($res['rows'] as $p) product_card($p); ?></div>
        <div class="mt-4"><?= paginate_html($res['page'], $res['pages'], $keep) ?></div>
      <?php else: ?>
        <div class="box text-center py-5"><p class="mb-2">Không tìm thấy sản phẩm phù hợp.</p><a href="?" class="btn btn-outline-brand btn-sm">Xóa bộ lọc</a></div>
      <?php endif; ?>
    </section>
  </div>
</div>
<script>
(function () {
  var CPU = <?= json_encode(array_map('array_keys', LAPTOP_CPU_DONG), JSON_UNESCAPED_UNICODE) ?>;
  var GPU = <?= json_encode(array_map('array_keys', LAPTOP_VGA_DONG), JSON_UNESCAPED_UNICODE) ?>;

  // Chỉ cho chọn "dòng" sau khi đã chọn "hãng"; danh sách dòng đổi theo hãng.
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
