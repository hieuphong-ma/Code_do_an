
<?php
$cats = DanhMuc::all(true);
$curQ = get('q');
?>

<nav class="navbar navbar-expand-lg tz-navbar sticky-top">
    <div class="tz-navbar-inner">

        <!-- LOGO -->
        <a class="tz-logo" href="<?= url() ?>">
            <span class="tz-logo-icon">
                <i class="bi bi-cpu-fill"></i>
            </span>
            <span><?= e(APP_NAME) ?></span>
        </a>

        <!-- NÚT MENU MOBILE -->
        <button class="tz-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#nav"
                aria-label="Mở menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse tz-collapse" id="nav">

            <!-- TÌM KIẾM -->
            <form class="tz-search"
                  action="<?= url('pages/sanpham.php') ?>"
                  method="get"
                  role="search">

                <input
                    type="search"
                    name="q"
                    value="<?= e($curQ) ?>"
                    placeholder="Tìm laptop RTX 4060, MacBook, ThinkPad..."
                    aria-label="Tìm kiếm">

                <button type="submit" aria-label="Tìm">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <!-- MENU -->
            <ul class="tz-menu">

                <!-- DANH MỤC -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active"
                       href="#"
                       data-bs-toggle="dropdown">
                        Danh mục
                    </a>

                    <ul class="dropdown-menu">
                        <?php foreach ($cats as $c): ?>
                            <li>
                                <a class="dropdown-item"
                                   href="<?= url('pages/sanpham.php?danhmuc=' . $c['MaDanhMuc']) ?>">
                                    <?= e($c['TenDanhMuc']) ?>
                                    <small class="text-muted">
                                        (<?= $c['SoSP'] ?>)
                                    </small>
                                </a>
                            </li>
                        <?php endforeach; ?>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item"
                               href="<?= url('pages/sanpham.php') ?>">
                                Tất cả sản phẩm
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a class="nav-link"
                       href="<?= url('pages/gioithieu.php') ?>">
                        Giới thiệu
                    </a>
                </li>

                <li>
                    <a class="nav-link"
                       href="<?= url('pages/lienhe.php') ?>">
                        Liên hệ
                    </a>
                </li>

                <!-- GIỎ HÀNG -->
                <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>
                    <li>
                        <a class="tz-cart"
                           href="<?= url('pages/giohang.php') ?>"
                           aria-label="Giỏ hàng">

                            <i class="bi bi-bag"></i>

                            <?php if ($cartCount): ?>
                                <span class="tz-cart-count">
                                    <?= $cartCount ?>
                                </span>
                            <?php endif; ?>

                        </a>
                    </li>
                <?php endif; ?>

                <!-- TÀI KHOẢN ĐÃ ĐĂNG NHẬP -->
                <?php if ($u): ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?= e($u['name']) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <?php if (is_staff()): ?>

                                <li>
                                    <a class="dropdown-item"
                                       href="<?= url('admin/index.php') ?>">
                                        <i class="bi bi-speedometer2"></i>
                                        Trang quản trị
                                    </a>
                                </li>

                            <?php else: ?>

                                <li>
                                    <a class="dropdown-item"
                                       href="<?= url('pages/taikhoan.php') ?>">
                                        <i class="bi bi-person"></i>
                                        Tài khoản của tôi
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="<?= url('pages/taikhoan.php?tab=donhang') ?>">
                                        <i class="bi bi-box-seam"></i>
                                        Đơn hàng
                                    </a>
                                </li>

                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form method="post"
                                      action="<?= url('auth/logout.php') ?>">
                                    <?= csrf_field() ?>

                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right"></i>
                                        Đăng xuất
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </li>

                <?php else: ?>

                    <!-- CHƯA ĐĂNG NHẬP -->
                    <li>
                        <a class="tz-login"
                           href="<?= url('auth/login.php') ?>">
                            Đăng nhập
                        </a>
                    </li>

                    <li>
                        <a class="tz-register"
                           href="<?= url('auth/register.php') ?>">
                            Đăng ký
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
