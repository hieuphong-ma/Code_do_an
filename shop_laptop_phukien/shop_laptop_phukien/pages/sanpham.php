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
    'vga' => get('vga'),
    'ssd' => get('ssd'),
    'sort' => get('sort', 'moi')
];
$res = SanPham::search($f, max(1, (int)get('page', 1)));
$cats = DanhMuc::all(true);
$curCat = $f['danhmuc'] ? DanhMuc::find($f['danhmuc']) : null;
$pageTitle = $curCat ? $curCat['TenDanhMuc'] : ($f['q'] !== '' ? 'Tìm "' . $f['q'] . '"' : 'Tất cả sản phẩm');
$keep = array_filter([
    'q' => $f['q'],
    'danhmuc' => $f['danhmuc'],
    'min' => $f['min'],
    'max' => $f['max'],
    'ram' => $f['ram'],
    'vga' => $f['vga'],
    'ssd' => $f['ssd'],
    'sort' => $f['sort']
], fn($v) => $v !== '' && $v !== 0);
include ROOT_PATH . '/includes/header.php';
?>
<div class="container">
  <div class="row g-4">
    <aside class="col-lg-3">
      <form class="box" method="get">
        <hr>


</select>
        <h2 class="h6">Danh mục</h2>
        <div class="list-group list-group-flush mb-3">
          <a class="list-group-item list-group-item-action px-0 <?= !$f['danhmuc'] ? 'fw-bold' : '' ?>" href="?">Tất cả</a>
          <?php foreach ($cats as $c): ?>
            <a class="list-group-item list-group-item-action px-0 <?= $f['danhmuc'] == $c['MaDanhMuc'] ? 'fw-bold text-primary' : '' ?>" href="?danhmuc=<?= $c['MaDanhMuc'] ?>"><?= e($c['TenDanhMuc']) ?> <small class="text-muted">(<?= $c['SoSP'] ?>)</small></a>
          <?php endforeach; ?>
          <h2 class="h6">RAM</h2>
<select class="form-select form-select-sm mb-3" name="ram">
    <option value="">Tất cả RAM</option>
    <?php foreach (['8GB', '16GB', '32GB', '64GB'] as $v): ?>
        <option value="<?= $v ?>"
            <?= $f['ram'] === $v ? 'selected' : '' ?>>
            <?= $v ?>
        </option>
    <?php endforeach; ?>
</select>

<h2 class="h6">Card đồ họa (VGA)</h2>
<select class="form-select form-select-sm mb-3" name="vga">
    <option value="">Tất cả VGA</option>
    <?php foreach ([
        'Onboard',
        'RTX 3050',
        'RTX 4050',
        'RTX 4060',
        'RTX 4070'
    ] as $v): ?>
        <option value="<?= $v ?>"
            <?= $f['vga'] === $v ? 'selected' : '' ?>>
            <?= $v ?>
        </option>
    <?php endforeach; ?>
</select>

<h2 class="h6">Ổ cứng SSD</h2>
<select class="form-select form-select-sm mb-3" name="ssd">
    <option value="">Tất cả SSD</option>
    <?php foreach (['256GB', '512GB', '1TB', '2TB'] as $v): ?>
        <option value="<?= $v ?>"
            <?= $f['ssd'] === $v ? 'selected' : '' ?>>
            <?= $v ?>
        </option>
    <?php endforeach; ?>
        </div>
        <input type="hidden" name="danhmuc" value="<?= $f['danhmuc'] ?: '' ?>">
        <input type="hidden" name="q" value="<?= e($f['q']) ?>">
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
<?php include ROOT_PATH . '/includes/footer.php'; ?>
