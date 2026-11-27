
<?php
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['TenDangNhap'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $phone = trim($_POST['SoDienThoai'] ?? '');
    $password = $_POST['MatKhau'] ?? '';
    $confirm = $_POST['XacNhanMatKhau'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif (strlen($password) < 8) {
        $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
    } elseif ($password !== $confirm) {
        $error = 'Mật khẩu xác nhận không khớp.';
    } else {

        // Kiểm tra username hoặc email đã tồn tại
        $check = $pdo->prepare("
            SELECT MaTaiKhoan
            FROM TaiKhoan
            WHERE TenDangNhap = ? OR Email = ?
        ");

        $check->execute([$username, $email]);

        if ($check->fetch()) {
            $error = 'Tên đăng nhập hoặc email đã tồn tại.';
        } else {

            try {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare("
                    INSERT INTO TaiKhoan
                    (
                        TenDangNhap,
                        Email,
                        MatKhau,
                        SoDienThoai,
                        VaiTro,
                        TrangThai
                    )
                    VALUES (?, ?, ?, ?, 'KHACH_HANG', 'HOAT_DONG')
                ");

                $stmt->execute([
                    $username,
                    $email,
                    $hashedPassword,
                    $phone
                ]);

                header(
                    'Location: /shop_laptop_phukien/auth/login.php?registered=1'
                );

                exit;

            } catch (PDOException $e) {
                $error = 'Không thể tạo tài khoản. Vui lòng thử lại.';
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="card auth-card shadow border-0">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">

                <i class="bi bi-person-plus-fill text-primary"
                   style="font-size:50px"></i>

                <h2 class="fw-bold mt-2">
                    Đăng ký tài khoản
                </h2>

                <p class="text-muted">
                    Tạo tài khoản PHONG COMPUTER
                </p>

            </div>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Tên đăng nhập
                    </label>

                    <input type="text"
                           name="TenDangNhap"
                           class="form-control"
                           value="<?= e($_POST['TenDangNhap'] ?? '') ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="Email"
                           class="form-control"
                           value="<?= e($_POST['Email'] ?? '') ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Số điện thoại
                    </label>

                    <input type="text"
                           name="SoDienThoai"
                           class="form-control"
                           value="<?= e($_POST['SoDienThoai'] ?? '') ?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Mật khẩu
                    </label>

                    <input type="password"
                           name="MatKhau"
                           class="form-control"
                           minlength="8"
                           required>

                    <div class="form-text">
                        Mật khẩu tối thiểu 8 ký tự.
                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Xác nhận mật khẩu
                    </label>

                    <input type="password"
                           name="XacNhanMatKhau"
                           class="form-control"
                           minlength="8"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-2">

                    <i class="bi bi-person-plus"></i>
                    Đăng ký

                </button>

            </form>

            <div class="text-center mt-4">

                Đã có tài khoản?

                <a href="/shop_laptop_phukien/auth/login.php">
                    Đăng nhập
                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
