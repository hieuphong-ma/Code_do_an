<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/* ESCAPE HTML */
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

/* KIỂM TRA ĐĂNG NHẬP */
function logged() {
    return isset($_SESSION['user']);
}

/* LẤY TÀI KHOẢN */
function current_user() {
    return $_SESSION['user'] ?? null;
}

/* ĐỊNH DẠNG TIỀN */
function format_price($price) {
    return number_format($price, 0, ',', '.') . ' VNĐ';
}

/* ẨN EMAIL */
function mask_email($email) {
    if (!$email || !str_contains($email, '@')) {
        return 'Chưa cập nhật';
    }

    $parts = explode('@', $email, 2);
    $name = $parts[0];
    $domain = $parts[1];

    if (strlen($name) <= 2) {
        $masked = substr($name, 0, 1) . '***';
    } else {
        $masked = substr($name, 0, 2) . '***';
    }

    return $masked . '@' . $domain;
}

/* ẨN SỐ ĐIỆN THOẠI */
function mask_phone($phone) {
    if (!$phone) {
        return 'Chưa cập nhật';
    }

    $phone = (string)$phone;

    if (strlen($phone) < 7) {
        return '***';
    }

    return substr($phone, 0, 3)
        . '****'
        . substr($phone, -3);
}

/* ĐẾM SẢN PHẨM GIỎ HÀNG */
function cart_count($pdo) {
    if (!logged()) {
        return array_sum($_SESSION['giohang'] ?? []);
    }

    $user = current_user();

    $stmt = $pdo->prepare("
        SELECT SUM(ct.SoLuong)
        FROM GioHang gh
        JOIN ChiTietGioHang ct
            ON gh.MaGioHang = ct.MaGioHang
        JOIN KhachHang kh
            ON gh.MaKhachHang = kh.MaKhachHang
        WHERE kh.MaTaiKhoan = ?
    ");

    $stmt->execute([$user['MaTaiKhoan']]);

    return (int)$stmt->fetchColumn();
}

/* LẤY DANH MỤC HIỆN */
function get_categories($pdo) {
    $stmt = $pdo->query("
        SELECT *
        FROM DanhMuc
        WHERE TrangThai = 'HIEN'
        ORDER BY MaDanhMuc DESC
    ");

    return $stmt->fetchAll();
}

/* LẤY SẢN PHẨM HIỆN */
function get_products($pdo, $limit = null) {
    $sql = "
        SELECT sp.*, dm.TenDanhMuc
        FROM SanPham sp
        JOIN DanhMuc dm
            ON sp.MaDanhMuc = dm.MaDanhMuc
        WHERE sp.TrangThai = 'HIEN'
          AND dm.TrangThai = 'HIEN'
        ORDER BY sp.MaSanPham DESC
    ";

    if ($limit !== null) {
        $limit = max(1, (int)$limit);
        $sql .= " LIMIT $limit";
    }

    return $pdo->query($sql)->fetchAll();
}

/* LẤY CHI TIẾT SẢN PHẨM */
function get_product($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT sp.*, dm.TenDanhMuc
        FROM SanPham sp
        JOIN DanhMuc dm
            ON sp.MaDanhMuc = dm.MaDanhMuc
        WHERE sp.MaSanPham = ?
          AND sp.TrangThai = 'HIEN'
          AND dm.TrangThai = 'HIEN'
        LIMIT 1
    ");

    $stmt->execute([$id]);

    return $stmt->fetch();
}

/* LẤY TÊN AVATAR */
function avatar_letter() {
    $user = current_user();

    if (!$user) {
        return 'U';
    }

    $name = $user['TenDangNhap'] ?? 'U';

    return mb_strtoupper(
        mb_substr($name, 0, 1, 'UTF-8'),
        'UTF-8'
    );
}