<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$cats = DanhMuc::all();
$products = SanPham::options();
// Danh mục của từng sản phẩm (để lọc trên form và kiểm tra lại ở server)
$catOf = db()->query('SELECT MaSanPham, MaDanhMuc FROM SanPham')->fetchAll(PDO::FETCH_KEY_PAIR);
$productJs = [];
foreach ($products as $p) {
    $productJs[] = [
        'id' => (int)$p['MaSanPham'], 'name' => $p['TenSanPham'], 'sku' => $p['MaSKU'],
        'stock' => (int)$p['SoLuongTon'], 'cost' => (int)($p['GiaNhap'] ?? 0),
        'cat' => (int)($catOf[(int)$p['MaSanPham']] ?? 0),
    ];
}
$suppliers = Kho::suppliers(true);
$error = null;
if (is_post()) {
    csrf_check();
    $lines = [];
    $badCat = false;
    foreach ($_POST['sp'] ?? [] as $i => $spId) {
        $k = (int)$spId;
        if ($k <= 0) continue;
        // Mỗi dòng phải chọn danh mục và sản phẩm phải thuộc đúng danh mục đó
        $dm = (int)($_POST['dm'][$i] ?? 0);
        if ($dm <= 0 || (int)($catOf[$k] ?? 0) !== $dm) { $badCat = true; continue; }
        $q  = (int)($_POST['qty'][$i] ?? 0);
$pr = (float)($_POST['price'][$i] ?? 0);
$pb = (float)($_POST['sale_price'][$i] ?? 0);

if ($q <= 0 || $pr <= 0 || $pb < 0) {
    $error = 'Số lượng phải lớn hơn 0, giá nhập phải lớn hơn 0 và giá bán không được âm.';
    continue;
}

$lines[$k] = [$k, $q, $pr, $pb];
    }
    if ($badCat) {
    $error = 'Mỗi dòng cần chọn danh mục và sản phẩm thuộc đúng danh mục đó.';
}
elseif (!$error && !(int)post('ncc')) {
    $error = 'Vui lòng chọn nhà cung cấp.';
}
elseif (!$error && !$lines) {
    $error = 'Phiếu nhập cần ít nhất một sản phẩm hợp lệ.';
}
    else {
        try {
            Kho::createImport((int)post('ncc'), (int)current_user()['nv_id'], array_values($lines), post('ghichu'));
            flash('success', 'Đã tạo phiếu nhập. Hãy xác nhận phiếu để cộng tồn kho.');
            redirect('admin/kho/index.php?tab=nhap');
        } catch (PDOException $e) {
            $error = 'Không thể lưu phiếu nhập: nhà cung cấp hoặc sản phẩm không hợp lệ.';
        }
    }
}
$adminTitle = 'Tạo phiếu nhập kho'; $active = 'kho';
include ROOT_PATH . '/includes/admin_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$suppliers): ?><div class="alert alert-warning">Chưa có nhà cung cấp nào. <a href="index.php?tab=ncc">Thêm nhà cung cấp</a> trước.</div><?php endif; ?>
<form method="post" class="card-box">
  <?= csrf_field() ?>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><label class="form-label">Nhà cung cấp</label><select class="form-select" name="ncc" required><option value="">— Chọn —</option><?php foreach ($suppliers as $s): ?><option value="<?= $s['MaNhaCungCap'] ?>"><?= e($s['TenNhaCungCap']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-8"><label class="form-label">Ghi chú</label><input class="form-control" name="ghichu"></div>
  </div>
  <div id="lines"></div>
  <template id="line-tpl">
<div class="row g-2 mb-3 line">

    <!-- Chọn sản phẩm -->
    <div class="col-md-4">
        <select class="form-select" name="sp[]">
            <option value="">— Chọn sản phẩm —</option>
        </select>
    </div>

    <!-- Số lượng -->
    <div class="col-6 col-md-2">
        <input class="form-control"
               type="number"
               name="qty[]"
               min="1"
               placeholder="Số lượng"
               required>
    </div>

    <!-- Giá nhập -->
    <div class="col-6 col-md-2">
        <input class="form-control"
               type="number"
               name="price[]"
               min="1"
               step="1"
               placeholder="Giá nhập (₫)"
               required>
    </div>

    <!-- Giá bán -->
    <div class="col-6 col-md-2">
        <input class="form-control"
               type="number"
               name="sale_price[]"
               min="0"
               step="1"
               placeholder="Giá bán (₫)"
               required>
    </div>

    <!-- Xóa dòng -->
    <div class="col-6 col-md-2">
        <button type="button"
                class="btn btn-outline-danger rm-line">
            <i class="bi bi-x-lg"></i> Xóa
        </button>
    </div>

    <!-- Danh mục -->
    <div class="col-md-4 order-first">
        <select class="form-select dm-sel" name="dm[]">
            <option value="">— Chọn danh mục —</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['MaDanhMuc'] ?>">
                    <?= e($c['TenDanhMuc']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Tìm kiếm -->
    <div class="col-md-8 order-first">
        <input class="form-control sp-search"
               type="search"
               placeholder="Tìm sản phẩm theo tên hoặc mã SKU..."
               autocomplete="off">
    </div>

</div>
</template>
  <button type="button" class="btn btn-outline-primary btn-sm" id="add-line"><i class="bi bi-plus"></i> Thêm dòng</button>
  <hr><div class="d-flex justify-content-between align-items-center"><div>Tổng tiền nhập: <b id="total">0₫</b></div>
    <div><a class="btn btn-link" href="index.php?tab=nhap">Hủy</a> <button class="btn btn-brand" <?= $suppliers ? '' : 'disabled' ?>>Lưu phiếu nhập</button></div></div>
</form>
<script>
// Chọn danh mục -> lọc sản phẩm; hoặc gõ tìm theo tên / mã SKU (không phân biệt dấu).
// Chọn sản phẩm từ kết quả tìm thì danh mục tự được điền theo sản phẩm đó.
(function () {
  var PRODUCTS = <?= json_encode($productJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  function fold(s) {
    return String(s || '').toLowerCase().replace(/đ/g, 'd').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }
  var byId = {};
  PRODUCTS.forEach(function (p) { p.key = fold(p.name + ' ' + p.sku); byId[p.id] = p; });

  function productSelect(line) { return line.querySelector('select[name="sp[]"]'); }

  // Dựng lại danh sách sản phẩm của một dòng theo danh mục + từ khóa tìm kiếm.
  function rebuild(line, keepId) {
    var cat = line.querySelector('.dm-sel').value;
    var words = fold(line.querySelector('.sp-search').value).split(/\s+/).filter(Boolean);
    var sel = productSelect(line);
    var cur = keepId !== undefined ? String(keepId) : sel.value;
    var list = PRODUCTS.filter(function (p) {
      if (String(p.id) === cur) return true; // luôn giữ sản phẩm đang chọn
      if (cat && String(p.cat) !== cat) return false;
      return words.every(function (w) { return p.key.indexOf(w) !== -1; });
    });
    var filtering = !!cat || words.length > 0;
    sel.innerHTML = '';
    var first = document.createElement('option');
    first.value = '';
    if (!filtering && !cur) first.textContent = '— Chọn danh mục hoặc gõ để tìm sản phẩm —';
    else first.textContent = list.length ? '— Chọn sản phẩm (' + list.length + ') —' : 'Không có sản phẩm phù hợp';
    sel.appendChild(first);
    if (filtering || cur) {
      list.forEach(function (p) {
        var o = document.createElement('option');
        o.value = p.id;
        o.setAttribute('data-cost', p.cost);
        o.textContent = p.name + ' (' + p.sku + ') – tồn ' + p.stock;
        sel.appendChild(o);
      });
    }
    sel.value = list.some(function (p) { return String(p.id) === cur; }) ? cur : '';
  }

  document.addEventListener('input', function (e) {
    if (!e.target.classList || !e.target.classList.contains('sp-search')) return;
    rebuild(e.target.closest('.line'));
  });

  document.addEventListener('change', function (e) {
    var t = e.target;
    var line = t.closest ? t.closest('.line') : null;
    if (!line) return;
    var sel = productSelect(line);
    if (t.classList.contains('dm-sel')) {
      // Đổi danh mục: bỏ chọn sản phẩm nếu nó không thuộc danh mục mới.
      var old = sel.value, p = byId[old];
      var keep = (p && (!t.value || String(p.cat) === t.value)) ? old : '';
      rebuild(line, keep);
      if (old && !keep) sel.dispatchEvent(new Event('change', { bubbles: true }));
    } else if (t === sel && t.value) {
      // Chọn sản phẩm (kể cả từ kết quả tìm): tự điền danh mục tương ứng.
      var prod = byId[t.value], dm = line.querySelector('.dm-sel');
      if (prod && dm.value !== String(prod.cat)) { dm.value = String(prod.cat); rebuild(line, t.value); }
    }
  });
})();
</script>

<!-- JavaScript tính tổng tiền nhập và định dạng VNĐ -->
<script>
(function () {
    const form = document.querySelector('form.card-box');
    const totalElement = document.getElementById('total');

    const money = new Intl.NumberFormat('vi-VN', {
        maximumFractionDigits: 0
    });

    function updateTotal() {
        let total = 0;

        document.querySelectorAll('#lines .line').forEach(line => {
            const qty = Number(line.querySelector('[name="qty[]"]').value) || 0;
            const price = Number(line.querySelector('[name="price[]"]').value) || 0;

            total += qty * price;
        });

        totalElement.textContent = money.format(total) + ' ₫';
    }

    form.addEventListener('input', function (e) {
        if (e.target.name === 'qty[]' || e.target.name === 'price[]') {
            updateTotal();
        }
    });

    form.addEventListener('submit', function (e) {
        let valid = true;

        document.querySelectorAll('#lines .line').forEach(line => {
            const qty = Number(line.querySelector('[name="qty[]"]').value);
            const price = Number(line.querySelector('[name="price[]"]').value);
            const sale = Number(line.querySelector('[name="sale_price[]"]').value);

            if (!Number.isFinite(qty) || !Number.isFinite(price) ||
                !Number.isFinite(sale) || qty <= 0 || price <= 0 || sale < 0) {
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
            alert('Vui lòng kiểm tra số lượng, giá nhập và giá bán!');
        }
    });

    updateTotal();
})();
</script>

<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
