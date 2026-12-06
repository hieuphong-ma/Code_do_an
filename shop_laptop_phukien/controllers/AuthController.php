<?php
class AuthController
{
    /** Quy tắc mật khẩu dùng chung cho đăng ký, đổi/đặt lại mật khẩu và tạo nhân viên. */
    public static function validPassword(string $p): ?string
    {
        if (mb_strlen($p) < 8) return 'Mật khẩu phải có ít nhất 8 ký tự.';
        if (!preg_match('/[^A-Za-z0-9]/', $p)) return 'Mật khẩu phải có ít nhất 1 ký tự đặc biệt (ví dụ: ! @ # $ %).';
        return null;
    }

    /** Số giây còn bị chặn cho một loại thao tác (0 = chưa bị chặn). Đếm theo phiên. */
    private static function throttle(string $key): int
    {
        return max(0, ($_SESSION["block_$key"] ?? 0) - time());
    }

    private static function failed(string $key, int $max = 5, int $lockSeconds = 60): void
    {
        $_SESSION["fail_$key"] = ($_SESSION["fail_$key"] ?? 0) + 1;
        if ($_SESSION["fail_$key"] >= $max) {
            $_SESSION["block_$key"] = time() + $lockSeconds;
            $_SESSION["fail_$key"] = 0;
        }
    }

    public static function startSession(array $tk): void
    {
        session_regenerate_id(true);
        $u = ['id' => (int)$tk['MaTaiKhoan'], 'username' => $tk['TenDangNhap'], 'email' => $tk['Email'],
              'role' => $tk['VaiTro'], 'name' => $tk['TenDangNhap'], 'kh_id' => null, 'nv_id' => null];
        if ($tk['VaiTro'] === 'KHACH_HANG') {
            $kh = KhachHang::byAccount((int)$tk['MaTaiKhoan']);
            if (!$kh) { KhachHang::createFor((int)$tk['MaTaiKhoan'], $tk['TenDangNhap']); $kh = KhachHang::byAccount((int)$tk['MaTaiKhoan']); }
            $u['kh_id'] = (int)$kh['MaKhachHang'];
            $u['name'] = $kh['HoTen'];
        } else {
            $nv = NhanVien::byAccount((int)$tk['MaTaiKhoan']);
            if (!$nv) { NhanVien::createFor((int)$tk['MaTaiKhoan'], $tk['TenDangNhap']); $nv = NhanVien::byAccount((int)$tk['MaTaiKhoan']); }
            $u['nv_id'] = (int)$nv['MaNhanVien'];
            $u['name'] = $nv['HoTen'];
        }
        $_SESSION['user'] = $u;
    }

    /** @return string|null thông báo lỗi; thành công thì chuyển hướng */
    public static function login(): ?string
    {
        if ($wait = self::throttle('login')) {
            return 'Bạn đã nhập sai quá nhiều lần. Thử lại sau ' . $wait . ' giây.';
        }
        $tk = TaiKhoan::findByLogin(post('login'));
        if (!$tk || !password_verify($_POST['password'] ?? '', $tk['MatKhau'])) {
            self::failed('login');
            return 'Tên đăng nhập hoặc mật khẩu không đúng.';
        }
        if ($tk['TrangThai'] !== 'HOAT_DONG') return 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.';
        unset($_SESSION['fail_login'], $_SESSION['block_login']);
        self::startSession($tk);
        flash('success', 'Xin chào ' . $_SESSION['user']['name'] . '!');
        redirect(safe_next($_GET['next'] ?? null) ?? (is_staff() ? 'admin/index.php' : 'index.php'));
        return null;
    }

    public static function register(): ?string
    {
        $user = post('username'); $email = strtolower(post('email')); $name = post('hoten');
        $phone = post('sdt'); $pass = $_POST['password'] ?? ''; $pass2 = $_POST['password2'] ?? '';
        if (mb_strlen($name) < 2) return 'Vui lòng nhập họ tên.';
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $user)) return 'Tên đăng nhập 3–50 ký tự, chỉ gồm chữ không dấu, số, dấu chấm và gạch dưới.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Email không hợp lệ.';
        if (!validate_phone($phone)) return 'Số điện thoại phải gồm 10 số và bắt đầu bằng 0.';
        if ($err = self::validPassword($pass)) return $err;
        if ($pass !== $pass2) return 'Mật khẩu nhập lại không khớp.';
        if (TaiKhoan::exists('TenDangNhap', $user)) return 'Tên đăng nhập đã được sử dụng.';
        if (TaiKhoan::exists('Email', $email)) return 'Email đã được đăng ký.';

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $id = TaiKhoan::create($user, $email, $pass, $phone, 'KHACH_HANG');
            KhachHang::createFor($id, $name);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            return 'Không thể tạo tài khoản, vui lòng thử lại.';
        }
        flash('success', 'Đăng ký thành công! Hãy đăng nhập để mua sắm.');
        redirect('auth/login.php');
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        flash('success', 'Bạn đã đăng xuất.');
        redirect('index.php');
    }

    /** Quên mật khẩu (không cần gửi mail trên XAMPP): đối chiếu email + số điện thoại đã đăng ký */
    public static function forgot(): ?string
    {
        if ($wait = self::throttle('forgot')) return 'Bạn thử quá nhiều lần. Vui lòng đợi ' . $wait . ' giây.';
        $tk = TaiKhoan::findByLogin(strtolower(post('email')));
        // Chỉ khách hàng được tự đặt lại bằng email + SĐT. Tài khoản nhân viên/quản trị phải nhờ quản trị viên
        // đặt lại, vì chỉ cần biết email + SĐT là chiếm được tài khoản quyền cao.
        if (!$tk || $tk['VaiTro'] !== 'KHACH_HANG' || $tk['Email'] !== strtolower(post('email')) || $tk['SoDienThoai'] !== post('sdt')) {
            self::failed('forgot', 5, 300);
            return 'Email và số điện thoại không khớp với tài khoản khách hàng nào.';
        }
        if ($tk['TrangThai'] !== 'HOAT_DONG') return 'Tài khoản đã bị khóa.';
        $_SESSION['reset_uid'] = (int)$tk['MaTaiKhoan'];
        $_SESSION['reset_exp'] = time() + 600;
        redirect('auth/reset-password.php');
        return null;
    }

    public static function reset(): ?string
    {
        if (empty($_SESSION['reset_uid']) || ($_SESSION['reset_exp'] ?? 0) < time()) {
            unset($_SESSION['reset_uid'], $_SESSION['reset_exp']);
            return 'Phiên đặt lại mật khẩu đã hết hạn. Vui lòng thực hiện lại.';
        }
        $p = $_POST['password'] ?? '';
        if ($err = self::validPassword($p)) return $err;
        if ($p !== ($_POST['password2'] ?? '')) return 'Mật khẩu nhập lại không khớp.';
        TaiKhoan::setPassword((int)$_SESSION['reset_uid'], $p);
        unset($_SESSION['reset_uid'], $_SESSION['reset_exp']);
        flash('success', 'Đặt lại mật khẩu thành công. Hãy đăng nhập.');
        redirect('auth/login.php');
        return null;
    }

    public static function changePassword(int $accountId): ?string
    {
        $tk = TaiKhoan::find($accountId);
        if (!password_verify($_POST['old'] ?? '', $tk['MatKhau'])) return 'Mật khẩu hiện tại không đúng.';
        $p = $_POST['password'] ?? '';
        if ($err = self::validPassword($p)) return $err;
        if ($p !== ($_POST['password2'] ?? '')) return 'Mật khẩu nhập lại không khớp.';
        TaiKhoan::setPassword($accountId, $p);
        return null;
    }
}
