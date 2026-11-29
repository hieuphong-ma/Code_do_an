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
            ['Laptop Gaming', 'ASUS TUF Gaming F15 FX507ZC4 i5-12500H/16GB/512GB/RTX 3050', 'LT-ASUS-F15', 22990000, 19500000, 8, "CPU: Intel Core i5-12500H\nRAM: 16GB DDR4\nỔ cứng: 512GB NVMe SSD\nVGA: RTX 3050 4GB\nMàn hình: 15.6\" FHD 144Hz\nBảo hành: 24 tháng"],
            ['Laptop Gaming', 'Lenovo LOQ 15IAX9 i5-12450HX/16GB/512GB/RTX 4050', 'LT-LEN-LOQ15', 25490000, 22000000, 5, "CPU: Intel Core i5-12450HX\nRAM: 16GB DDR5\nỔ cứng: 512GB SSD\nVGA: RTX 4050 6GB\nMàn hình: 15.6\" FHD 144Hz\nBảo hành: 24 tháng"],
            ['Laptop Gaming', 'MSI Katana 15 B13VEK i7-13620H/16GB/1TB/RTX 4050', 'LT-MSI-KAT15', 32990000, 29000000, 3, "CPU: Intel Core i7-13620H\nRAM: 16GB\nỔ cứng: 1TB SSD\nVGA: RTX 4050 6GB\nMàn hình: 15.6\" FHD 144Hz\nBảo hành: 24 tháng"],
            ['Laptop Văn phòng', 'Dell Inspiron 15 3520 i5-1235U/8GB/512GB', 'LT-DELL-I3520', 15490000, 13200000, 12, "CPU: Intel Core i5-1235U\nRAM: 8GB\nỔ cứng: 512GB SSD\nMàn hình: 15.6\" FHD 120Hz\nTrọng lượng: 1.9kg\nBảo hành: 12 tháng"],
            ['Laptop Văn phòng', 'HP 15s-fq5229TU i3-1215U/8GB/256GB', 'LT-HP-15S', 10990000, 9200000, 15, "CPU: Intel Core i3-1215U\nRAM: 8GB\nỔ cứng: 256GB SSD\nMàn hình: 15.6\" FHD\nBảo hành: 12 tháng"],
            ['Laptop Văn phòng', 'Acer Aspire 5 A515-58P i5-1335U/16GB/512GB', 'LT-ACER-A515', 16990000, 14500000, 7, "CPU: Intel Core i5-1335U\nRAM: 16GB\nỔ cứng: 512GB SSD\nMàn hình: 15.6\" FHD IPS\nBảo hành: 12 tháng"],
            ['Chuột', 'Logitech G102 Lightsync RGB', 'CH-LOGI-G102', 390000, 270000, 40, "Cảm biến 8.000 DPI, LED RGB 16,8 triệu màu, 6 nút lập trình.\nBảo hành 24 tháng."],
            ['Chuột', 'Logitech MX Master 3S không dây', 'CH-LOGI-MX3S', 2290000, 1800000, 10, "Cảm biến 8.000 DPI, cuộn siêu nhanh MagSpeed, kết nối Bluetooth/Bolt.\nBảo hành 12 tháng."],
            ['Bàn phím', 'Keychron K2 V2 Bluetooth switch Gateron', 'BP-KEY-K2V2', 1890000, 1450000, 14, "Layout 75%, kết nối Bluetooth 5.1 + USB-C, hot-swap, pin 4000mAh.\nBảo hành 12 tháng."],
            ['Tai nghe', 'Sony WH-CH520 Bluetooth', 'TN-SONY-CH520', 1290000, 950000, 20, "Pin 50 giờ, kết nối đa điểm, micro đàm thoại.\nBảo hành 12 tháng."],
            ['Ổ cứng & Lưu trữ', 'SSD Samsung 980 NVMe 500GB', 'SSD-SAM-980-500', 1190000, 880000, 25, "Chuẩn M.2 NVMe PCIe 3.0, đọc 3.100MB/s, ghi 2.600MB/s.\nBảo hành 36 tháng."],
            ['Balo & Túi', 'Balo laptop chống sốc 15.6 inch', 'BL-CHONGSOC-156', 450000, 260000, 3, "Ngăn chống sốc, chất liệu chống nước, nhiều ngăn phụ.\nPhù hợp laptop đến 15.6 inch."],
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
