
<?php
class DanhMucController
{
    public static function handle(): void
    {
        if (!is_post()) return;

        // Kiểm tra CSRF
        csrf_check();

        // Chỉ QUAN_TRI được thao tác
        $user = current_user();

        if (($user['role'] ?? '') !== 'QUAN_TRI') {
            http_response_code(403);
            exit('Bạn không có quyền thực hiện chức năng này.');
        }

        $act = post('action');
        $id = (int)post('id');

        if ($act === 'save') {

            $ten = trim(post('TenDanhMuc'));
            $mota = trim(post('MoTa'));

            $d = [
                'TenDanhMuc' => $ten,
                'MoTa' => $mota,
                'TrangThai' => post('TrangThai') === 'AN' ? 'AN' : 'HIEN'
            ];

            if (mb_strlen($ten) < 2) {
                flash('danger', 'Tên danh mục tối thiểu 2 ký tự.');
            }
            elseif ($id > 0 && !DanhMuc::find($id)) {
                flash('danger', 'Danh mục không tồn tại.');
            }
            elseif (DanhMuc::nameExists($ten, $id)) {
                flash('danger', 'Tên danh mục đã tồn tại.');
            }
            else {
                DanhMuc::save($d, $id);
                flash('success', $id > 0
                    ? 'Đã cập nhật danh mục.'
                    : 'Đã thêm danh mục.');
            }

        } elseif ($act === 'delete') {

            if ($id <= 0 || !DanhMuc::find($id)) {
                flash('danger', 'Danh mục không tồn tại.');
            }
            elseif (DanhMuc::productCount($id) > 0) {
                flash('danger', 'Danh mục đang có sản phẩm, không thể xóa. Hãy chuyển sang trạng thái Ẩn.');
            }
            else {
                DanhMuc::delete($id);
                flash('success', 'Đã xóa danh mục.');
            }
        }

        redirect('admin/danhmuc/index.php');
    }
}
