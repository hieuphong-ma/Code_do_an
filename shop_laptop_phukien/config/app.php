<?php
/** Cấu hình chung + khởi động ứng dụng. Mọi trang chỉ cần require file này. */
date_default_timezone_set('Asia/Ho_Chi_Minh');
mb_internal_encoding('UTF-8');

define('APP_NAME', 'TechZone');
define('BASE_URL', '/shop_laptop_phukien');      // đổi nếu bạn đặt tên thư mục khác trong htdocs
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/assets/uploads/');
define('FREE_SHIP_FROM', 5000000);                // miễn phí vận chuyển từ mức này
define('SHIP_FEE', 30000);
define('PER_PAGE', 12);
define('BANK_INFO', 'Vietcombank • STK 0123456789 • CTY TNHH TECHZONE');
define('SHOP_PHONE', '1900 6868');
define('SHOP_EMAIL', 'cskh@techzone.vn');
define('SHOP_ADDRESS', '144 Xuân Thủy, Cầu Giấy, Hà Nội');

// ===== Bộ lọc laptop mới (hãng laptop, hãng/dòng CPU, hãng GPU) =====
define('LAPTOP_HANG', ['ASUS', 'Acer', 'Dell', 'HP', 'Lenovo', 'MSI', 'Apple', 'Gigabyte']);
define('LAPTOP_CPU_HANG', ['Intel', 'AMD']);
// Dòng CPU: 'Hãng' => ['Tên hiển thị' => 'từ khóa tìm trong cột CPU']
define('LAPTOP_CPU_DONG', [
    'Intel' => [
        'Celeron'      => 'Celeron',
        'Pentium'      => 'Pentium',
        'Core i3'      => 'i3',
        'Core i5'      => 'i5',
        'Core i7'      => 'i7',
        'Core i9'      => 'i9',
        'Core Ultra 5' => 'Ultra 5',
        'Core Ultra 7' => 'Ultra 7',
        'Core Ultra 9' => 'Ultra 9',
    ],
    'AMD' => [
        'Athlon'      => 'Athlon',
        'Ryzen 3'     => 'Ryzen 3',
        'Ryzen 5'     => 'Ryzen 5',
        'Ryzen 7'     => 'Ryzen 7',
        'Ryzen 9'     => 'Ryzen 9',
        'Ryzen AI 5'  => 'Ryzen AI 5',
        'Ryzen AI 7'  => 'Ryzen AI 7',
        'Ryzen AI 9'  => 'Ryzen AI 9',
    ],
]);

define('LAPTOP_VGA_HANG', ['NVIDIA', 'AMD', 'Intel']);
// Dòng GPU: 'Hãng' => ['Tên hiển thị' => 'từ khóa tìm trong cột VGA']
define('LAPTOP_VGA_DONG', [
    'NVIDIA' => [
        'GeForce MX'        => 'GeForce MX',
        'GeForce GTX 10'    => 'GTX 10',
        'GeForce GTX 16'    => 'GTX 16',
        'GeForce RTX 20'    => 'RTX 20',
        'GeForce RTX 30'    => 'RTX 30',
        'GeForce RTX 40'    => 'RTX 40',
        'GeForce RTX 50'    => 'RTX 50',
        'RTX A (workstation)' => 'RTX A',
        'Quadro'            => 'Quadro',
    ],
    'AMD' => [
        'Radeon Graphics (onboard)' => 'Radeon Graphics',
        'Radeon Vega (onboard)'     => 'Vega',
        'Radeon RX 5000'            => 'RX 5',
        'Radeon RX 6000'            => 'RX 6',
        'Radeon RX 7000'            => 'RX 7',
        'Radeon RX 9000'            => 'RX 9',
        'Radeon Pro'                => 'Radeon Pro',
    ],
    'Intel' => [
        'Intel HD Graphics' => 'HD Graphics',
        'Intel UHD Graphics' => 'UHD',
        'Intel Iris Xe'     => 'Iris Xe',
        'Intel Arc'         => 'Intel Arc',
    ],
]);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') === '443';
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $isHttps]);
    session_start();
}

require_once __DIR__ . '/database.php';
require_once ROOT_PATH . '/includes/functions.php';
require_once ROOT_PATH . '/includes/auth.php';

spl_autoload_register(function ($class) {
    foreach (['models', 'controllers'] as $dir) {
        $file = ROOT_PATH . "/$dir/$class.php";
        if (is_file($file)) { require_once $file; return; }
    }
});

// Đồng bộ quyền / trạng thái tài khoản từ DB (nhân viên bị khóa hay hạ quyền sẽ có hiệu lực ngay)
auth_revalidate();
