<?php
class NhanVienController
{
    public static function handle(): void
    {
        if (!is_post()) return;
        csrf_check();
        $act = post('action');
        try {
            if ($act === 'create') self::create();
            elseif ($act === 'update') self::update();
        } catch (RuntimeException $e) {
            flash('danger', $e->getMessage());
        }
        redirect('admin/nhanvien/index.php');
    }

    private static function create(): void
    {
        $user = post('username'); $email = strtolower(post('email')); $phone = post('sdt'); $pass = $_POST['password'] ?? '';
        $role = post('role') === 'QUAN_TRI' ? 'QUAN_TRI' : 'NHAN_VIEN';
        if (mb_strlen(post('HoTen')) < 2) throw new RuntimeException('Vui lòng nhập họ tên.');
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $user)) throw new RuntimeException('Tên đăng nhập không hợp lệ.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Email không hợp lệ.');
        if ($phone !== '' && !validate_phone($phone)) throw new RuntimeException('Số điện thoại không hợp lệ.');
        if ($err = AuthController::validPassword($pass)) throw new RuntimeException($err);
        if (TaiKhoan::exists('TenDangNhap', $user)) throw new RuntimeException('Tên đăng nhập đã tồn tại.');
        if (TaiKhoan::exists('Email', $email)) throw new RuntimeException('Email đã tồn tại.');
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $tid = TaiKhoan::create($user, $email, $pass, $phone, $role);
            NhanVien::createFor($tid, post('HoTen'), post('ChucVu') ?: null, post('NgayVaoLam'), post('DiaChi') ?: null);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw new RuntimeException('Không thể tạo nhân viên.'); }
        flash('success', 'Đã thêm nhân viên "' . post('HoTen') . '".');
    }

    private static function update(): void
    {
        $id = (int)post('id');
        $nv = NhanVien::find($id);
        if (!$nv) throw new RuntimeException('Không tìm thấy nhân viên.');
        if (mb_strlen(post('HoTen')) < 2) throw new RuntimeException('Họ tên không hợp lệ.');
        $status = post('TrangThai') === 'NGHI_VIEC' ? 'NGHI_VIEC' : 'DANG_LAM';
        $self = (int)$nv['MaTaiKhoan'] === (int)current_user()['id'];
        if ($self && $status === 'NGHI_VIEC') throw new RuntimeException('Bạn không thể tự cho mình nghỉ việc.');
        NhanVien::update($id, ['HoTen' => post('HoTen'), 'ChucVu' => post('ChucVu'), 'NgayVaoLam' => post('NgayVaoLam'),
                               'DiaChi' => post('DiaChi'), 'TrangThai' => $status]);
        // Nghỉ việc => khóa tài khoản; đi làm lại => mở khóa
        TaiKhoan::setStatus((int)$nv['MaTaiKhoan'], $status === 'NGHI_VIEC' ? 'KHOA' : 'HOAT_DONG');
        if (!$self && in_array(post('role'), ['NHAN_VIEN', 'QUAN_TRI'], true)) TaiKhoan::setRole((int)$nv['MaTaiKhoan'], post('role'));
        flash('success', 'Đã cập nhật nhân viên.');
    }
}
