<?php
class KhachHangController
{
    public static function handle(): void
    {
        if (!is_post()) return;
        csrf_check();
        $id = (int)post('id');
        $kh = KhachHang::find($id);
        if (!$kh) { flash('danger', 'Không tìm thấy khách hàng.'); redirect('admin/khachhang/index.php'); }
        if (post('action') === 'save') {
            if (mb_strlen(post('HoTen')) < 2) flash('danger', 'Họ tên không hợp lệ.');
            else {
                KhachHang::update($id, ['HoTen' => post('HoTen'), 'NgaySinh' => post('NgaySinh'), 'GioiTinh' => post('GioiTinh'),
                                        'DiaChi' => post('DiaChi'), 'GhiChu' => post('GhiChu')]);
                flash('success', 'Đã cập nhật thông tin khách hàng.');
            }
        } elseif (post('action') === 'toggle') {
            $new = $kh['TrangThaiTK'] === 'HOAT_DONG' ? 'KHOA' : 'HOAT_DONG';
            TaiKhoan::setStatus((int)$kh['MaTaiKhoan'], $new);
            flash('success', $new === 'KHOA' ? 'Đã khóa tài khoản khách hàng.' : 'Đã mở khóa tài khoản.');
        }
        redirect('admin/khachhang/index.php');
    }
}
