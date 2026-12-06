<?php $cats = DanhMuc::all(true); $curQ = get('q'); ?>
<div class="topbar d-none d-md-block">
  <div class="container d-flex justify-content-between">
    <span><i class="bi bi-telephone"></i> Hotline <?= SHOP_PHONE ?> · <?= SHOP_ADDRESS ?></span>
    <span>Miễn phí giao hàng cho đơn từ <?= money(FREE_SHIP_FROM) ?></span>
  </div>
</div>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="<?= url() ?>"><i class="bi bi-cpu-fill"></i> <?= APP_NAME ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <form class="search-form mx-lg-4 my-3 my-lg-0 flex-grow-1" action="<?= url('pages/sanpham.php') ?>" method="get" role="search">
        <div class="input-group">
          <input class="form-control" type="search" name="q" value="<?= e($curQ) ?>" placeholder="Tìm laptop, chuột, bàn phím, tai nghe…" aria-label="Tìm kiếm">
          <button class="btn btn-brand" aria-label="Tìm"><i class="bi bi-search"></i></button>
        </div>
      </form>
      <ul class="navbar-nav align-items-lg-center gap-lg-1">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Danh mục</a>
          <ul class="dropdown-menu">
            <?php foreach ($cats as $c): ?>
              <li><a class="dropdown-item" href="<?= url('pages/sanpham.php?danhmuc=' . $c['MaDanhMuc']) ?>"><?= e($c['TenDanhMuc']) ?> <small class="text-muted">(<?= $c['SoSP'] ?>)</small></a></li>
            <?php endforeach; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= url('pages/sanpham.php') ?>">Tất cả sản phẩm</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="<?= url('pages/gioithieu.php') ?>">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('pages/lienhe.php') ?>">Liên hệ</a></li>
        <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>
        <li class="nav-item">
          <a class="nav-link position-relative" href="<?= url('pages/giohang.php') ?>" aria-label="Giỏ hàng">
            <i class="bi bi-bag fs-5"></i>
            <?php if ($cartCount): ?><span class="cart-count"><?= $cartCount ?></span><?php endif; ?>
          </a>
        </li>
        <?php endif; ?>
        <?php if ($u): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= e($u['name']) ?></a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if (is_staff()): ?>
              <li><a class="dropdown-item" href="<?= url('admin/index.php') ?>"><i class="bi bi-speedometer2"></i> Trang quản trị</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="<?= url('pages/taikhoan.php') ?>"><i class="bi bi-person"></i> Tài khoản của tôi</a></li>
              <li><a class="dropdown-item" href="<?= url('pages/taikhoan.php?tab=donhang') ?>"><i class="bi bi-box-seam"></i> Đơn hàng</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li><form method="post" action="<?= url('auth/logout.php') ?>"><?= csrf_field() ?><button class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button></form></li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item"><a class="btn btn-outline-brand btn-sm ms-lg-2" href="<?= url('auth/login.php') ?>">Đăng nhập</a></li>
        <li class="nav-item"><a class="btn btn-brand btn-sm ms-lg-1" href="<?= url('auth/register.php') ?>">Đăng ký</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
