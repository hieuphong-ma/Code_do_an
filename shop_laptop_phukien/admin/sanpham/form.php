<?php
require_once __DIR__ . '/../../config/app.php';
require_staff(true);
$id = (int)get('id');
$sp = $id ? SanPham::find($id) : null;
if ($id && !$sp) { flash('danger', 'Không tìm thấy sản phẩm.'); redirect('admin/sanpham/index.php'); }
$error = null;
if (is_post()) { csrf_check(); $error = SanPhamController::save($id); }
$cats = DanhMuc::all();
$v = fn($k, $d = '') => is_post() ? post($k) : ($sp[$k] ?? $d);
$adminTitle = $id ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; $active = 'sanpham';
include ROOT_PATH . '/includes/admin_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <?= csrf_field() ?>
  <div class="col-lg-8"><div class="card-box row g-3">
    <div class="col-12"><label class="form-label">Tên sản phẩm</label><input class="form-control" name="TenSanPham" value="<?= e($v('TenSanPham')) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Danh mục</label>
      <select class="form-select" name="MaDanhMuc" required>
        <option value="">— Chọn —</option>
        <?php foreach ($cats as $c): ?>
          <?php $isLaptop = is_laptop_category($c['TenDanhMuc']); ?>
          <option value="<?= (int)$c['MaDanhMuc'] ?>" data-laptop="<?= $isLaptop ? '1' : '0' ?>" <?= $v('MaDanhMuc') == $c['MaDanhMuc'] ? 'selected' : '' ?>><?= e($c['TenDanhMuc']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">Mã SKU</label>
      <?php if ($id): ?>
        <input class="form-control text-uppercase" name="MaSKU" value="<?= e($v('MaSKU')) ?>" required>
      <?php else: ?>
        <input class="form-control text-uppercase bg-light" id="skuInput" value="" placeholder="Chọn danh mục và nhập tên sản phẩm" readonly>
        <div class="form-text">Mã tự sinh từ danh mục, hãng và mẫu trong tên sản phẩm; cấp chính thức khi lưu.</div>
      <?php endif; ?>
    </div>
    <div class="col-md-4"><label class="form-label">Giá nhập (₫)</label>
      <?php /* Không có thuộc tính name: trình duyệt không gửi trường này lên server. Giá nhập chỉ được cập nhật từ phiếu nhập kho. */ ?>
      <input class="form-control" value="<?= number_format((float)($sp['GiaNhap'] ?? 0), 0, ',', '.') ?>" disabled>
      <div class="form-text">Chỉ cập nhật từ phiếu nhập kho.</div></div>
    <div class="col-md-4">
    <label class="form-label">Giá bán (₫)</label>
    <input class="form-control"
           value="<?= number_format((float)($sp['GiaBan'] ?? 0), 0, ',', '.') ?>"
           disabled>
    <div class="form-text">Giá bán chỉ được cập nhật từ phiếu nhập kho.</div>
</div>
    <div class="col-md-4"><label class="form-label">Tồn kho</label>
      <?php if ($id): ?><input class="form-control" value="<?= (int)$sp['SoLuongTon'] ?>" disabled><div class="form-text">Thay đổi tồn kho qua phiếu nhập/xuất.</div>
      <?php else: ?><input class="form-control" type="number" min="0" name="SoLuongTon" value="<?= e($v('SoLuongTon', 0)) ?>"><?php endif; ?></div>

    <!-- Cấu hình laptop: chỉ hiển thị khi chọn danh mục Laptop. Các mục này trùng với bộ lọc ở trang sản phẩm. -->
    <div id="laptopConfig" class="col-12" style="display:none;">
      <div class="border rounded p-3 bg-light">
        <h6 class="mb-3 fw-bold">Cấu hình laptop</h6>
        <div class="row g-3">

          <!-- Hãng laptop -->
          <div class="col-md-4">
            <label class="form-label">Hãng laptop</label>
            <select class="form-select" name="HangSX">
              <option value="">-- Chọn hãng --</option>
              <?php foreach (LAPTOP_HANG as $h): ?>
                <option value="<?= e($h) ?>" <?= $v('HangSX') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- CPU: hãng -> dòng -->
          <div class="col-md-4">
            <label class="form-label">Hãng CPU</label>
            <select class="form-select" name="HangCPU">
              <option value="">-- Chọn hãng CPU --</option>
              <?php foreach (LAPTOP_CPU_HANG as $h): ?>
                <option value="<?= e($h) ?>" <?= $v('HangCPU') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Dòng CPU</label>
            <select class="form-select" name="DongCPU" data-selected="<?= e($v('DongCPU')) ?>" disabled>
              <option value="">Chọn hãng CPU trước</option>
            </select>
          </div>

          <!-- GPU: hãng -> dòng -->
          <div class="col-md-4">
            <label class="form-label">Hãng card đồ họa</label>
            <select class="form-select" name="HangVGA">
              <option value="">-- Chọn hãng GPU --</option>
              <?php foreach (LAPTOP_VGA_HANG as $h): ?>
                <option value="<?= e($h) ?>" <?= $v('HangVGA') === $h ? 'selected' : '' ?>><?= e($h) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Dòng card đồ họa</label>
            <select class="form-select" name="DongVGA" data-selected="<?= e($v('DongVGA')) ?>" disabled>
              <option value="">Chọn hãng GPU trước</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Model card đồ họa (chi tiết)</label>
            <select class="form-select" name="VGA">
              <option value="">-- Chọn model --</option>
              <?php foreach (LAPTOP_VGA as $vga): ?>
                <option value="<?= e($vga) ?>" <?= $v('VGA') === $vga ? 'selected' : '' ?>><?= e($vga) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- RAM -->
          <div class="col-md-6">
            <label class="form-label">RAM</label>
            <select class="form-select" name="RAM">
              <option value="">-- Chọn RAM --</option>
              <?php foreach (LAPTOP_RAM as $ram): ?>
                <option value="<?= e($ram) ?>" <?= $v('RAM') === $ram ? 'selected' : '' ?>><?= e($ram) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- SSD -->
          <div class="col-md-6">
            <label class="form-label">Ổ cứng SSD</label>
            <select class="form-select" name="SSD">
              <option value="">-- Chọn SSD --</option>
              <?php foreach (LAPTOP_SSD as $ssd): ?>
                <option value="<?= e($ssd) ?>" <?= $v('SSD') === $ssd ? 'selected' : '' ?>><?= e($ssd) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>
      </div>
    </div>

    <?php
    // Các mốc giảm giá: lấy từ POST khi form báo lỗi, ngược lại lấy từ CSDL
    $tiers = [];
    if (is_post()) {
        $ps = is_array($_POST['GiamGia_PhanTram'] ?? null) ? array_values($_POST['GiamGia_PhanTram']) : [];
        $ns = is_array($_POST['GiamGia_SoNgay'] ?? null) ? array_values($_POST['GiamGia_SoNgay']) : [];
        foreach ($ps as $i => $pt) { $tiers[] = ['PhanTram' => (string)$pt, 'SoNgay' => (string)($ns[$i] ?? '')]; }
        $giamGiaBatDau = post('GiamGia_BatDau');
    } elseif ($id) {
        $tiers = GiamGia::tiers($id);
        $giamGiaBatDau = $sp['GiamGiaBatDau'] ?? '';
    } else {
        $giamGiaBatDau = '';
    }
    ?>
    <!-- Giảm giá theo mốc: % phải giảm dần theo từng mốc, mỗi mốc áp dụng trong N ngày -->
    <div class="col-12">
      <div class="border rounded p-3 bg-light">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0 fw-bold">Giảm giá theo mốc (giảm dần)</h6>
          <button type="button" class="btn btn-sm btn-outline-primary" id="addTier">+ Thêm mốc</button>
        </div>
        <div class="row g-2 text-muted small mb-1 d-none d-md-flex">
          <div class="col-md-1">Mốc</div><div class="col-md-4">Giảm (%)</div><div class="col-md-4">Số ngày áp dụng</div><div class="col-md-3"></div>
        </div>
        <div id="tierList"></div>
        <div class="form-text mb-2">Các mốc chạy lần lượt từ trên xuống kể từ ngày bắt đầu; phần trăm mốc sau phải nhỏ hơn mốc trước. Để trống toàn bộ nếu không giảm giá.</div>
        <div class="row g-2">
          <div class="col-md-4">
            <label class="form-label">Ngày bắt đầu giảm giá</label>
            <input type="date" class="form-control" name="GiamGia_BatDau" value="<?= e($giamGiaBatDau) ?>">
          </div>
          <div class="col-md-8">
            <label class="form-label">Lịch giảm giá (xem trước)</label>
            <div id="tierPreview" class="small text-muted" style="white-space:pre-line;">Chưa có mốc nào.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12"><label class="form-label">Mô tả</label><textarea class="form-control" name="MoTa" rows="7" placeholder="Cấu hình, tính năng, bảo hành…"><?= e($v('MoTa')) ?></textarea></div>
  </div></div>
  <div class="col-lg-4"><div class="card-box">
    <label class="form-label">Hình ảnh</label>
    <img id="pv" class="img-fluid rounded border mb-2 w-100" style="aspect-ratio:4/3;object-fit:contain;background:#eef1f6" src="<?= e(product_image($sp['HinhAnh'] ?? null)) ?>" alt="">
    <input class="form-control mb-3" type="file" name="HinhAnh" accept="image/*" data-preview="#pv">
    <label class="form-label">Trạng thái</label>
    <select class="form-select mb-3" name="TrangThai"><option value="HIEN" <?= $v('TrangThai', 'HIEN') === 'HIEN' ? 'selected' : '' ?>>Hiển thị trên website</option><option value="AN" <?= $v('TrangThai') === 'AN' ? 'selected' : '' ?>>Ẩn khỏi website</option></select>
    <button class="btn btn-brand w-100">Lưu sản phẩm</button>
    <a class="btn btn-link w-100" href="index.php">Hủy</a>
  </div></div>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // ----- Hiện/ẩn khối "Cấu hình laptop" theo danh mục -----
  var categorySelect = document.querySelector('select[name="MaDanhMuc"]');
  var laptopConfig = document.getElementById('laptopConfig');
  function toggleLaptopConfig() {
    var opt = categorySelect.options[categorySelect.selectedIndex];
    laptopConfig.style.display = (opt && opt.dataset.laptop === '1') ? 'block' : 'none';
  }
  categorySelect.addEventListener('change', toggleLaptopConfig);
  toggleLaptopConfig();

  // ----- Xem trước mã SKU tự động theo danh mục (chỉ khi thêm mới) -----
  var skuInput = document.getElementById('skuInput');
  if (skuInput) {
    var nameInput = document.querySelector('input[name="TenSanPham"]');
    var skuTimer = null, skuReq = 0;
    function updateSku() {
      var cat = categorySelect.value, name = nameInput.value.trim();
      if (!cat || name.length < 3) { skuInput.value = ''; return; }
      var my = ++skuReq;                                   // bỏ qua kết quả của yêu cầu cũ
      fetch('sku.php?danhmuc=' + encodeURIComponent(cat) + '&ten=' + encodeURIComponent(name), { credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) { if (my === skuReq) skuInput.value = j.sku || ''; })
        .catch(function () { /* mất kết nối: để trống, server vẫn tự cấp mã khi lưu */ });
    }
    function scheduleSku() { clearTimeout(skuTimer); skuTimer = setTimeout(updateSku, 300); }
    categorySelect.addEventListener('change', updateSku);
    nameInput.addEventListener('input', scheduleSku);
    updateSku();
  }

  // ----- Chọn hãng thì mới chọn được dòng của hãng đó -----
  var CPU = <?= json_encode(array_map('array_keys', LAPTOP_CPU_DONG), JSON_UNESCAPED_UNICODE) ?>;
  var GPU = <?= json_encode(array_map('array_keys', LAPTOP_VGA_DONG), JSON_UNESCAPED_UNICODE) ?>;

  function bindDependent(brandName, lineName, data, allText, hintText) {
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
  bindDependent('HangCPU', 'DongCPU', CPU, '-- Chọn dòng CPU --', 'Chọn hãng CPU trước');
  bindDependent('HangVGA', 'DongVGA', GPU, '-- Chọn dòng GPU --', 'Chọn hãng GPU trước');

  // ----- Giảm giá theo mốc giảm dần -----
  var tierList = document.getElementById('tierList');
  var tierPreview = document.getElementById('tierPreview');
  var BASE_PRICE = <?= (float)($sp['GiaBan'] ?? 0) ?>;
  var initialTiers = <?= json_encode(array_map(fn($t) => ['p' => (string)$t['PhanTram'], 'n' => (string)$t['SoNgay']], $tiers), JSON_UNESCAPED_UNICODE) ?>;
  var PCT = 'input[name="GiamGia_PhanTram[]"]', DAY = 'input[name="GiamGia_SoNgay[]"]';

  function fmtMoney(n) { return Math.round(n).toLocaleString('vi-VN') + '₫'; }

  function refreshTiers() {
    var rows = tierList.querySelectorAll('.tier-row'), prev = Infinity, lines = [], day = 1;
    rows.forEach(function (row, i) {
      row.querySelector('.tier-no').textContent = i + 1;
      var pi = row.querySelector(PCT), p = parseFloat(pi.value), n = parseInt(row.querySelector(DAY).value, 10);
      var bad = !isNaN(p) && p >= prev;                       // mốc sau phải nhỏ hơn mốc trước
      pi.setCustomValidity(bad ? 'Phần trăm mốc sau phải nhỏ hơn mốc trước' : '');
      pi.classList.toggle('is-invalid', bad);
      if (!isNaN(p)) prev = p;
      if (p > 0 && n > 0) {
        lines.push((n === 1 ? 'Ngày ' + day : 'Ngày ' + day + '–' + (day + n - 1)) + ': giảm ' + p + '%' +
                   (BASE_PRICE > 0 ? ' → ' + fmtMoney(BASE_PRICE * (1 - p / 100)) : ''));
        day += n;
      }
    });
    tierPreview.textContent = lines.length ? lines.join('\n') : 'Chưa có mốc nào.';
  }

  function addTier(p, n) {
    var row = document.createElement('div');
    row.className = 'row g-2 align-items-center mb-2 tier-row';
    row.innerHTML =
      '<div class="col-md-1 fw-bold tier-no"></div>' +
      '<div class="col-md-4"><div class="input-group"><input type="number" class="form-control" name="GiamGia_PhanTram[]" min="0.5" max="99.5" step="0.5" placeholder="VD: 30"><span class="input-group-text">%</span></div></div>' +
      '<div class="col-md-4"><div class="input-group"><input type="number" class="form-control" name="GiamGia_SoNgay[]" min="1" max="365" step="1" placeholder="VD: 3"><span class="input-group-text">ngày</span></div></div>' +
      '<div class="col-md-3"><button type="button" class="btn btn-sm btn-outline-danger">Xóa</button></div>';
    row.querySelector(PCT).value = p;
    row.querySelector(DAY).value = n;
    row.querySelector('button').addEventListener('click', function () { row.remove(); refreshTiers(); });
    tierList.appendChild(row);
    refreshTiers();
  }

  document.getElementById('addTier').addEventListener('click', function () {
    var rows = tierList.querySelectorAll('.tier-row');
    if (rows.length >= <?= GiamGia::MAX_TIERS ?>) { return; }
    var last = rows.length ? rows[rows.length - 1] : null;
    var lp = last ? parseFloat(last.querySelector(PCT).value) : NaN;
    var ln = last ? last.querySelector(DAY).value : '';
    // Gợi ý mốc kế tiếp: giảm 10 điểm % so với mốc trước (tối thiểu 5%)
    addTier(isNaN(lp) ? 30 : Math.max(lp - 10, 5), ln || 3);
  });
  tierList.addEventListener('input', refreshTiers);
  initialTiers.forEach(function (t) { addTier(t.p, t.n); });
});
</script>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
