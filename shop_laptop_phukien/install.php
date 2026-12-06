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
    if ((int)$pdo->query('SELECT COUNT(*) FROM SanPham')->fetchColumn() === 0) {
        $cats = ['Laptop Gaming' => 'Laptop hiệu năng cao cho game và đồ họa.', 'Laptop Văn phòng' => 'Mỏng nhẹ, pin trâu, phù hợp học tập và làm việc.',
                 'Chuột' => 'Chuột có dây, không dây, gaming.', 'Bàn phím' => 'Bàn phím cơ và bàn phím văn phòng.',
                 'Tai nghe' => 'Tai nghe chụp tai, in-ear, gaming.', 'Ổ cứng & Lưu trữ' => 'SSD, HDD, thẻ nhớ, USB.', 'Balo & Túi' => 'Balo, túi chống sốc cho laptop.'];
        $ids = [];
        $find = $pdo->prepare('SELECT MaDanhMuc FROM DanhMuc WHERE TenDanhMuc = ? LIMIT 1');
        foreach ($cats as $n => $m) {
            $find->execute([$n]);
            $cid = $find->fetchColumn();
            if ($cid === false) { // chưa có thì tạo, có rồi thì dùng lại
                DanhMuc::save(['TenDanhMuc' => $n, 'MoTa' => $m, 'TrangThai' => 'HIEN']);
                $cid = $pdo->lastInsertId();
            }
            $ids[$n] = (int)$cid;
        }

        // Ghép các dòng mô tả thành 1 chuỗi, mỗi dòng cách nhau bằng xuống dòng.
        $d = fn(string ...$lines) => implode("\n", $lines);
        // Khối chính sách bán hàng dùng chung cho mọi sản phẩm.
        $policy = fn(int $months) => $d(
            'CHÍNH SÁCH BÁN HÀNG TẠI ' . mb_strtoupper(APP_NAME),
            '• Bảo hành chính hãng ' . $months . ' tháng.',
            '• Đổi mới trong 7 ngày nếu lỗi do nhà sản xuất.',
            '• Miễn phí vận chuyển cho đơn từ ' . number_format(FREE_SHIP_FROM, 0, ',', '.') . '₫.',
            '• Hỗ trợ kỹ thuật: ' . SHOP_PHONE . ' - ' . SHOP_EMAIL . '.'
        );

        // [danh mục, tên, SKU, mô tả]  (giá nhập, giá bán, tồn kho sẽ nhập qua phiếu nhập kho)
        $products = [

            // ================= LAPTOP GAMING =================
            ['Laptop Gaming', 'Laptop Gaming ASUS ROG Strix G16 G614JV (Core i7-13650HX, RAM 16GB, SSD 512GB, RTX 4060 8GB)', 'LTG-ASUS-G614JV',
                $d(
                    'ASUS ROG Strix G16 là chiếc laptop gaming dành cho game thủ muốn hiệu năng đỉnh cao trong thân hình 16 inch gọn gàng. Bộ đôi chip Intel Core i7 thế hệ 13 dòng HX và card đồ họa GeForce RTX 4060 cho phép chiến mượt các tựa game AAA ở thiết lập cao, đồng thời đủ sức xử lý dựng video, đồ họa 3D và livestream.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Hiệu năng mạnh mẽ: Core i7-13650HX 14 nhân 20 luồng, xung nhịp tối đa 4.9GHz, xử lý đa nhiệm nặng không hề chậm trễ.',
                    '• Card đồ họa NVIDIA GeForce RTX 4060 8GB GDDR6, hỗ trợ Ray Tracing và DLSS 3 giúp tăng mạnh số khung hình.',
                    '• Màn hình 16 inch tỷ lệ 16:10, tần số quét 165Hz, hình ảnh sắc nét và chuyển động mượt trong game bắn súng, đua xe.',
                    '• Hệ thống tản nhiệt nhiều ống đồng cùng quạt kép giữ máy mát khi chơi game liên tục nhiều giờ.',
                    '• Bàn phím có đèn nền RGB, hành trình phím rõ ràng, gõ và chơi đều thoải mái.',
                    '• Pin 90Wh dung lượng lớn, sạc nhanh qua adapter công suất cao.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: Intel Core i7-13650HX (14 nhân, 20 luồng, tối đa 4.9GHz)',
                    '• RAM: 16GB DDR5, có thể nâng cấp',
                    '• Ổ cứng: SSD 512GB NVMe PCIe 4.0',
                    '• Card đồ họa (VGA): NVIDIA GeForce RTX 4060 8GB GDDR6',
                    '• Màn hình: 16 inch, độ phân giải 1920 x 1200, 165Hz',
                    '• Kết nối: Wi-Fi 6E, Bluetooth 5.2, LAN 2.5G',
                    '• Cổng giao tiếp: Thunderbolt 4, USB 3.2, HDMI 2.1, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 2.5kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(24)
                )],

            ['Laptop Gaming', 'Laptop Gaming Acer Nitro 5 Tiger AN515-58 (Core i5-12500H, RAM 16GB, SSD 512GB, RTX 3050 Ti 4GB)', 'LTG-ACER-AN51558',
                $d(
                    'Acer Nitro 5 Tiger là lựa chọn gaming quốc dân nhờ mức giá dễ tiếp cận nhưng vẫn đủ mạnh để chơi hầu hết game online phổ biến ở mức đồ họa cao. Máy có thiết kế cứng cáp, bàn phím RGB bắt mắt và hệ tản nhiệt hiệu quả, phù hợp cho sinh viên vừa học vừa chơi.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Chip Intel Core i5-12500H 12 nhân 16 luồng, đa nhiệm tốt cho cả học tập, lập trình và giải trí.',
                    '• Card đồ họa NVIDIA GeForce RTX 3050 Ti 4GB, chơi mượt Valorant, LMHT, CS2, GTA V ở độ phân giải Full HD.',
                    '• Màn hình 15.6 inch Full HD IPS tần số quét 144Hz, màu sắc rõ nét, góc nhìn rộng.',
                    '• Công nghệ tản nhiệt CoolBoost cùng 2 quạt giúp hạ nhiệt nhanh khi chơi game nặng.',
                    '• Bàn phím RGB 4 vùng màu, phím số riêng tiện cho công việc.',
                    '• Có 2 khe RAM và 2 khe SSD, dễ nâng cấp về sau.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: Intel Core i5-12500H (12 nhân, 16 luồng, tối đa 4.5GHz)',
                    '• RAM: 16GB DDR4 3200MHz (nâng cấp tối đa 32GB)',
                    '• Ổ cứng: SSD 512GB NVMe PCIe',
                    '• Card đồ họa (VGA): NVIDIA GeForce RTX 3050 Ti 4GB GDDR6',
                    '• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS, 144Hz',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.2, LAN Gigabit',
                    '• Cổng giao tiếp: Thunderbolt 4, USB 3.2, HDMI 2.1, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 2.5kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(12)
                )],

            ['Laptop Gaming', 'Laptop Gaming MSI Katana 15 B13VFK (Core i7-13620H, RAM 16GB, SSD 512GB, RTX 4060 8GB)', 'LTG-MSI-KATANA15',
                $d(
                    'MSI Katana 15 mang phong cách chiến binh với thiết kế góc cạnh, kết hợp sức mạnh của chip Intel Core i7 thế hệ 13 và card đồ họa RTX 4060. Đây là mẫu laptop gaming có hiệu năng trên giá thành rất tốt, đáp ứng cả nhu cầu chơi game lẫn sáng tạo nội dung.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Chip Intel Core i7-13620H 10 nhân 16 luồng, hiệu năng đơn nhân và đa nhân đều ấn tượng.',
                    '• GeForce RTX 4060 8GB hỗ trợ DLSS 3, Ray Tracing, chiến tốt các game AAA mới ở Full HD.',
                    '• Màn hình 15.6 inch Full HD 144Hz, hình ảnh mượt và ít bị xé hình.',
                    '• Công nghệ tản nhiệt Cooler Boost 5 với nhiều ống đồng và quạt kép giúp máy hoạt động ổn định.',
                    '• Bàn phím RGB 4 vùng, hành trình phím tốt cho game thủ.',
                    '• Hỗ trợ nâng cấp RAM và SSD dễ dàng.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: Intel Core i7-13620H (10 nhân, 16 luồng, tối đa 4.9GHz)',
                    '• RAM: 16GB DDR5 (2 khe, nâng cấp được)',
                    '• Ổ cứng: SSD 512GB NVMe PCIe Gen4',
                    '• Card đồ họa (VGA): NVIDIA GeForce RTX 4060 8GB GDDR6',
                    '• Màn hình: 15.6 inch Full HD (1920 x 1080), 144Hz',
                    '• Kết nối: Wi-Fi 6E, Bluetooth 5.3, LAN Gigabit',
                    '• Cổng giao tiếp: USB-C, USB 3.2, HDMI 2.1, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 2.25kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(24)
                )],

            ['Laptop Gaming', 'Laptop Gaming Lenovo LOQ 15APH8 (Ryzen 7 7840HS, RAM 16GB, SSD 512GB, RTX 4050 6GB)', 'LTG-LENOVO-LOQ15',
                $d(
                    'Lenovo LOQ 15APH8 là laptop gaming dùng chip AMD Ryzen 7 7840HS mạnh mẽ kết hợp card đồ họa RTX 4050. Máy có thiết kế tối giản, bàn phím rộng rãi và pin tốt hơn mặt bằng chung, phù hợp cả game thủ lẫn người làm đồ họa cần một chiếc máy cân bằng giữa hiệu năng và tính di động.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• AMD Ryzen 7 7840HS 8 nhân 16 luồng, xung nhịp tối đa 5.1GHz, hiệu năng cao nhưng vẫn tiết kiệm điện.',
                    '• GeForce RTX 4050 6GB GDDR6 hỗ trợ DLSS 3, đáp ứng tốt game Full HD và các tác vụ dựng phim cơ bản.',
                    '• Màn hình 15.6 inch Full HD IPS 144Hz, phủ màu rộng cho hình ảnh sống động.',
                    '• Hệ thống tản nhiệt LOQ giúp máy mát và êm khi chạy tác vụ nặng.',
                    '• Bàn phím có đèn nền, bố cục đầy đủ phím số.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: AMD Ryzen 7 7840HS (8 nhân, 16 luồng, tối đa 5.1GHz)',
                    '• RAM: 16GB DDR5',
                    '• Ổ cứng: SSD 512GB NVMe PCIe',
                    '• Card đồ họa (VGA): NVIDIA GeForce RTX 4050 6GB GDDR6',
                    '• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS, 144Hz',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.1, LAN Gigabit',
                    '• Cổng giao tiếp: USB-C, USB 3.2, HDMI 2.1, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 2.4kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(24)
                )],

            // ================= LAPTOP VĂN PHÒNG =================
            ['Laptop Văn phòng', 'Laptop Dell Inspiron 15 3530 (Core i5-1335U, RAM 16GB, SSD 512GB, Intel Iris Xe)', 'LTV-DELL-INS3530',
                $d(
                    'Dell Inspiron 15 3530 là chiếc laptop văn phòng bền bỉ, đáp ứng trọn vẹn nhu cầu học tập, làm việc và giải trí hằng ngày. Chip Intel Core i5 thế hệ 13 tiết kiệm điện, RAM 16GB cho phép mở nhiều tab và ứng dụng cùng lúc mà không giật lag.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Intel Core i5-1335U 10 nhân 12 luồng, xử lý nhanh Word, Excel, PowerPoint và trình duyệt nhiều tab.',
                    '• Màn hình 15.6 inch Full HD tần số quét 120Hz, hiển thị mượt khi cuộn trang và xem video.',
                    '• RAM 16GB, SSD 512GB khởi động máy và mở ứng dụng chỉ trong vài giây.',
                    '• Bàn phím đầy đủ phím số, hành trình êm, phù hợp nhập liệu nhiều.',
                    '• Thiết kế chắc chắn, thương hiệu Dell được tin dùng trong môi trường doanh nghiệp.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: Intel Core i5-1335U (10 nhân, 12 luồng, tối đa 4.6GHz)',
                    '• RAM: 16GB',
                    '• Ổ cứng: SSD 512GB NVMe',
                    '• Card đồ họa (VGA): Intel Iris Xe Graphics (tích hợp)',
                    '• Màn hình: 15.6 inch Full HD (1920 x 1080), 120Hz, chống chói',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.3',
                    '• Cổng giao tiếp: USB-C, USB 3.2, HDMI, đầu đọc thẻ SD, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 1.65kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(12)
                )],

            ['Laptop Văn phòng', 'Laptop HP Pavilion 15-eg3 (Core i5-1335U, RAM 16GB, SSD 512GB, Intel Iris Xe)', 'LTV-HP-PAV15EG3',
                $d(
                    'HP Pavilion 15 là dòng laptop dành cho người dùng yêu thích sự tinh tế: vỏ máy thanh lịch, viền màn hình mỏng, âm thanh được tinh chỉnh bởi Bang & Olufsen. Cấu hình Core i5 thế hệ 13 cùng RAM 16GB đáp ứng mượt mọi tác vụ văn phòng, học online và giải trí.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Intel Core i5-1335U hiệu năng cao, tiết kiệm điện, phù hợp làm việc cả ngày.',
                    '• Màn hình 15.6 inch Full HD IPS viền mỏng, màu sắc trung thực, góc nhìn rộng.',
                    '• Âm thanh Bang & Olufsen với 2 loa cho trải nghiệm xem phim và họp online rõ ràng.',
                    '• Webcam HP True Vision cùng micro kép, hỗ trợ học và họp trực tuyến.',
                    '• Thiết kế mỏng gọn, dễ bỏ vào balo mang đi học, đi làm.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: Intel Core i5-1335U (10 nhân, 12 luồng, tối đa 4.6GHz)',
                    '• RAM: 16GB DDR4',
                    '• Ổ cứng: SSD 512GB NVMe PCIe',
                    '• Card đồ họa (VGA): Intel Iris Xe Graphics (tích hợp)',
                    '• Màn hình: 15.6 inch Full HD (1920 x 1080) IPS',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.3',
                    '• Cổng giao tiếp: USB-C, USB-A, HDMI, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 1.75kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(12)
                )],

            ['Laptop Văn phòng', 'Laptop Lenovo IdeaPad Slim 5 14ABR8 (Ryzen 5 7530U, RAM 16GB, SSD 512GB, AMD Radeon Graphics)', 'LTV-LENOVO-SLIM5',
                $d(
                    'Lenovo IdeaPad Slim 5 14 inch là chiếc ultrabook mỏng nhẹ dành cho sinh viên và dân văn phòng thường xuyên di chuyển. Chip AMD Ryzen 5 thế hệ 7000 mang lại hiệu năng tốt trên mỗi watt điện, giúp máy chạy mát và dùng được lâu hơn với một lần sạc.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• AMD Ryzen 5 7530U 6 nhân 12 luồng, đa nhiệm mượt và tiết kiệm pin.',
                    '• Thân máy nhẹ chỉ khoảng 1.46kg, thoải mái mang theo mỗi ngày.',
                    '• Màn hình 14 inch tỷ lệ 16:10, độ phân giải WUXGA hiển thị nhiều nội dung hơn khi làm việc.',
                    '• Bàn phím gõ êm, có đèn nền, bản lề mở rộng tiện sử dụng.',
                    '• Pin dung lượng lớn, đáp ứng một ngày học tập và làm việc.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• CPU: AMD Ryzen 5 7530U (6 nhân, 12 luồng, tối đa 4.5GHz)',
                    '• RAM: 16GB',
                    '• Ổ cứng: SSD 512GB NVMe PCIe',
                    '• Card đồ họa (VGA): AMD Radeon Graphics (tích hợp)',
                    '• Màn hình: 14 inch WUXGA (1920 x 1200) IPS, 300 nits',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.1',
                    '• Cổng giao tiếp: USB-C, USB 3.2, HDMI, jack 3.5mm',
                    '• Hệ điều hành: Windows 11 Home bản quyền',
                    '• Trọng lượng: khoảng 1.46kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc, sách hướng dẫn, phiếu bảo hành.',
                    '',
                    $policy(24)
                )],

            ['Laptop Văn phòng', 'Laptop Apple MacBook Air 13 inch M2 2022 (RAM 8GB, SSD 256GB)', 'LTV-APPLE-MBA-M2',
                $d(
                    'MacBook Air M2 là chiếc laptop mỏng nhẹ cao cấp với thiết kế hoàn toàn mới, chip Apple M2 mạnh mẽ và màn hình Liquid Retina tuyệt đẹp. Máy không dùng quạt nên hoàn toàn yên tĩnh, pin dùng cả ngày dài, rất phù hợp cho học tập, làm việc sáng tạo và di chuyển thường xuyên.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Chip Apple M2 với CPU 8 nhân và GPU 8 nhân, xử lý mượt mà từ văn phòng tới chỉnh sửa ảnh, dựng video cơ bản.',
                    '• Màn hình Liquid Retina 13.6 inch độ sáng 500 nits, dải màu P3, hiển thị sống động.',
                    '• Thiết kế vỏ nhôm nguyên khối mỏng nhẹ, trọng lượng khoảng 1.24kg.',
                    '• Pin cho thời gian xem video lên đến 18 giờ, sạc qua cổng MagSafe tiện lợi.',
                    '• Webcam FaceTime HD 1080p, bốn loa với âm thanh không gian, bàn phím Magic Keyboard có đèn nền và Touch ID.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Chip: Apple M2 (CPU 8 nhân, GPU 8 nhân)',
                    '• RAM: 8GB bộ nhớ thống nhất',
                    '• Ổ cứng: SSD 256GB',
                    '• Màn hình: 13.6 inch Liquid Retina (2560 x 1664), 500 nits',
                    '• Kết nối: Wi-Fi 6, Bluetooth 5.0',
                    '• Cổng giao tiếp: 2 cổng Thunderbolt / USB 4, MagSafe 3, jack tai nghe 3.5mm',
                    '• Hệ điều hành: macOS',
                    '• Trọng lượng: khoảng 1.24kg',
                    '',
                    'TRONG HỘP GỒM: máy, adapter sạc USB-C, cáp sạc MagSafe, tài liệu hướng dẫn.',
                    '',
                    $policy(12)
                )],

            // ================= CHUỘT =================
            ['Chuột', 'Chuột có dây Logitech G102 Lightsync Gen 2 (8000 DPI, RGB, 6 nút)', 'CH-LOGI-G102',
                $d(
                    'Logitech G102 Lightsync là mẫu chuột gaming bán chạy bậc nhất nhờ mức giá hợp lý, cảm biến chính xác và thiết kế gọn nhẹ vừa tay. Hệ thống đèn RGB Lightsync cho phép tùy chỉnh hàng triệu màu theo phong cách riêng của bạn.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Cảm biến quang học 8.000 DPI cho độ chính xác cao khi di chuyển và ngắm bắn.',
                    '• 6 nút lập trình được bằng phần mềm Logitech G HUB.',
                    '• Đèn RGB Lightsync tùy chỉnh được 16.8 triệu màu, đồng bộ hiệu ứng.',
                    '• Cơ chế căng nút cơ học giúp nhấn nhanh, phản hồi rõ ràng.',
                    '• Trọng lượng chỉ khoảng 85g, cầm nhẹ, dễ thao tác kể cả khi chơi lâu.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kết nối: có dây USB, dài khoảng 2.1m',
                    '• Cảm biến: quang học, tối đa 8.000 DPI',
                    '• Tần số báo cáo: 1.000Hz',
                    '• Số nút: 6 nút',
                    '• Trọng lượng: khoảng 85g',
                    '• Tương thích: Windows, macOS, ChromeOS',
                    '',
                    $policy(24)
                )],

            ['Chuột', 'Chuột không dây Logitech MX Master 3S (8000 DPI, Bluetooth, Logi Bolt)', 'CH-LOGI-MXM3S',
                $d(
                    'Logitech MX Master 3S là chuột cao cấp dành cho người làm việc chuyên nghiệp, lập trình viên và designer. Thiết kế công thái học ôm tay, bánh xe cuộn điện từ MagSpeed siêu nhanh và nút bấm yên tĩnh giúp tăng năng suất cả ngày dài mà không mỏi tay.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Cảm biến Darkfield 8.000 DPI hoạt động chính xác trên mọi bề mặt, kể cả kính dày từ 4mm.',
                    '• Bánh xe cuộn MagSpeed điện từ: cuộn nhanh, êm và chính xác từng nấc.',
                    '• Nút bấm yên tĩnh giảm khoảng 90% tiếng click so với phiên bản trước.',
                    '• Kết nối Bluetooth hoặc Logi Bolt, ghép đôi tối đa 3 thiết bị và chuyển đổi bằng một nút bấm.',
                    '• Pin sạc qua USB-C, sạc đầy dùng đến khoảng 70 ngày; sạc nhanh 1 phút cho khoảng 3 giờ sử dụng.',
                    '• Tùy chỉnh nút và thao tác cho từng ứng dụng bằng phần mềm Logi Options+.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kết nối: Bluetooth Low Energy, Logi Bolt',
                    '• Cảm biến: Darkfield, 200 - 8.000 DPI',
                    '• Số nút: 7 nút',
                    '• Trọng lượng: khoảng 141g',
                    '• Tương thích: Windows, macOS, Linux, ChromeOS, iPadOS',
                    '',
                    'TRONG HỘP GỒM: chuột, bộ thu Logi Bolt, cáp sạc USB-C, tài liệu hướng dẫn.',
                    '',
                    $policy(12)
                )],

            ['Chuột', 'Chuột gaming có dây Razer DeathAdder V3 (30.000 DPI, 59g)', 'CH-RAZER-DAV3',
                $d(
                    'Razer DeathAdder V3 kế thừa form dáng công thái học huyền thoại của dòng DeathAdder nhưng nhẹ hơn rất nhiều, chỉ khoảng 59g. Đây là lựa chọn lý tưởng cho game thủ eSports cần tốc độ, độ chính xác và cảm giác cầm thoải mái.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Cảm biến quang học Focus Pro 30K, độ phân giải tối đa 30.000 DPI.',
                    '• Switch quang học Razer Gen-3 cho tốc độ phản hồi tức thì, độ bền cao.',
                    '• Trọng lượng siêu nhẹ khoảng 59g, thao tác nhanh và ít mỏi tay.',
                    '• Thiết kế công thái học dành cho tay phải, phù hợp kiểu cầm palm và claw.',
                    '• Cáp Razer Speedflex mềm, ít vướng, giảm lực cản khi di chuột.',
                    '• 5 nút lập trình được qua phần mềm Razer Synapse.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kết nối: có dây USB',
                    '• Cảm biến: quang học Focus Pro 30K, tối đa 30.000 DPI',
                    '• Tần số báo cáo: 1.000Hz',
                    '• Số nút: 5 nút',
                    '• Trọng lượng: khoảng 59g (không tính dây)',
                    '• Tương thích: Windows, macOS',
                    '',
                    $policy(24)
                )],

            // ================= BÀN PHÍM =================
            ['Bàn phím', 'Bàn phím cơ không dây Keychron K2 Pro (layout 75%, hot-swap, Bluetooth 5.1)', 'BP-KEYCHRON-K2PRO',
                $d(
                    'Keychron K2 Pro là bàn phím cơ không dây layout 75% nhỏ gọn, hỗ trợ cả Windows và macOS. Khả năng thay switch không cần hàn (hot-swap) cùng phần mềm tùy biến QMK/VIA giúp bạn cá nhân hóa trải nghiệm gõ theo ý muốn.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Layout 75% gọn gàng nhưng vẫn giữ đủ hàng phím chức năng và phím mũi tên.',
                    '• Hot-swap: thay switch 3 chân hoặc 5 chân dễ dàng, không cần dụng cụ hàn.',
                    '• Hỗ trợ QMK/VIA để gán lại phím và tạo macro.',
                    '• Kết nối Bluetooth 5.1 ghép đôi tối đa 3 thiết bị hoặc dùng cáp USB-C.',
                    '• Pin dung lượng lớn, đèn nền có thể tắt để dùng được lâu hơn.',
                    '• Tương thích cả Windows và macOS, kèm sẵn bộ keycap cho hai hệ điều hành.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Layout: 75% (khoảng 84 phím)',
                    '• Switch: Gateron G Pro (nhiều lựa chọn Red, Blue, Brown)',
                    '• Kết nối: Bluetooth 5.1 / USB-C có dây',
                    '• Đèn nền: LED RGB hoặc trắng tùy phiên bản',
                    '• Khung máy: nhựa hoặc nhôm tùy phiên bản',
                    '• Tương thích: Windows, macOS, Linux, Android, iOS',
                    '',
                    'TRONG HỘP GỒM: bàn phím, cáp USB-C, dụng cụ nhổ keycap và switch, keycap thay thế.',
                    '',
                    $policy(12)
                )],

            ['Bàn phím', 'Bàn phím cơ không dây Akko 3068B Plus (65%, 3 chế độ kết nối, hot-swap)', 'BP-AKKO-3068BP',
                $d(
                    'Akko 3068B Plus là bàn phím cơ layout 65% với 3 chế độ kết nối: Bluetooth 5.0, không dây 2.4GHz và cáp USB-C. Máy có thiết kế đẹp, âm gõ dễ chịu, hot-swap tiện lợi, rất hợp cho cả làm việc lẫn chơi game.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Layout 65% gọn gàng, đủ phím mũi tên và cụm phím điều hướng.',
                    '• 3 chế độ kết nối: Bluetooth 5.0, USB 2.4GHz và có dây USB-C.',
                    '• Hot-swap 5 chân, dễ thay switch để thử cảm giác gõ khác nhau.',
                    '• Nhiều lựa chọn switch Akko cho cảm giác gõ êm, nhẹ hoặc rõ ràng tùy sở thích.',
                    '• Keycap PBT bền, không bóng dầu sau thời gian dài sử dụng.',
                    '• Pin dung lượng lớn dùng được nhiều ngày sau mỗi lần sạc.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Layout: 65% (68 phím)',
                    '• Kết nối: Bluetooth 5.0 / 2.4GHz / USB-C',
                    '• Hot-swap: có (5 chân)',
                    '• Keycap: PBT',
                    '• Đèn nền: LED',
                    '• Tương thích: Windows, macOS',
                    '',
                    $policy(12)
                )],

            ['Bàn phím', 'Bộ bàn phím và chuột không dây Logitech MK295 SilentTouch', 'BP-LOGI-MK295',
                $d(
                    'Logitech MK295 là bộ bàn phím và chuột không dây yên tĩnh, dành cho góc làm việc tại nhà hay văn phòng cần sự yên lặng. Công nghệ SilentTouch giảm khoảng 90% tiếng ồn khi gõ và click mà vẫn giữ cảm giác bấm tự nhiên.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Công nghệ SilentTouch giảm tiếng ồn đáng kể, không làm phiền người xung quanh.',
                    '• Kết nối không dây 2.4GHz ổn định qua một đầu thu USB duy nhất cho cả bàn phím và chuột.',
                    '• Bàn phím đầy đủ cụm phím số, có phím tắt đa phương tiện.',
                    '• Pin bền: bàn phím dùng được khoảng 36 tháng, chuột khoảng 18 tháng với một lần thay pin.',
                    '• Chuột cảm biến quang học 1.000 DPI, thiết kế đối xứng cho cả người thuận tay trái và phải.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kết nối: không dây 2.4GHz, phạm vi khoảng 10m',
                    '• Bàn phím: full-size, có phím số',
                    '• Chuột: 3 nút, 1.000 DPI',
                    '• Nguồn: pin AAA (đã kèm trong hộp)',
                    '• Tương thích: Windows, macOS, ChromeOS',
                    '',
                    'TRONG HỘP GỒM: bàn phím, chuột, đầu thu USB, pin, tài liệu hướng dẫn.',
                    '',
                    $policy(12)
                )],

            // ================= TAI NGHE =================
            ['Tai nghe', 'Tai nghe chống ồn không dây Sony WH-1000XM5', 'TN-SONY-XM5',
                $d(
                    'Sony WH-1000XM5 là tai nghe chụp tai chống ồn hàng đầu, kết hợp chất âm chi tiết, thời lượng pin dài và thiết kế nhẹ êm tai. Với 8 micro và hai bộ xử lý, tai nghe loại bỏ tiếng ồn xung quanh hiệu quả, phù hợp khi đi máy bay, làm việc ở nơi ồn hay học tập cần tập trung.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Chống ồn chủ động với 8 micro và 2 bộ xử lý, tự động tối ưu theo môi trường xung quanh.',
                    '• Chất âm cao cấp, hỗ trợ LDAC và chuẩn Hi-Res Audio cho âm thanh chi tiết, sâu và rõ.',
                    '• Thời lượng pin tới khoảng 30 giờ khi bật chống ồn; sạc nhanh 3 phút dùng thêm khoảng 3 giờ.',
                    '• 8 micro cùng công nghệ giảm ồn giọng nói cho cuộc gọi rõ ràng.',
                    '• Kết nối đa điểm: dùng đồng thời với điện thoại và laptop.',
                    '• Chức năng Speak-to-Chat tự tạm dừng nhạc khi bạn nói chuyện.',
                    '• Thiết kế nhẹ khoảng 250g, đệm tai mềm, đeo cả ngày không đau tai.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kiểu tai nghe: chụp tai, không dây',
                    '• Kết nối: Bluetooth 5.2, jack 3.5mm, USB-C để sạc',
                    '• Chống ồn: chủ động (ANC)',
                    '• Codec: SBC, AAC, LDAC',
                    '• Trọng lượng: khoảng 250g',
                    '',
                    'TRONG HỘP GỒM: tai nghe, cáp sạc USB-C, cáp 3.5mm, hộp đựng, tài liệu hướng dẫn.',
                    '',
                    $policy(12)
                )],

            ['Tai nghe', 'Tai nghe không dây Apple AirPods Pro 2 (USB-C)', 'TN-APPLE-APP2',
                $d(
                    'AirPods Pro 2 mang đến chất âm sống động, khả năng chống ồn chủ động mạnh gấp đôi thế hệ đầu và kết nối liền mạch với hệ sinh thái Apple. Hộp sạc hỗ trợ cổng USB-C tiện lợi, kèm loa phát âm thanh giúp tìm máy dễ dàng.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Chip Apple H2 cho âm thanh chi tiết và chống ồn chủ động mạnh mẽ.',
                    '• Chế độ Xuyên âm và Âm thanh thích ứng tự điều chỉnh theo môi trường.',
                    '• Âm thanh không gian được cá nhân hóa với theo dõi chuyển động đầu.',
                    '• Chống nước, bụi chuẩn IP54 cho cả tai nghe và hộp sạc.',
                    '• Thời lượng pin khoảng 6 giờ (bật chống ồn), tổng cộng khoảng 30 giờ cùng hộp sạc.',
                    '• Điều khiển cảm ứng trên thân tai nghe, vuốt để chỉnh âm lượng.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kiểu tai nghe: in-ear, không dây hoàn toàn',
                    '• Chip: Apple H2',
                    '• Kết nối: Bluetooth 5.3',
                    '• Cổng sạc hộp: USB-C, hỗ trợ sạc không dây MagSafe và Apple Watch',
                    '• Chống nước, bụi: IP54',
                    '• Tương thích: iPhone, iPad, Mac và các thiết bị Bluetooth khác',
                    '',
                    'TRONG HỘP GỒM: tai nghe, hộp sạc, 4 cỡ đầu tai silicone (XS, S, M, L), cáp sạc USB-C.',
                    '',
                    $policy(12)
                )],

            ['Tai nghe', 'Tai nghe gaming HyperX Cloud II (7.1 giả lập, mic rời chống ồn)', 'TN-HYPERX-CLOUD2',
                $d(
                    'HyperX Cloud II là tai nghe gaming có thể được xem như tiêu chuẩn của phân khúc tầm trung nhờ độ bền cao và âm thanh rõ ràng. Khung nhôm chắc chắn cùng đệm tai mút nhớ mang lại cảm giác thoải mái ngay cả khi chơi liên tục nhiều giờ.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Driver 53mm cho âm thanh sống động, bass dày và định vị tiếng bước chân tốt.',
                    '• Âm thanh vòm giả lập 7.1 qua card âm thanh USB đi kèm.',
                    '• Micro rời, tích hợp khử ồn, thu giọng rõ ràng khi chơi game nhóm.',
                    '• Khung nhôm bền chắc, đệm tai và headband bằng mút nhớ êm ái.',
                    '• Kết nối 3.5mm dùng được cho PC, PS5, Xbox, điện thoại và máy tính bảng.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kiểu tai nghe: chụp tai kín, có dây',
                    '• Driver: 53mm',
                    '• Dải tần: khoảng 15Hz - 25kHz',
                    '• Kết nối: jack 3.5mm / USB (kèm card âm thanh)',
                    '• Trọng lượng: khoảng 320g',
                    '',
                    $policy(24)
                )],

            // ================= Ổ CỨNG & LƯU TRỮ =================
            ['Ổ cứng & Lưu trữ', 'Ổ cứng SSD Samsung 980 1TB M.2 NVMe PCIe 3.0', 'OC-SAMSUNG-980-1TB',
                $d(
                    'Samsung 980 là ổ SSD NVMe giúp laptop và PC khởi động nhanh, mở ứng dụng và tải game chỉ trong vài giây. Đây là lựa chọn nâng cấp tiết kiệm và bền bỉ cho máy đang dùng ổ HDD hoặc SSD SATA cũ.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Tốc độ đọc tuần tự tối đa khoảng 3.500MB/s, ghi tối đa khoảng 3.000MB/s.',
                    '• Chuẩn M.2 2280, giao tiếp NVMe PCIe 3.0 x4, tương thích hầu hết laptop và PC đời mới.',
                    '• Công nghệ Intelligent TurboWrite duy trì tốc độ ghi ổn định khi sao chép dữ liệu lớn.',
                    '• Độ bền cao, tổng dung lượng ghi tối đa khoảng 600TBW.',
                    '• Tiết kiệm điện, chạy mát, phù hợp cho laptop.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung lượng: 1TB',
                    '• Chuẩn kết nối: M.2 2280, NVMe PCIe 3.0 x4',
                    '• Tốc độ đọc / ghi: tối đa 3.500 / 3.000 MB/s',
                    '• Độ bền: 600TBW',
                    '',
                    $policy(60)
                )],

            ['Ổ cứng & Lưu trữ', 'Ổ cứng SSD WD Black SN770 1TB M.2 NVMe PCIe 4.0', 'OC-WD-SN770-1TB',
                $d(
                    'WD_BLACK SN770 là SSD NVMe PCIe Gen4 hiệu năng cao dành cho game thủ và người dùng cần tốc độ. Ổ cho tốc độ đọc ghi rất nhanh trong khi vẫn giữ mức giá hợp lý, giúp rút ngắn thời gian tải game và mở ứng dụng nặng.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Tốc độ đọc tuần tự tối đa khoảng 5.150MB/s, ghi tối đa khoảng 4.900MB/s.',
                    '• Chuẩn PCIe Gen4 x4 NVMe, hiệu năng gấp gần 1.5 lần SSD PCIe Gen3.',
                    '• Công nghệ nCache 4.0 giữ tốc độ ghi ổn định khi làm việc với dữ liệu lớn.',
                    '• Kích thước M.2 2280 mỏng nhẹ, phù hợp cả PC lẫn laptop gaming.',
                    '• Độ bền khoảng 600TBW.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung lượng: 1TB',
                    '• Chuẩn kết nối: M.2 2280, NVMe PCIe Gen4 x4',
                    '• Tốc độ đọc / ghi: tối đa 5.150 / 4.900 MB/s',
                    '• Độ bền: 600TBW',
                    '',
                    $policy(60)
                )],

            ['Ổ cứng & Lưu trữ', 'Ổ cứng di động SSD SanDisk Extreme Portable V2 1TB', 'OC-SANDISK-EXT-1TB',
                $d(
                    'SanDisk Extreme Portable SSD V2 là ổ cứng di động tốc độ cao, nhỏ gọn vừa lòng bàn tay, dành cho người thường xuyên mang dữ liệu đi lại như nhiếp ảnh gia, người làm video và sinh viên. Ổ chống nước, chống bụi và chịu được va đập nên rất yên tâm khi mang theo mỗi ngày.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Tốc độ đọc tối đa khoảng 1.050MB/s, ghi tối đa khoảng 1.000MB/s qua USB 3.2 Gen 2.',
                    '• Chuẩn chống nước và chống bụi IP55.',
                    '• Chịu được rơi từ độ cao khoảng 2m.',
                    '• Vỏ nhỏ gọn, có móc treo tiện lợi, nhẹ như một chiếc điện thoại.',
                    '• Tương thích máy tính, điện thoại và máy ảnh có cổng USB-C.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung lượng: 1TB',
                    '• Giao tiếp: USB 3.2 Gen 2 (USB-C)',
                    '• Tốc độ đọc / ghi: tối đa 1.050 / 1.000 MB/s',
                    '• Chuẩn bảo vệ: IP55',
                    '• Tương thích: Windows, macOS, Android',
                    '',
                    'TRONG HỘP GỒM: ổ cứng, cáp USB-C to C, cáp USB-C to A.',
                    '',
                    $policy(36)
                )],

            ['Ổ cứng & Lưu trữ', 'Ổ cứng di động HDD Seagate Portable 2TB USB 3.0', 'OC-SEAGATE-2TB',
                $d(
                    'Seagate Portable 2TB là ổ cứng di động dung lượng lớn với thiết kế mỏng nhẹ, gọn trong túi áo. Chỉ cần cắm vào cổng USB là dùng ngay, phù hợp để sao lưu ảnh, video, tài liệu hoặc mang dữ liệu qua lại giữa nhiều máy tính.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Dung lượng 2TB, đủ lưu hàng trăm nghìn bức ảnh hoặc hàng trăm giờ video.',
                    '• Cắm là chạy (plug and play), không cần cài đặt phần mềm hay dùng nguồn ngoài.',
                    '• Tốc độ truyền tối đa khoảng 120MB/s qua USB 3.0.',
                    '• Hỗ trợ phần mềm sao lưu Seagate Toolkit.',
                    '• Thiết kế nhỏ gọn, dễ mang theo.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung lượng: 2TB',
                    '• Loại ổ: HDD 2.5 inch',
                    '• Giao tiếp: USB 3.0 (tương thích ngược USB 2.0)',
                    '• Tương thích: Windows, macOS (cần định dạng lại)',
                    '',
                    'TRONG HỘP GỒM: ổ cứng, cáp USB 3.0, tài liệu hướng dẫn.',
                    '',
                    $policy(24)
                )],

            ['Ổ cứng & Lưu trữ', 'USB SanDisk Ultra Flair CZ73 64GB USB 3.0', 'OC-SANDISK-CZ73-64',
                $d(
                    'SanDisk Ultra Flair là chiếc USB 3.0 với vỏ kim loại bền bỉ, tốc độ truyền cao hơn nhiều lần so với USB 2.0, thích hợp để lưu trữ và chuyển tài liệu, hình ảnh, video nhanh chóng giữa các thiết bị.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Giao tiếp USB 3.0, tốc độ đọc tối đa khoảng 150MB/s.',
                    '• Dung lượng 64GB đủ cho tài liệu, hình ảnh và nhiều bộ phim.',
                    '• Vỏ kim loại chắc chắn, gọn nhẹ, mang theo tiện lợi.',
                    '• Hỗ trợ phần mềm bảo mật bằng mật khẩu SanDisk SecureAccess.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung lượng: 64GB',
                    '• Giao tiếp: USB 3.0 (tương thích ngược USB 2.0)',
                    '• Tốc độ đọc: tối đa 150MB/s',
                    '• Tương thích: Windows, macOS',
                    '',
                    $policy(60)
                )],

            // ================= BALO & TÚI =================
            ['Balo & Túi', 'Balo laptop TechZone Urban 15.6 inch chống nước (24L)', 'BL-TZ-URBAN-24L',
                $d(
                    'Balo TechZone Urban là người bạn đồng hành cho dân văn phòng và sinh viên, thiết kế tối giản, nhiều ngăn tiện dụng. Chất liệu vải chống thấm nước giúp bảo vệ laptop và đồ dùng khi gặp mưa nhỏ.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Dung tích khoảng 24 lít, đựng vừa laptop, sách vở, quần áo gọn nhẹ.',
                    '• Ngăn laptop riêng có lớp lót mút chống sốc, chứa được laptop đến 15.6 inch.',
                    '• Vải polyester chống thấm nước, bền và dễ lau chùi.',
                    '• Cổng sạc USB bên ngoài, tiện kết nối sạc dự phòng đặt bên trong.',
                    '• Quai đeo và lưng đệm êm, thoáng khí, giảm mỏi vai khi mang lâu.',
                    '• Ngăn chống trộm phía sau lưng để đồ giá trị.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung tích: khoảng 24 lít',
                    '• Chất liệu: polyester chống thấm nước',
                    '• Ngăn laptop: tối đa 15.6 inch',
                    '• Màu sắc: đen / xám',
                    '',
                    $policy(6)
                )],

            ['Balo & Túi', 'Túi chống sốc laptop TechZone Slim 14 inch', 'BL-TZ-SLIM-14',
                $d(
                    'Túi chống sốc TechZone Slim ôm sát thân laptop, bảo vệ máy khỏi trầy xước và va đập nhẹ khi bỏ vào balo hay mang đi lại. Thiết kế mỏng, có ngăn phụ nhỏ cho sạc và phụ kiện.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Lớp lót chống sốc dày, bảo vệ toàn diện các cạnh và góc máy.',
                    '• Chất liệu vải chống thấm nhẹ, bề mặt mịn, dễ vệ sinh.',
                    '• Khóa kéo trơn tru, mở đóng dễ dàng.',
                    '• Ngăn phụ phía trước đựng vừa sạc, chuột và cáp.',
                    '• Mỏng nhẹ, dễ bỏ vào balo hoặc cầm tay.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Kích thước: dùng cho laptop 14 inch',
                    '• Chất liệu: vải chống thấm, lót mút chống sốc',
                    '• Màu sắc: xám / xanh navy',
                    '',
                    $policy(6)
                )],

            ['Balo & Túi', 'Balo gaming TechZone Raptor 17.3 inch (30L, khung cứng)', 'BL-TZ-RAPTOR-30L',
                $d(
                    'Balo TechZone Raptor được thiết kế riêng cho game thủ mang laptop gaming 17.3 inch cùng đầy đủ phụ kiện. Khung cứng bảo vệ máy khỏi va đập, ngăn riêng cho chuột, bàn phím, tai nghe và sạc giúp mọi thứ luôn gọn gàng.',
                    '',
                    'ĐẶC ĐIỂM NỔI BẬT',
                    '• Dung tích khoảng 30 lít, chứa vừa laptop gaming lớn và adapter sạc cỡ lớn.',
                    '• Khung cứng và lớp lót mút dày chống sốc cho ngăn laptop.',
                    '• Nhiều ngăn phụ riêng cho tai nghe, chuột, bàn phím và ổ cứng di động.',
                    '• Vải chống thấm, kèm áo mưa trùm balo khi trời mưa lớn.',
                    '• Dây đeo vai dày, đệm lưng thoáng khí, thoải mái khi di chuyển xa.',
                    '• Dải phản quang giúp tăng an toàn khi di chuyển buổi tối.',
                    '',
                    'THÔNG SỐ KỸ THUẬT',
                    '• Dung tích: khoảng 30 lít',
                    '• Chất liệu: polyester chống thấm, khung cứng',
                    '• Ngăn laptop: tối đa 17.3 inch',
                    '• Màu sắc: đen đỏ',
                    '',
                    $policy(6)
                )],
        ];

        foreach ($products as [$c, $n, $sku, $mt]) {
            SanPham::save([
                'MaDanhMuc' => $ids[$c], 'TenSanPham' => $n, 'MaSKU' => $sku, 'MoTa' => $mt,
                'GiaNhap' => 0, 'GiaBan' => 0, 'SoLuongTon' => 0, // nhập sau qua phiếu nhập kho
                'HinhAnh' => null, 'TrangThai' => 'HIEN',
            ]);
        }
        if ((int)$pdo->query('SELECT COUNT(*) FROM NhaCungCap')->fetchColumn() === 0) $pdo->exec("INSERT INTO NhaCungCap (TenNhaCungCap, NguoiLienHe, SoDienThoai, Email, DiaChi) VALUES ('Công ty Phân phối Digiworld', 'Phạm Minh', '0281234567', 'sales@digiworld.vn', 'TP. Hồ Chí Minh')");
        $log[] = 'Đã nạp ' . count($cats) . ' danh mục, ' . count($products) . ' sản phẩm mẫu (chưa có giá và tồn kho, hãy nhập qua phiếu nhập kho).';
    } else {
        $log[] = 'Bỏ qua dữ liệu mẫu: đã có sản phẩm.';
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
