<?php
class SanPhamController
{
    /** Xử lý form thêm/sửa sản phẩm (admin). Trả về lỗi hoặc chuyển hướng. */
    
public static function save(int $id = 0): ?string
{
    // Chỉ quản trị viên được thêm hoặc sửa sản phẩm
    if (!is_admin()) {
        return 'Bạn không có quyền thêm hoặc sửa sản phẩm.';
    }

    // Lấy thông tin sản phẩm cũ
    $old = $id ? SanPham::find($id) : null;

    $maDanhMuc = (int)post('MaDanhMuc');
    $category = DanhMuc::find($maDanhMuc);

    if (!$category) {
        return 'Vui lòng chọn danh mục.';
    }

    $isLaptop = is_laptop_category($category['TenDanhMuc']);

    $d = [
        'MaDanhMuc' => $maDanhMuc,
        'TenSanPham' => trim(post('TenSanPham')),
        'MaSKU' => strtoupper(trim(post('MaSKU'))),
        'MoTa' => post('MoTa'),

        'RAM' => $isLaptop ? post('RAM') : null,
        'VGA' => $isLaptop ? post('VGA') : null,
        'SSD' => $isLaptop ? post('SSD') : null,

        // Giá nhập chỉ đổi qua phiếu nhập kho: form không gửi trường này nên luôn giữ giá trị cũ
        'GiaNhap' => $id ? (float)($old['GiaNhap'] ?? 0) : 0,
        'GiaBan' => $id ? (float)($old['GiaBan'] ?? 0) : 0,

        'TrangThai' => post('TrangThai') === 'AN' ? 'AN' : 'HIEN',
        'SoLuongTon' => max(0, (int)post('SoLuongTon', 0)),
    ];

    // Thêm mới: mã SKU luôn do hệ thống sinh theo danh mục (bỏ qua giá trị gửi lên)
    if (!$id) {
        $d['MaSKU'] = SanPham::suggestSku($category['TenDanhMuc'], $d['TenSanPham']);
    }

    if (mb_strlen($d['TenSanPham']) < 3) {
        return 'Tên sản phẩm tối thiểu 3 ký tự.';
    }

    if ($d['MaSKU'] === '' || !preg_match('/^[A-Z0-9\-_.]{2,60}$/', $d['MaSKU'])) {
        return 'Mã SKU chỉ gồm chữ hoa, số, gạch ngang/dưới.';
    }

    if (SanPham::skuExists($d['MaSKU'], $id)) {
        return 'Mã SKU đã tồn tại.';
    }

        if ($id && $d['GiaBan'] < 0) {
        return 'Giá bán không hợp lệ.';
    }

    if ($d['GiaNhap'] < 0) {
        return 'Giá nhập không hợp lệ.';
    }

    if ($d['GiaBan'] > 9999999999999 || $d['GiaNhap'] > 9999999999999) {
        return 'Giá vượt quá giới hạn cho phép.';
    }

    if ($isLaptop) {
        if (!in_array($d['RAM'], LAPTOP_RAM, true)) {
            return 'Vui lòng chọn RAM cho laptop.';
        }

        if (!in_array($d['VGA'], LAPTOP_VGA, true)) {
            return 'Vui lòng chọn card đồ họa VGA.';
        }

        if (!in_array($d['SSD'], LAPTOP_SSD, true)) {
            return 'Vui lòng chọn dung lượng SSD.';
        }
    }

    // Giảm giá theo mốc (giảm dần)
    [$tiers, $giamGiaBatDau, $errGiamGia] = GiamGia::parse($_POST);
    if ($errGiamGia) {
        return $errGiamGia;
    }

    try {
        $d['HinhAnh'] = upload_image(
            $_FILES['HinhAnh'] ?? [],
            $old['HinhAnh'] ?? null
        );
    } catch (RuntimeException $e) {
        return $e->getMessage();
    }

    $newImage = $d['HinhAnh'] !== ($old['HinhAnh'] ?? null)
        ? $d['HinhAnh']
        : null;

    $pdo = db();

    for ($attempt = 0; ; $attempt++) {
        try {
            $pdo->beginTransaction();
            $pid = SanPham::save($d, $id);

            // Chỉ động tới bảng giảm giá khi có mốc mới hoặc cần xóa mốc cũ
            if ($tiers || GiamGia::tiers($pid)) {
                GiamGia::replace($pid, $tiers, $giamGiaBatDau);
            }

            $pdo->commit();
            break;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Hai người cùng thêm sản phẩm một lúc và trùng SKU tự sinh: lấy số kế tiếp rồi thử lại
            $dupSku = $e instanceof PDOException && (int)($e->errorInfo[1] ?? 0) === 1062;
            if (!$id && $dupSku && $attempt < 4) {
                $d['MaSKU'] = SanPham::suggestSku($category['TenDanhMuc'], $d['TenSanPham']);
                continue;
            }

            delete_image($newImage);
            return 'Không thể lưu sản phẩm, vui lòng thử lại.';
        }
    }

    if ($newImage && !empty($old['HinhAnh'])) {
        delete_image($old['HinhAnh']);
    }

    flash(
        'success',
        $id ? 'Đã cập nhật sản phẩm.' : 'Đã thêm sản phẩm mới.'
    );

    redirect('admin/sanpham/index.php');

    return null;
}


    public static function handleList(): void
{
    if (!is_post()) return;

    csrf_check();

    if (post('action') === 'toggle') {

        // Chỉ quản trị viên được ẩn/hiện sản phẩm
        if (!is_admin()) {
            flash('danger', 'Bạn không có quyền thay đổi trạng thái sản phẩm.');
            redirect('admin/sanpham/index.php');
        }

        $sp = SanPham::find((int)post('id'));

        if ($sp) {
            SanPham::setStatus(
                (int)$sp['MaSanPham'],
                $sp['TrangThai'] === 'HIEN' ? 'AN' : 'HIEN'
            );

            flash(
                'success',
                $sp['TrangThai'] === 'HIEN'
                    ? 'Đã ẩn sản phẩm khỏi website.'
                    : 'Đã hiển thị sản phẩm trên website.'
            );
        }
    }

    redirect($_SERVER['REQUEST_URI']);
}
}
