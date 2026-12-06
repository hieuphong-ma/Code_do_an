<?php
/** Layout quản trị. Trang cần đặt $adminTitle, $active trước khi include. */
$adminTitle = $adminTitle ?? 'Quản trị';
$active = $active ?? '';
$u = current_user();
$menu = [
    'dashboard' => ['admin/index.php', 'bi-speedometer2', 'Tổng quan', false],
    'donhang'   => ['admin/donhang/index.php', 'bi-receipt', 'Đơn hàng', false],
    'sanpham'   => ['admin/sanpham/index.php', 'bi-laptop', 'Sản phẩm', false],
    'danhmuc'   => ['admin/danhmuc/index.php', 'bi-tags', 'Danh mục', false],
    'kho'       => ['admin/kho/index.php', 'bi-boxes', 'Kho hàng', false],
    'khachhang' => ['admin/khachhang/index.php', 'bi-people', 'Khách hàng', false],
    'nhanvien'  => ['admin/nhanvien/index.php', 'bi-person-badge', 'Nhân viên', true],
    'taikhoan'  => ['admin/taikhoan/index.php', 'bi-shield-lock', 'Tài khoản', true],
    'thongke'   => ['admin/thongke/index.php', 'bi-graph-up', 'Thống kê', false],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($adminTitle) ?> | Quản trị <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<div class="adm-wrap">
  <aside class="adm-side" id="side">
    <div class="adm-brand"><i class="bi bi-cpu-fill"></i> <?= APP_NAME ?> <small>Admin</small></div>
    <nav>
      <?php foreach ($menu as $k => [$href, $icon, $label, $adminOnly]): if ($adminOnly && !is_admin()) continue; ?>
        <a class="<?= $active === $k ? 'active' : '' ?>" href="<?= url($href) ?>"><i class="bi <?= $icon ?>"></i> <?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="adm-foot"><a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Xem website</a></div>
  </aside>
  <div class="adm-main">
    <header class="adm-top">
      <button class="btn btn-light d-lg-none" onclick="document.getElementById('side').classList.toggle('open')" aria-label="Menu"><i class="bi bi-list"></i></button>
      <h1 class="h5 mb-0"><?= e($adminTitle) ?></h1>
      <div class="ms-auto dropdown">
        <a href="#" class="text-dark dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= e($u['name']) ?>
          <span class="badge text-bg-<?= is_admin() ? 'danger' : 'primary' ?>"><?= is_admin() ? 'Quản trị' : 'Nhân viên' ?></span></a>
        <ul class="dropdown-menu dropdown-menu-end"><li><form method="post" action="<?= url('auth/logout.php') ?>"><?= csrf_field() ?><button class="dropdown-item">Đăng xuất</button></form></li></ul>
      </div>
    </header>
    <div class="adm-content"><?php render_flash(); ?>
