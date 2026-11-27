
<?php
require_once __DIR__ . '/functions.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHONG COMPUTER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link href="/shop_laptop_phukien/assets/css/style.css?v=1000"
          rel="stylesheet">

    <style>
        /* THANH MENU */
        .main-navbar {
            background: linear-gradient(90deg, #101828, #182848) !important;
            min-height: 70px;
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
            border-bottom: 2px solid #0d6efd;
        }

        /* LOGO */
        .main-navbar .navbar-brand {
            color: #ffffff !important;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .main-navbar .navbar-brand i {
            color: #60a5fa !important;
        }

        /* MENU TRANG CHỦ - SẢN PHẨM */
        .main-navbar .navbar-nav .nav-link {
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 600;
            padding: 10px 15px !important;
            margin: 0 3px;
            opacity: 1 !important;
            border-radius: 7px;
            transition: .2s;
        }

        .main-navbar .navbar-nav .nav-link i {
            color: #ffffff !important;
            margin-right: 5px;
        }

        .main-navbar .navbar-nav .nav-link:hover,
        .main-navbar .navbar-nav .nav-link.active {
            color: #ffffff !important;
            background: #0d6efd !important;
        }

        /* GIỎ HÀNG */
        .main-navbar .pc-cart {
            color: #ffffff !important;
            border: 1px solid #ffffff !important;
            background: transparent !important;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        .main-navbar .pc-cart:hover {
            background: #0d6efd !important;
            border-color: #0d6efd !important;
        }

        /* ĐĂNG NHẬP */
        .main-navbar .pc-login {
            color: #ffffff !important;
            border: 1px solid #ffffff !important;
            background: transparent !important;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        .main-navbar .pc-login:hover {
            color: #162b50 !important;
            background: #ffffff !important;
        }

        /* ĐĂNG KÝ */
        .main-navbar .pc-register {
            color: #ffffff !important;
            background: #0d6efd !important;
            border: 1px solid #0d6efd !important;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        .main-navbar .pc-register:hover {
            background: #0b5ed7 !important;
        }

        /* AVATAR */
        .main-navbar .avatar {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
        }

        /* PROFILE */
        .profile-box {
            min-width: 280px;
            border-radius: 12px;
        }

        /* MOBILE */
        @media(max-width: 991px) {
            .main-navbar .navbar-nav {
                padding: 12px 0;
            }

            .main-navbar .navbar-nav .nav-link {
                margin: 3px 0;
            }

            .main-navbar .pc-actions {
                padding-bottom: 12px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark main-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold"
           href="/shop_laptop_phukien/index.php">

            <i class="bi bi-pc-display-horizontal"></i>
            PHONG COMPUTER

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link"
                       href="/shop_laptop_phukien/index.php">

                        <i class="bi bi-house"></i>
                        Trang chủ

                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="/shop_laptop_phukien/sanpham.php">

                        <i class="bi bi-grid"></i>
                        Sản phẩm

                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap pc-actions">

                <a href="/shop_laptop_phukien/cart.php"
                   class="pc-cart">

                    <i class="bi bi-cart3"></i>
                    Giỏ hàng

                    <span class="badge bg-danger">
                        <?= cart_count($pdo) ?>
                    </span>

                </a>

                <?php if (logged()): ?>

                    <?php
                    $u = current_user();
                    $avatar = avatar_letter();
                    ?>

                    <div class="dropdown">

                        <button class="btn btn-primary avatar"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                            <?= e($avatar) ?>

                        </button>

                        <div class="dropdown-menu dropdown-menu-end profile-box p-3 shadow">

                            <div class="d-flex align-items-center gap-2">

                                <div class="avatar bg-primary text-white">
                                    <?= e($avatar) ?>
                                </div>

                                <div>
                                    <strong>
                                        <?= e($u['TenDangNhap']) ?>
                                    </strong>

                                    <div class="small text-muted">
                                        Tài khoản
                                    </div>
                                </div>

                            </div>

                            <hr>

                            <div class="small text-muted">Email</div>

                            <div class="fw-semibold mb-2">
                                <?= e(mask_email($u['Email'] ?? '')) ?>
                            </div>

                            <div class="small text-muted">Điện thoại</div>

                            <div class="fw-semibold mb-2">
                                <?= e(mask_phone($u['SoDienThoai'] ?? '')) ?>
                            </div>

                            <hr>

                            <a href="/shop_laptop_phukien/auth/logout.php"
                               class="btn btn-outline-danger w-100"
                               onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">

                                <i class="bi bi-box-arrow-right"></i>
                                Đăng xuất

                            </a>

                        </div>

                    </div>

                <?php else: ?>

                    <a href="/shop_laptop_phukien/auth/login.php"
                       class="pc-login">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Đăng nhập

                    </a>

                    <a href="/shop_laptop_phukien/auth/register.php"
                       class="pc-register">

                        <i class="bi bi-person-plus"></i>
                        Đăng ký

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>
</nav>
