<?php
/** Kiểm tra đăng nhập & phân quyền */

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_staff(): bool { return in_array(current_user()['role'] ?? '', ['NHAN_VIEN', 'QUAN_TRI'], true); }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'QUAN_TRI'; }

function require_login(): void
{
    if (!current_user()) {
        flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('auth/login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
    }
}

function require_customer(): void
{
    require_login();
    if (current_user()['role'] !== 'KHACH_HANG') {
        flash('warning', 'Chức năng này dành cho tài khoản khách hàng.');
        redirect('admin/index.php');
    }
}

function require_staff(bool $adminOnly = false): void
{
    require_login();
    if (!is_staff()) { flash('danger', 'Bạn không có quyền truy cập khu vực quản trị.'); redirect('index.php'); }
    if ($adminOnly && !is_admin()) { flash('danger', 'Chỉ quản trị viên mới được dùng chức năng này.'); redirect('admin/index.php'); }
}

/** Chỉ cho phép chuyển hướng nội bộ sau đăng nhập */
function safe_next(?string $next): ?string
{
    return ($next && str_starts_with($next, BASE_URL . '/') && !str_contains($next, '//', 1)) ? $next : null;
}
