
<?php
require_once __DIR__ . '/../includes/functions.php';

$error = '';

if (logged()) {
    header('Location: /shop_laptop_phukien/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {

        $error = 'Vui lòng nhập tài khoản và mật khẩu.';

    } else {

        $stmt = $pdo->prepare("
            SELECT *
            FROM TaiKhoan
            WHERE TenDangNhap = ? OR Email = ?
            LIMIT 1
        ");

        $stmt->execute([$login, $login]);

        $account = $stmt->fetch();

        if (!$account) {

            $error = 'Tài khoản hoặc mật khẩu không chính xác.';

        } elseif ($account['TrangThai'] !== 'HOAT_DONG') {

            $error = 'Tài khoản của bạn đang bị khóa.';

        } elseif (!password_verify(
            $password,
            $account['MatKhau']
        )) {

            $error = 'Tài khoản hoặc mật khẩu không chính xác.';

        } else {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'MaTaiKhoan' => $account['MaTaiKhoan'],
                'TenDangNhap' => $account['TenDangNhap'],
                'Email' => $account['Email'],
                'SoDienThoai' => $account['SoDienThoai'],
                'VaiTro' => $account['VaiTro']
            ];

            header('Location: /shop_laptop_phukien/index.php');
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="card auth-card shadow border-0">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">

                <i class="bi bi-person-circle text-primary"
                   style="font-size:55px"></i>

                <h2 class="fw-bold mt-2">
                    Đăng nhập
                </h2>

                <p class="text-muted">
                    Chào mừng bạn đến với PHONG COMPUTER
                </p>

            </div>

            <?php if (isset($_GET['registered'])): ?>

                <div class="alert alert-success">
                    Đăng ký thành công!
                    Vui lòng đăng nhập.
                </div>

            <?php endif; ?>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Email hoặc tên đăng nhập
                    </label>

                    <input type="text"
                           name="login"
                           class="form-control"
                           value="<?= e($_POST['login'] ?? '') ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Mật khẩu
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>

                </div>

                <div class="d-flex justify-content-end mb-3">

                    <a href="/shop_laptop_phukien/auth/forgot.php"
                       class="text-decoration-none">

                        Quên mật khẩu?

                    </a>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-2">

                    <i class="bi bi-box-arrow-in-right"></i>
                    Đăng nhập

                </button>

            </form>

            <div class="text-center mt-4">

                Chưa có tài khoản?

                <a href="/shop_laptop_phukien/auth/register.php">
                    Đăng ký ngay
                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
