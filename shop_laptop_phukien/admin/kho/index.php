<?php
require_once __DIR__ . '/../../config/app.php';
require_staff();
$tab = in_array(get('tab'), ['nhap', 'xuat', 'ncc'], true) ? get('tab') : 'ton';

if (is_post()) {
    csrf_check();
    $id = (int)post('id');
    try {
        switch (post('action')) {
            case 'confirm_import':
    // Chỉ quản trị viên mới được xác nhận phiếu nhập
    if (!is_admin()) {
        throw new RuntimeException('Bạn không có quyền xác nhận phiếu nhập kho.');
    }

    // Lấy mã nhân viên xác nhận
    $nvId = (int)(current_user()['nv_id'] ?? 0);

    if ($nvId <= 0) {
        throw new RuntimeException('Không xác định được nhân viên xác nhận.');
    }

    // Xác nhận phiếu nhập và cập nhật tồn kho
    Kho::confirmImport($id, $nvId);

    flash('success', 'Đã xác nhận nhập kho, tồn kho đã được cộng.');
    break;
            case 'cancel_import':  Kho::cancelImport($id);  flash('success', 'Đã hủy phiếu nhập.'); break;
            case 'confirm_export': Kho::confirmExport($id); flash('success', 'Đã xác nhận xuất kho, tồn kho đã được trừ.'); break;
            case 'cancel_export':  Kho::cancelExport($id);  flash('success', 'Đã hủy phiếu xuất.'); break;
            case 'save_supplier':
                if (mb_strlen(post('TenNhaCungCap')) < 2) throw new RuntimeException('Vui lòng nhập tên nhà cung cấp.');
                if (post('Email') !== '' && !filter_var(post('Email'), FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Email nhà cung cấp không hợp lệ.');
                Kho::saveSupplier(['TenNhaCungCap' => post('TenNhaCungCap'), 'NguoiLienHe' => post('NguoiLienHe'), 'SoDienThoai' => post('SoDienThoai'),
                    'Email' => post('Email'), 'DiaChi' => post('DiaChi'), 'TrangThai' => post('TrangThai') === 'NGUNG_HOP_TAC' ? 'NGUNG_HOP_TAC' : 'HOAT_DONG'], $id);
                flash('success', 'Đã lưu nhà cung cấp.'); break;
        }
    } catch (RuntimeException $e) { flash('danger', $e->getMessage()); }
    redirect('admin/kho/index.php?tab=' . $tab);
}

$adminTitle = 'Quản lý kho'; $active = 'kho';
include ROOT_PATH . '/includes/admin_header.php';
$tabs = ['ton' => 'Tồn kho', 'nhap' => 'Phiếu nhập', 'xuat' => 'Phiếu xuất', 'ncc' => 'Nhà cung cấp'];
$stBadge = ['TAO_MOI' => ['Chờ xác nhận', 'warning'], 'DA_XAC_NHAN' => ['Đã xác nhận', 'success'], 'DA_HUY' => ['Đã hủy', 'secondary']];
?>
<ul class="nav nav-pills mb-3"><?php foreach ($tabs as $k => $l): ?><li class="nav-item"><a class="nav-link <?= $tab === $k ? 'active' : '' ?>" href="?tab=<?= $k ?>"><?= $l ?></a></li><?php endforeach; ?></ul>


<?php if ($tab === 'ton'):
    $cats = DanhMuc::all();
    $danhmuc = (int)get('danhmuc', 0);

    $res = SanPham::search([
        'sort' => 'ton',
        'stock' => get('stock'),
        'q' => get('q'),
        'danhmuc' => $danhmuc
    ], max(1, (int)get('page', 1)), 20);
?>
<form class="card-box mb-3 row g-2 align-items-end" method="get">
    <input type="hidden" name="tab" value="ton">

    <!-- Tìm kiếm -->
    <div class="col-md-3">
        <label class="form-label">Tìm sản phẩm</label>
        <input class="form-control"
               name="q"
               placeholder="Tên sản phẩm hoặc SKU"
               value="<?= e(get('q')) ?>">
    </div>

    <!-- Lọc danh mục -->
    <div class="col-md-3">
        <label class="form-label">Danh mục sản phẩm</label>
        <select class="form-select" name="danhmuc">
            <option value="0">Tất cả danh mục</option>
            <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['MaDanhMuc'] ?>"
                    <?= $danhmuc === (int)$c['MaDanhMuc'] ? 'selected' : '' ?>>
                    <?= e($c['TenDanhMuc']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Lọc tồn kho -->
    <div class="col-md-2">
        <label class="form-label">Tình trạng tồn kho</label>
        <select class="form-select" name="stock">
            <option value="">Tất cả</option>
            <option value="low" <?= get('stock') === 'low' ? 'selected' : '' ?>>
                Sắp hết (1–5)
            </option>
            <option value="out" <?= get('stock') === 'out' ? 'selected' : '' ?>>
                Hết hàng
            </option>
        </select>
    </div>

    <!-- Nút chức năng -->
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-outline-secondary">Lọc</button>
        <a class="btn btn-brand" href="nhap.php">Tạo phiếu nhập</a>
        <a class="btn btn-outline-primary" href="xuat.php">Tạo phiếu xuất</a>
    </div>
</form>

<div class="card-box p-0">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>SKU</th>
                    <th>Giá nhập</th>
                    <th>Tồn</th>
                    <th>Giá trị tồn</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($res['rows'] as $p): ?>
                    <tr>
                        <td><?= e($p['TenSanPham']) ?></td>
                        <td><?= e($p['MaSKU']) ?></td>
                        <td><?= money($p['GiaNhap']) ?></td>
                        <td>
                            <span class="badge text-bg-<?= $p['SoLuongTon'] == 0 ? 'danger' : ($p['SoLuongTon'] <= 5 ? 'warning' : 'light text-dark border') ?>">
                                <?= $p['SoLuongTon'] ?>
                            </span>
                        </td>
                        <td><?= money($p['GiaNhap'] * $p['SoLuongTon']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$res['rows']): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Không có sản phẩm phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?= paginate_html($res['page'], $res['pages'], [
        'tab' => 'ton',
        'q' => get('q'),
        'stock' => get('stock'),
        'danhmuc' => $danhmuc
    ]) ?>
</div>

<<?php elseif ($tab === 'nhap'):
    $list = Kho::importList();
    $q = trim(get('q', ''));
$status = get('status', '');

$validStatuses = ['TAO_MOI', 'DA_XAC_NHAN', 'DA_HUY'];

if (!in_array($status, $validStatuses, true)) {
    $status = '';
}

// Lọc theo trạng thái
if ($status !== '') {
    $list = array_values(array_filter($list, function ($p) use ($status) {
        return $p['TrangThai'] === $status;
    }));
}
    // Lọc phiếu nhập theo tên sản phẩm
    $itemsByPhieu = [];

    if ($q !== '') {
        foreach ($list as $p) {
            $items = Kho::importItems($p['MaPhieuNhap']);
            $itemsByPhieu[$p['MaPhieuNhap']] = $items;

            foreach ($items as $item) {
                if (mb_stripos($item['TenSanPham'], $q) !== false) {
                    continue 2;
                }
            }

            // Không có sản phẩm nào phù hợp
            unset($itemsByPhieu[$p['MaPhieuNhap']]);
        }

        // Chỉ giữ các phiếu có sản phẩm phù hợp
        $list = array_values(array_filter($list, function ($p) use ($itemsByPhieu, $q) {
            foreach ($itemsByPhieu[$p['MaPhieuNhap']] ?? [] as $item) {
                if (mb_stripos($item['TenSanPham'], $q) !== false) {
                    return true;
                }
            }
            return false;
        }));
    }
?>
<form method="get" class="card-box mb-3">
    <input type="hidden" name="tab" value="nhap">

    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="Nhập tên sản phẩm..."
                   value="<?= e($q) ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Trạng thái phiếu nhập</label>
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="TAO_MOI" <?= $status === 'TAO_MOI' ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="DA_XAC_NHAN" <?= $status === 'DA_XAC_NHAN' ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="DA_HUY" <?= $status === 'DA_HUY' ? 'selected' : '' ?>>Đã hủy</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-search"></i> Lọc
            </button>
            <a href="?tab=nhap" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>
  <div class="d-flex justify-content-end mb-2"><a class="btn btn-brand btn-sm" href="nhap.php"><i class="bi bi-plus-lg"></i> Tạo phiếu nhập</a></div>
  <div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>Mã phiếu</th><th>Ngày</th><th>Nhà cung cấp</th><th>Người lập</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead><tbody>
    <?php foreach ($list as $p): [$l, $c] = $stBadge[$p['TrangThai']]; ?><tr><td class="fw-semibold"><a data-bs-toggle="collapse" href="#pn<?= $p['MaPhieuNhap'] ?>"><?= e($p['MaPhieuNhapCode']) ?></a></td>
      <td><?= date('d/m/Y H:i', strtotime($p['NgayNhap'])) ?></td><td><?= e($p['TenNhaCungCap']) ?></td><td><?= e($p['TenNhanVien']) ?></td><td><?= money($p['TongTienNhap']) ?></td>
      <td><span class="badge text-bg-<?= $c ?>"><?= $l ?></span></td>
      <td class="text-end text-nowrap">
    <?php if ($p['TrangThai'] === 'TAO_MOI'): ?>

        <?php if (is_admin()): ?>
            <form method="post" class="d-inline"
                  data-confirm="Xác nhận nhập kho? Tồn kho sẽ được cộng.">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="confirm_import">
                <input type="hidden" name="id" value="<?= (int)$p['MaPhieuNhap'] ?>">
                <button class="btn btn-sm btn-success">Xác nhận</button>
            </form>
        <?php endif; ?>

        <form method="post" class="d-inline"
              data-confirm="Hủy phiếu nhập này?">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="cancel_import">
            <input type="hidden" name="id" value="<?= (int)$p['MaPhieuNhap'] ?>">
            <button class="btn btn-sm btn-outline-danger">Hủy</button>
        </form>

    <?php endif; ?>
</td></tr>
      
<tr class="collapse" id="pn<?= $p['MaPhieuNhap'] ?>">
    <td colspan="7" class="bg-light small">
        <?php foreach (Kho::importItems($p['MaPhieuNhap']) as $i): ?>
            <div class="py-2 border-bottom">
                <strong><?= e($i['TenSanPham']) ?></strong>
                <br>

                Số lượng: <?= (int)$i['SoLuong'] ?>
                <br>

                Giá nhập:
                <?= money($i['DonGiaNhap']) ?>
                <br>

                Giá bán:
                <?= money($i['DonGiaBan']) ?>
                <br>

                Thành tiền:
                <strong>
                    <?= money($i['SoLuong'] * $i['DonGiaNhap']) ?>
                </strong>
            </div>
        <?php endforeach; ?>

        <div class="mt-2">
    <strong>Người lập phiếu:</strong>
    <?= e($p['TenNhanVien'] ?? 'Không xác định') ?>
</div>

<div class="mt-1">
    <strong>Người xác nhận:</strong>
    <?php if (!empty($p['MaNhanVienXacNhan'])): ?>
        <?= e($p['TenNhanVienXacNhan'] ?? 'Không xác định') ?>
    <?php else: ?>
        <span class="text-muted">Chưa xác nhận</span>
    <?php endif; ?>
</div>

<?php if ($p['GhiChu']): ?>
    <div class="mt-1">
        <em>Ghi chú: <?= e($p['GhiChu']) ?></em>
    </div>
<?php endif; ?>
    </td>
</tr>

    <?php endforeach; ?><?php if (!$list): ?>
<tr>
    <td colspan="7" class="text-center text-muted py-4">
        <?= $q !== '' ? 'Không tìm thấy phiếu nhập chứa sản phẩm "' . e($q) . '".' : 'Chưa có phiếu nhập.' ?>
    </td>
</tr>
<?php endif; ?>
  </tbody></table></div></div>

<?php elseif ($tab === 'xuat'):
    $list = Kho::exportList();
    $q = trim(get('q', ''));
$status = get('status', '');

$validStatuses = ['TAO_MOI', 'DA_XAC_NHAN', 'DA_HUY'];

if (!in_array($status, $validStatuses, true)) {
    $status = '';
}

// Lọc theo trạng thái
if ($status !== '') {
    $list = array_values(array_filter($list, function ($p) use ($status) {
        return $p['TrangThai'] === $status;
    }));
}
    $types = [
        'BAN_HANG' => 'Bán tại quầy',
        'DIEU_CHUYEN' => 'Điều chuyển',
        'HU_HONG' => 'Hư hỏng',
        'KHAC' => 'Khác'
    ];

    // Lọc phiếu xuất theo tên sản phẩm
    $itemsByPhieu = [];

    if ($q !== '') {
        foreach ($list as $p) {
            $items = Kho::exportItems($p['MaPhieuXuat']);
            $itemsByPhieu[$p['MaPhieuXuat']] = $items;

            $found = false;

            foreach ($items as $item) {
                if (mb_stripos($item['TenSanPham'], $q) !== false) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                unset($itemsByPhieu[$p['MaPhieuXuat']]);
            }
        }

        $list = array_values(array_filter($list, function ($p) use ($itemsByPhieu) {
            return isset($itemsByPhieu[$p['MaPhieuXuat']]);
        }));
    }
?>
<form method="get" class="card-box mb-3">
    <input type="hidden" name="tab" value="xuat">

    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="Nhập tên sản phẩm..."
                   value="<?= e($q) ?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Trạng thái phiếu xuất</label>
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="TAO_MOI" <?= $status === 'TAO_MOI' ? 'selected' : '' ?>>Chờ xác nhận</option>
                <option value="DA_XAC_NHAN" <?= $status === 'DA_XAC_NHAN' ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="DA_HUY" <?= $status === 'DA_HUY' ? 'selected' : '' ?>>Đã hủy</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-brand">
                <i class="bi bi-search"></i> Lọc
            </button>
            <a href="?tab=xuat" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>
  <div class="d-flex justify-content-end mb-2"><a class="btn btn-brand btn-sm" href="xuat.php"><i class="bi bi-plus-lg"></i> Tạo phiếu xuất</a></div>
  <div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>Mã phiếu</th><th>Ngày</th><th>Loại</th><th>Người lập</th><th>Tổng SL</th><th>Trạng thái</th><th></th></tr></thead><tbody>
    <?php foreach ($list as $p): [$l, $c] = $stBadge[$p['TrangThai']]; ?><tr><td class="fw-semibold"><a data-bs-toggle="collapse" href="#px<?= $p['MaPhieuXuat'] ?>"><?= e($p['MaPhieuXuatCode']) ?></a></td>
      <td><?= date('d/m/Y H:i', strtotime($p['NgayXuat'])) ?></td><td><?= $types[$p['LoaiXuat']] ?></td><td><?= e($p['TenNhanVien']) ?></td><td><?= (int)$p['TongSL'] ?></td>
      <td><span class="badge text-bg-<?= $c ?>"><?= $l ?></span></td>
      <td class="text-end text-nowrap"><?php if ($p['TrangThai'] === 'TAO_MOI'): ?>
        <form method="post" class="d-inline" data-confirm="Xác nhận xuất kho? Tồn kho sẽ bị trừ."><?= csrf_field() ?><input type="hidden" name="action" value="confirm_export"><input type="hidden" name="id" value="<?= $p['MaPhieuXuat'] ?>"><button class="btn btn-sm btn-success">Xác nhận</button></form>
        <form method="post" class="d-inline" data-confirm="Hủy phiếu xuất này?"><?= csrf_field() ?><input type="hidden" name="action" value="cancel_export"><input type="hidden" name="id" value="<?= $p['MaPhieuXuat'] ?>"><button class="btn btn-sm btn-outline-danger">Hủy</button></form><?php endif; ?></td></tr>
      <tr class="collapse" id="px<?= $p['MaPhieuXuat'] ?>"><td colspan="7" class="bg-light small"><?php foreach (Kho::exportItems($p['MaPhieuXuat']) as $i): ?><div><?= e($i['TenSanPham']) ?> × <?= $i['SoLuong'] ?> <?= $i['GhiChu'] ? '(' . e($i['GhiChu']) . ')' : '' ?></div><?php endforeach; ?><?php if ($p['LyDo']): ?><em>Lý do: <?= e($p['LyDo']) ?></em><?php endif; ?></td></tr>
    <?php endforeach; ?><?php if (!$list): ?>
<tr>
    <td colspan="7" class="text-center text-muted py-4">
        <?= $q !== '' ? 'Không tìm thấy phiếu xuất chứa sản phẩm "' . e($q) . '".' : 'Chưa có phiếu xuất.' ?>
    </td>
</tr>
<?php endif; ?>
  </tbody></table></div></div>
  <p class="small text-muted mt-2">Đơn hàng online tự động trừ kho khi đặt và hoàn kho khi hủy, không cần lập phiếu xuất.</p>

<?php else: $list = Kho::suppliers(); ?>
  <div class="d-flex justify-content-end mb-2"><button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#ncc" data-id="0"><i class="bi bi-plus-lg"></i> Thêm nhà cung cấp</button></div>
  <div class="card-box p-0"><div class="table-responsive"><table class="table mb-0 align-middle"><thead><tr><th>Nhà cung cấp</th><th>Liên hệ</th><th>Điện thoại</th><th>Email</th><th>Trạng thái</th><th></th></tr></thead><tbody>
    <?php foreach ($list as $n): ?><tr><td class="fw-semibold"><?= e($n['TenNhaCungCap']) ?><div class="small text-muted"><?= e($n['DiaChi']) ?></div></td><td><?= e($n['NguoiLienHe']) ?></td><td><?= e($n['SoDienThoai']) ?></td><td><?= e($n['Email']) ?></td>
      <td><?= $n['TrangThai'] === 'HOAT_DONG' ? '<span class="badge text-bg-success">Hợp tác</span>' : '<span class="badge text-bg-secondary">Ngừng</span>' ?></td>
      <td class="text-end"><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#ncc" data-id="<?= $n['MaNhaCungCap'] ?>" data-ten="<?= e($n['TenNhaCungCap']) ?>" data-lienhe="<?= e($n['NguoiLienHe']) ?>" data-sdt="<?= e($n['SoDienThoai']) ?>" data-email="<?= e($n['Email']) ?>" data-diachi="<?= e($n['DiaChi']) ?>" data-tt="<?= $n['TrangThai'] ?>">Sửa</button></td></tr><?php endforeach; ?>
    <?php if (!$list): ?><tr><td colspan="6" class="text-center text-muted py-4">Chưa có nhà cung cấp. Hãy thêm trước khi lập phiếu nhập.</td></tr><?php endif; ?>
  </tbody></table></div></div>
  <div class="modal fade" id="ncc" tabindex="-1"><div class="modal-dialog"><form method="post" class="modal-content">
    <?= csrf_field() ?><input type="hidden" name="action" value="save_supplier"><input type="hidden" name="id" id="ncc-id">
    <div class="modal-header"><h5 class="modal-title">Nhà cung cấp</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body row g-3">
      <div class="col-12"><label class="form-label">Tên nhà cung cấp</label><input class="form-control" name="TenNhaCungCap" id="ncc-ten" required></div>
      <div class="col-md-6"><label class="form-label">Người liên hệ</label><input class="form-control" name="NguoiLienHe" id="ncc-lienhe"></div>
      <div class="col-md-6"><label class="form-label">Điện thoại</label><input class="form-control" name="SoDienThoai" id="ncc-sdt"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="Email" id="ncc-email"></div>
      <div class="col-md-6"><label class="form-label">Trạng thái</label><select class="form-select" name="TrangThai" id="ncc-tt"><option value="HOAT_DONG">Đang hợp tác</option><option value="NGUNG_HOP_TAC">Ngừng hợp tác</option></select></div>
      <div class="col-12"><label class="form-label">Địa chỉ</label><input class="form-control" name="DiaChi" id="ncc-diachi"></div>
    </div><div class="modal-footer"><button class="btn btn-brand">Lưu</button></div></form></div></div>
  <?php $extraScripts = "<script>document.getElementById('ncc').addEventListener('show.bs.modal',function(e){var d=e.relatedTarget.dataset;
  ['id','ten','lienhe','sdt','email','diachi'].forEach(function(k){document.getElementById('ncc-'+k).value=d[k]||'';});document.getElementById('ncc-tt').value=d.tt||'HOAT_DONG';});</script>"; ?>
<?php endif; ?>
<?php include ROOT_PATH . '/includes/admin_footer.php'; ?>
