<?php
class DanhMucController
{
    public static function handle(): void
    {
        if (!is_post()) return;
        csrf_check();
        $act = post('action'); $id = (int)post('id');
        if ($act === 'save') {
            $d = ['TenDanhMuc' => post('TenDanhMuc'), 'MoTa' => post('MoTa'), 'TrangThai' => post('TrangThai') === 'AN' ? 'AN' : 'HIEN'];
            if (mb_strlen($d['TenDanhMuc']) < 2) flash('danger', 'Tên danh mục tối thiểu 2 ký tự.');
            elseif (DanhMuc::nameExists($d['TenDanhMuc'], $id)) flash('danger', 'Tên danh mục đã tồn tại.');
            else { DanhMuc::save($d, $id); flash('success', $id ? 'Đã cập nhật danh mục.' : 'Đã thêm danh mục.'); }
        } elseif ($act === 'delete') {
            if (DanhMuc::productCount($id) > 0) flash('danger', 'Danh mục đang có sản phẩm, không thể xóa. Hãy chuyển sang trạng thái Ẩn.');
            else { DanhMuc::delete($id); flash('success', 'Đã xóa danh mục.'); }
        }
        redirect('admin/danhmuc/index.php');
    }
}
