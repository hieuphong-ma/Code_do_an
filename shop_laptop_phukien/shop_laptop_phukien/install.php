<?php
/**
 * Cài đặt nhanh: tạo tài khoản mẫu + dữ liệu mẫu. Chạy 1 lần tại http://localhost/shop_laptop_phukien/install.php
 * SAU KHI CHẠY XONG HÃY XÓA FILE NÀY.
 */
require_once __DIR__ . '/config/app.php';
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) { http_response_code(403); die('Chỉ chạy được trên localhost.'); }
header('Content-Type: text/html; charset=utf-8');
$pdo = db(); $log = [];

try {
    // 1. Tài khoản mẫu
    $accounts = [
        ['admin',      'admin@techzone.vn',  'Admin@123', '0900000001', 'QUAN_TRI',   'Quản Trị Viên', 'Quản trị hệ thống'],
        
    ];
    foreach ($accounts as [$u, $e, $p, $s, $role, $name, $pos]) {
        if (TaiKhoan::exists('TenDangNhap', $u)) { $log[] = "Bỏ qua: tài khoản $u đã tồn tại."; continue; }
        $id = TaiKhoan::create($u, $e, $p, $s, $role);
        if ($role === 'KHACH_HANG') KhachHang::createFor($id, $name, '12 Ngõ 34 Cầu Giấy, Hà Nội');
        else NhanVien::createFor($id, $name, $pos);
        $log[] = "Đã tạo tài khoản $u ($role) — mật khẩu: $p";
    }

    // 2. Danh mục + sản phẩm mẫu
    if ((int)$pdo->query('SELECT COUNT(*) FROM DanhMuc')->fetchColumn() === 0) {
        $cats = ['Laptop Gaming' => 'Laptop hiệu năng cao cho game và đồ họa.', 'Laptop Văn phòng' => 'Mỏng nhẹ, pin trâu, phù hợp học tập và làm việc.',
                 'Chuột' => 'Chuột có dây, không dây, gaming.', 'Bàn phím' => 'Bàn phím cơ và bàn phím văn phòng.',
                 'Tai nghe' => 'Tai nghe chụp tai, in-ear, gaming.', 'Ổ cứng & Lưu trữ' => 'SSD, HDD, thẻ nhớ, USB.', 'Balo & Túi' => 'Balo, túi chống sốc cho laptop.'];
        $ids = [];
        foreach ($cats as $n => $m) { DanhMuc::save(['TenDanhMuc' => $n, 'MoTa' => $m, 'TrangThai' => 'HIEN']); $ids[$n] = (int)$pdo->lastInsertId(); }
        $products = [
            
        ];
        foreach ($products as [$c, $n, $sku, $gb, $gn, $sl, $mt]) {
            SanPham::save(['MaDanhMuc' => $ids[$c], 'TenSanPham' => $n, 'MaSKU' => $sku, 'MoTa' => $mt, 'GiaNhap' => $gn, 'GiaBan' => $gb, 'HinhAnh' => null, 'TrangThai' => 'HIEN', 'SoLuongTon' => $sl]);
        }
        $pdo->exec("INSERT INTO NhaCungCap (TenNhaCungCap, NguoiLienHe, SoDienThoai, Email, DiaChi) VALUES ('Công ty Phân phối Digiworld', 'Phạm Minh', '0281234567', 'sales@digiworld.vn', 'TP. Hồ Chí Minh')");
        $log[] = 'Đã nạp ' . count($cats) . ' danh mục, ' . count($products) . ' sản phẩm mẫu và 1 nhà cung cấp.';
    } else {
        $log[] = 'Bỏ qua dữ liệu mẫu: đã có danh mục.';
    }
} catch (Throwable $ex) {
    $log[] = 'LỖI: ' . $ex->getMessage() . ' — hãy chắc chắn đã import database/schema.sql vào MySQL.';
}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><title>Cài đặt</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5" style="max-width:720px"><div class="card shadow-sm"><div class="card-body">
<h1 class="h4">Cài đặt TechZone</h1><ul><?php foreach ($log as $l): ?><li><?= e($l) ?></li><?php endforeach; ?></ul>
<div class="alert alert-warning mb-3"><b>Quan trọng:</b> xóa file <code>install.php</code> sau khi cài đặt xong.</div>
<a class="btn btn-primary" href="<?= url() ?>">Xem website</a> <a class="btn btn-outline-primary" href="<?= url('auth/login.php') ?>">Đăng nhập</a>
</div></div></div></body></html>
