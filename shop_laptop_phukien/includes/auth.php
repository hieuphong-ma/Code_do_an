<?php
/** Kiểm tra đăng nhập & phân quyền (bản đã sửa) */

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

function current_user(): ?array { return $_SESSION['user'] ?? null; }

/** Mỗi 60 giây đối chiếu lại tài khoản trong DB: bị khóa → đăng xuất; đổi vai trò → cập nhật. */
function auth_revalidate(): void
{
    $u = $_SESSION['user'] ?? null;
    if (!$u || time() - ($u['checked'] ?? 0) < 60) return;
    try {
        $s = db()->prepare('SELECT VaiTro, TrangThai FROM TaiKhoan WHERE MaTaiKhoan = ?');
        $s->execute([$u['id']]);
        $tk = $s->fetch();
    } catch (Throwable $e) { return; }   // lỗi DB tạm thời: giữ nguyên phiên
    if (!$tk || $tk['TrangThai'] !== 'HOAT_DONG') {
        unset($_SESSION['user']);
        flash('warning', 'Tài khoản của bạn đã bị khóa hoặc không còn tồn tại.');
        return;
    }
    $_SESSION['user']['role'] = $tk['VaiTro'];
    $_SESSION['user']['checked'] = time();
}
function is_staff(): bool { return in_array(current_user()['role'] ?? '', ['NHAN_VIEN', 'QUAN_TRI'], true); }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'QUAN_TRI'; }

function is_ajax(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_login(): void
{
    if (!current_user()) {
        if (is_ajax()) {
            json_out(['ok' => false, 'message' => 'Vui lòng đăng nhập để tiếp tục.', 'login' => true], 401);
        }
        flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('auth/login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
    }
}

function require_customer(): void
{
    require_login();
    if (current_user()['role'] !== 'KHACH_HANG') {
        if (is_ajax()) {
            json_out(['ok' => false, 'message' => 'Chức năng này chỉ dành cho tài khoản khách hàng.'], 403);
        }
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
/** Chỉ cho phép quản trị viên truy cập */
function require_admin(): void
{
    require_staff(true);
}
/** Chỉ cho phép chuyển hướng nội bộ sau đăng nhập.
 *  REQUEST_URI chỉ là đường dẫn, nên so với phần path của BASE_URL. */
function safe_next(?string $next): ?string
{
    if (!$next || str_contains($next, '\\') || str_starts_with($next, '//')) return null;
    $base = rtrim((string) parse_url(BASE_URL, PHP_URL_PATH), '/');
    return ($next === $base || str_starts_with($next, $base . '/')) ? $next : null;
}
