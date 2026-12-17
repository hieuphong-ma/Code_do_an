<?php
/** Hàm dùng chung */

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }

function money($n): string { return number_format((float)$n, 0, ',', '.') . '₫'; }

function redirect(string $path): void
{
    if (preg_match('#^https?://#', $path) || str_starts_with($path, '/')) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . url($path));
    }
    exit;
}

/** Thông báo flash: flash('success','...') để đặt, flash() để lấy ra */
function flash(?string $type = null, ?string $msg = null)
{
    if ($type !== null) { $_SESSION['flash'][] = [$type, $msg]; return null; }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function render_flash(): void
{
    foreach (flash() as [$type, $msg]) {
        echo ''
           . e($msg) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button></div>';
    }
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}

/** Thoát ký tự đặc biệt trong LIKE (% và _) để tìm đúng chuỗi người dùng gõ */
function like_escape(string $s): string { return addcslashes($s, '%_\\'); }

/** Danh mục nào được coi là laptop (hiện form cấu hình RAM/VGA/SSD). Dựa vào tên danh mục bắt đầu bằng "Laptop". */
function is_laptop_category(string $name): bool { return stripos($name, 'Laptop') === 0; }

/* Tùy chọn cấu hình laptop dùng chung cho form admin và bộ lọc ngoài website */
const LAPTOP_RAM = ['8GB', '16GB', '32GB', '64GB'];
const LAPTOP_VGA = ['Onboard', 'RTX 3050', 'RTX 4050', 'RTX 4060', 'RTX 4070', 'RTX 4080', 'RTX 4090'];
const LAPTOP_SSD = ['256GB', '512GB', '1TB', '2TB'];

/** Bỏ dấu tiếng Việt, đổi về chữ thường không dấu: "Ổ cứng" -> "o cung" */
function fold_vi(string $s): string
{
    $s = mb_strtolower($s);
    $from = ['à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ','è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
             'ì','í','ị','ỉ','ĩ','ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
             'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ','ỳ','ý','ỵ','ỷ','ỹ','đ'];
    $to   = ['a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','e','e','e','e','e','e','e','e','e','e','e',
             'i','i','i','i','i','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
             'u','u','u','u','u','u','u','u','u','u','u','y','y','y','y','y','d'];
    return str_replace($from, $to, $s);
}

/**
 * Tiền tố SKU theo danh mục (giữ đúng quy ước của dữ liệu mẫu: LTG, LTV, CH, BP, TN, OC, BL).
 * Danh mục mới: "Laptop X" -> LT + chữ cái đầu của X; còn lại lấy chữ cái đầu mỗi từ (một từ thì lấy 2 chữ đầu).
 */
function sku_prefix(string $catName): string
{
    $name = trim(preg_replace('/[^a-z0-9]+/', ' ', fold_vi($catName)));
    $fixed = [
        'laptop gaming' => 'LTG', 'laptop van phong' => 'LTV', 'chuot' => 'CH', 'ban phim' => 'BP',
        'tai nghe' => 'TN', 'o cung luu tru' => 'OC', 'balo tui' => 'BL',
    ];
    if (isset($fixed[$name])) return $fixed[$name];

    $words = array_values(array_filter(explode(' ', $name)));
    if (!$words) return 'SP';
    if ($words[0] === 'laptop' && count($words) > 1) return 'LT' . strtoupper($words[1][0]);
    if (count($words) === 1) return strtoupper(substr($words[0], 0, 2));
    return strtoupper(implode('', array_map(fn($w) => $w[0], array_slice($words, 0, 3))));
}

/** Mã viết tắt của hãng dùng trong SKU (khóa: tên hãng không dấu, chữ thường). */
const SKU_BRAND_CODE = [
    'asus' => 'ASUS', 'acer' => 'ACER', 'dell' => 'DELL', 'hp' => 'HP', 'lenovo' => 'LENOVO', 'msi' => 'MSI',
    'apple' => 'APPLE', 'macbook' => 'APPLE', 'gigabyte' => 'GIGABYTE', 'logitech' => 'LOGI', 'razer' => 'RAZER',
    'corsair' => 'CORSAIR', 'steelseries' => 'STEEL', 'akko' => 'AKKO', 'keychron' => 'KEYCHRON',
    'hyperx' => 'HYPERX', 'sony' => 'SONY', 'jbl' => 'JBL', 'samsung' => 'SAMSUNG', 'sandisk' => 'SANDISK',
    'seagate' => 'SEAGATE', 'western digital' => 'WD', 'wd' => 'WD', 'kingston' => 'KINGSTON',
    'crucial' => 'CRUCIAL', 'xiaomi' => 'XIAOMI', 'anker' => 'ANKER', 'techzone' => 'TZ', 'tz' => 'TZ',
];

/**
 * Thân SKU lấy từ tên sản phẩm: HÃNG-MẪU, ví dụ "Laptop Gaming ASUS ROG Strix G16 G614JV (Core i7...)" -> "ASUS-G614JV".
 * Hãng: từ đầu tiên khớp SKU_BRAND_CODE (không có thì lấy từ đầu tiên không phải từ chung chung).
 * Mẫu: từ cuối cùng (trước dấu "(") có chứa số, bỏ qua dung lượng/năm như 16GB, 1TB, 2022.
 * Trả về chuỗi rỗng nếu tên không đủ thông tin.
 */
function sku_stem_from_name(string $name): string
{
    $name = trim(explode('(', $name)[0]);                       // bỏ phần cấu hình trong ngoặc
    $tokens = array_values(array_filter(explode(' ', preg_replace('/[^a-z0-9]+/', ' ', fold_vi($name)))));
    if (!$tokens) return '';

    $generic = ['laptop', 'gaming', 'van', 'phong', 'chuot', 'ban', 'phim', 'co', 'tai', 'nghe', 'o', 'cung', 'ssd', 'hdd',
                'usb', 'the', 'nho', 'balo', 'tui', 'khong', 'day', 'chong', 'soc', 'inch', 'new', 'chinh', 'hang',
                'man', 'hinh', 'cap', 'sac', 'loa', 'may', 'in', 'nhanh', 'pin'];

    // Tìm hãng (ưu tiên cụm 2 từ như "western digital")
    $brand = '';
    $brandAt = -1;
    foreach ($tokens as $i => $t) {
        $two = $t . ' ' . ($tokens[$i + 1] ?? '');
        if (isset(SKU_BRAND_CODE[$two])) { $brand = SKU_BRAND_CODE[$two]; $brandAt = $i + 1; break; }
        if (isset(SKU_BRAND_CODE[$t]))   { $brand = SKU_BRAND_CODE[$t];   $brandAt = $i;     break; }
    }
    if ($brand === '') {
        foreach ($tokens as $i => $t) {
            if (!in_array($t, $generic, true) && !ctype_digit($t)) { $brand = strtoupper(substr($t, 0, 8)); $brandAt = $i; break; }
        }
    }

    // Tìm mẫu trong các từ sau hãng:
    //  1) ưu tiên mã lẫn chữ và số (G614JV, XM5, B13VFK) - lấy mã cuối cùng;
    //  2) nếu không có: ghép từ tên đầu tiên với số cuối (INSPIRON-3530).
    $mixed = $pure = $word = '';
    foreach (array_slice($tokens, $brandAt + 1) as $t) {
        if (preg_match('/^\d+(gb|tb|mb|w|hz|in|inch|l|mah|k)$/', $t)) continue;   // dung lượng, công suất...
        if (preg_match('/^(19|20)\d\d$/', $t)) continue;                         // năm
        $hasDigit = (bool)preg_match('/\d/', $t);
        $hasLetter = (bool)preg_match('/[a-z]/', $t);
        if ($hasDigit && $hasLetter) {
            $mixed = strtoupper($t);
        } elseif ($hasDigit) {
            $pure = $t;
        } elseif ($word === '' && strlen($t) >= 2 && !in_array($t, $generic, true)) {
            $word = strtoupper(substr($t, 0, 10));
        }
    }
    $model = $mixed !== '' ? $mixed : trim($word . '-' . $pure, '-');

    return trim($brand . ($model !== '' ? '-' . $model : ''), '-');
}

function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function post(string $k, $d = '') { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : $d; }
function get(string $k, $d = '') { return is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : $d; }

/* ---------- Hình ảnh ---------- */
function product_image(?string $file): string
{
    return $file
        ? url('assets/images/sanpham/' . basename($file))
        : url('assets/images/no-image.svg');
}

function upload_image(array $f, ?string $old = null): ?string
{
    if (empty($f['name']) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $old;
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Tải ảnh lên thất bại.');
    if ($f['size'] > 3 * 1024 * 1024) throw new RuntimeException('Ảnh tối đa 3MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext || @getimagesize($f['tmp_name']) === false) throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG, WEBP hoặc GIF hợp lệ.');
    if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0775, true);
    // Chặn thực thi script trong thư mục upload (Apache)
    $ht = UPLOAD_PATH . '.htaccess';
    if (!is_file($ht)) @file_put_contents($ht, "Options -ExecCGI -Indexes\n<FilesMatch \"\\.(php|phtml|phar|php[0-9]?)$\">\n  Require all denied\n</FilesMatch>\n");
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_PATH . $name)) throw new RuntimeException('Không lưu được ảnh.');
    return $name;   // ảnh cũ do nơi gọi xóa SAU khi lưu DB thành công (xem delete_image)
}

function delete_image(?string $name): void
{
    if (!$name) return;

    // Chỉ cho phép tên file, không cho phép đường dẫn tùy ý
    $name = basename($name);

    $path = UPLOAD_PATH . $name;

    if (is_file($path)) {
        @unlink($path);
    }
}

/* ---------- Trạng thái ---------- */
const ORDER_STATUS = [
    'CHO_XAC_NHAN' => ['Chờ xác nhận', 'warning'],
    'DA_XAC_NHAN'  => ['Đã xác nhận', 'info'],
    'DANG_GIAO'    => ['Đang giao', 'primary'],
    'DA_GIAO'      => ['Đã giao', 'success'],
    'DA_HUY'       => ['Đã hủy', 'danger'],
    'TRA_HANG'     => ['Trả hàng', 'secondary'],
];
const PAY_STATUS = [
    'CHO_THANH_TOAN' => ['Chờ thanh toán', 'warning'],
    'THANH_CONG'     => ['Đã thanh toán', 'success'],
    'THAT_BAI'       => ['Thất bại', 'danger'],
    'HOAN_TIEN'      => ['Đã hoàn tiền', 'secondary'],
];
const PAY_METHOD = [
    'COD' => 'Thanh toán khi nhận hàng (COD)',
    'CHUYEN_KHOAN' => 'Chuyển khoản ngân hàng',
    'THE' => 'Thẻ ATM / Visa',
    'VI_DIEN_TU' => 'Ví điện tử',
];

function badge(string $status, array $map = ORDER_STATUS): string
{
    [$label, $color] = $map[$status] ?? [$status, 'secondary'];
    return '<span class="badge text-bg-' . $color . '">' . e($label) . '</span>';
}

/* ---------- Phân trang ---------- */
function paginate_html(int $page, int $pages, array $params = []): string
{
    if ($pages <= 1) return '';
    $link = function (int $p, string $label, bool $active = false, bool $disabled = false) use ($params) {
        $q = http_build_query(array_merge($params, ['page' => $p]));
        return '<li class="page-item' . ($active ? ' active' : '') . ($disabled ? ' disabled' : '') . '">'
             . '<a class="page-link" href="?' . e($q) . '">' . $label . '</a></li>';
    };
    $h = '<nav aria-label="Phân trang"><ul class="pagination justify-content-center">';
    $h .= $link(max(1, $page - 1), '&laquo;', false, $page <= 1);
    for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++) $h .= $link($i, (string)$i, $i === $page);
    $h .= $link(min($pages, $page + 1), '&raquo;', false, $page >= $pages);
    return $h . '</ul></nav>';
}

function validate_phone(string $p): bool
{
    return (bool)preg_match('/^0\d{9,10}$/', $p);
}

function gen_code(string $prefix): string { return $prefix . date('ymdHis') . random_int(100, 999); }
