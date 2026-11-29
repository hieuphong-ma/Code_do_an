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

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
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
