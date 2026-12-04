<?php
class SanPhamController
{
    /** Xử lý form thêm/sửa sản phẩm (admin). Trả về lỗi hoặc chuyển hướng. */
    
public static function save(int $id = 0): ?string
{
    // Lấy thông tin sản phẩm cũ
    $old = $id ? SanPham::find($id) : null;

    // Nhận dữ liệu danh mục
    $maDanhMuc = (int)post('MaDanhMuc');
    $category = DanhMuc::find($maDanhMuc);

    if (!$category) {
        return 'Vui lòng chọn danh mục.';
    }

    // Kiểm tra danh mục Laptop
    $isLaptop = stripos($category['TenDanhMuc'], 'Laptop') === 0;

    // Nhận dữ liệu từ form
    $d = [
        'MaDanhMuc' => $maDanhMuc,
        'TenSanPham' => trim(post('TenSanPham')),
        'MaSKU' => strtoupper(trim(post('MaSKU'))),
        'MoTa' => post('MoTa'),

        // Cấu hình laptop
        'RAM' => $isLaptop ? post('RAM') : null,
        'VGA' => $isLaptop ? post('VGA') : null,
        'SSD' => $isLaptop ? post('SSD') : null,

        'GiaNhap' => (float)post('GiaNhap', 0),
        'GiaBan' => (float)post('GiaBan', 0),

        'TrangThai' => post('TrangThai') === 'AN' ? 'AN' : 'HIEN',
        'SoLuongTon' => max(0, (int)post('SoLuongTon', 0)),
    ];

    // Kiểm tra dữ liệu
    if (mb_strlen($d['TenSanPham']) < 3) {
        return 'Tên sản phẩm tối thiểu 3 ký tự.';
    }

    if ($d['MaSKU'] === '' || !preg_match('/^[A-Z0-9\-_.]{2,60}$/', $d['MaSKU'])) {
        return 'Mã SKU chỉ gồm chữ hoa, số, gạch ngang/dưới.';
    }

    if (SanPham::skuExists($d['MaSKU'], $id)) {
        return 'Mã SKU đã tồn tại.';
    }

    if ($d['GiaBan'] <= 0) {
        return 'Giá bán phải lớn hơn 0.';
    }

    if ($d['GiaNhap'] < 0) {
        return 'Giá nhập không hợp lệ.';
    }

    // Kiểm tra cấu hình laptop
    if ($isLaptop) {
        if (empty($d['RAM'])) {
            return 'Vui lòng chọn RAM cho laptop.';
        }

        if (empty($d['VGA'])) {
            return 'Vui lòng chọn card đồ họa VGA.';
        }

        if (empty($d['SSD'])) {
            return 'Vui lòng chọn dung lượng SSD.';
        }
    }

    // Xử lý hình ảnh
    try {
        $d['HinhAnh'] = upload_image(
            $_FILES['HinhAnh'] ?? [],
            $old['HinhAnh'] ?? null
        );
    } catch (RuntimeException $e) {
        return $e->getMessage();
    }

    // Lưu sản phẩm
    SanPham::save($d, $id);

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
            $sp = SanPham::find((int)post('id'));
            if ($sp) {
                SanPham::setStatus((int)$sp['MaSanPham'], $sp['TrangThai'] === 'HIEN' ? 'AN' : 'HIEN');
                flash('success', $sp['TrangThai'] === 'HIEN' ? 'Đã ẩn sản phẩm khỏi website.' : 'Đã hiển thị sản phẩm trên website.');
            }
        }
        redirect($_SERVER['REQUEST_URI']);
    }
}
