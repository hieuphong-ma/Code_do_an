<?php
class SanPham
{
    /**
     * Tìm kiếm + lọc + phân trang.
     * $f: q, danhmuc, min, max, sort, visible (true = chỉ hàng đang hiển thị, dùng cho website), stock (low|out)
     */
    
public static function search(array $f = [], int $page = 1, int $per = PER_PAGE): array
{
    // Khởi tạo điều kiện SQL và tham số PDO
    $where = ['1=1'];
    $p = [];

    // Chỉ hiển thị sản phẩm đang hoạt động
    if (!empty($f['visible'])) {
        $where[] = "s.TrangThai = 'HIEN'";
        $where[] = "d.TrangThai = 'HIEN'";
    }

    // Tìm kiếm theo tên, mã SKU và mô tả
    if (($f['q'] ?? '') !== '') {
        $where[] = '(s.TenSanPham LIKE ? OR s.MaSKU LIKE ? OR s.MoTa LIKE ?)';
        $like = '%' . like_escape($f['q']) . '%';
        array_push($p, $like, $like, $like);
    }

    // Lọc danh mục
    if (!empty($f['danhmuc'])) {
        $where[] = 's.MaDanhMuc = ?';
        $p[] = (int)$f['danhmuc'];
    }

    // Lọc khoảng giá
    if (($f['min'] ?? '') !== '') {
        $where[] = 's.GiaBan >= ?';
        $p[] = (float)$f['min'];
    }

    if (($f['max'] ?? '') !== '') {
        $where[] = 's.GiaBan <= ?';
        $p[] = (float)$f['max'];
    }

    // Lọc RAM
    if (!empty($f['ram'])) {
        $where[] = 's.RAM = ?';
        $p[] = $f['ram'];
    }

    // Lọc VGA
    if (!empty($f['vga'])) {
        $where[] = 's.VGA = ?';
        $p[] = $f['vga'];
    }

    // Lọc SSD
    if (!empty($f['ssd'])) {
        $where[] = 's.SSD = ?';
        $p[] = $f['ssd'];
    }

    // Lọc trạng thái
    if (($f['status'] ?? '') !== '') {
        $where[] = 's.TrangThai = ?';
        $p[] = $f['status'];
    }

    // Lọc tồn kho
    if (($f['stock'] ?? '') === 'low') {
        $where[] = 's.SoLuongTon BETWEEN 1 AND 5';
    }

    if (($f['stock'] ?? '') === 'out') {
        $where[] = 's.SoLuongTon = 0';
    }

    // Sắp xếp sản phẩm
    $order = [
        'moi'      => 's.NgayTao DESC',
        'gia_tang' => 's.GiaBan ASC',
        'gia_giam' => 's.GiaBan DESC',
        'ten'      => 's.TenSanPham ASC',
        'ton'      => 's.SoLuongTon ASC',
    ][$f['sort'] ?? 'moi'] ?? 's.NgayTao DESC';

    // Ghép điều kiện SQL
    $w = implode(' AND ', $where);

    // Đếm tổng sản phẩm phù hợp
    $c = db()->prepare("
        SELECT COUNT(*)
        FROM SanPham s
        JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
        WHERE $w
    ");

    $c->execute($p);
    $total = (int)$c->fetchColumn();

    // Tính phân trang
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, $page), $pages);
    $off = ($page - 1) * $per;
    $per = (int)$per;

    // Lấy danh sách sản phẩm
    $s = db()->prepare("
        SELECT s.*, d.TenDanhMuc,
            (
                SELECT ROUND(AVG(SoSao), 1)
                FROM DanhGia g
                WHERE g.MaSanPham = s.MaSanPham
                AND g.TrangThai = 'DA_DUYET'
            ) AS Sao,
            (
                SELECT COUNT(*)
                FROM DanhGia g
                WHERE g.MaSanPham = s.MaSanPham
                AND g.TrangThai = 'DA_DUYET'
            ) AS SoDanhGia
        FROM SanPham s
        JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
        WHERE $w
        ORDER BY $order
        LIMIT $per OFFSET $off
    ");

    $s->execute($p);

    return [
        'rows' => $s->fetchAll(),
        'total' => $total,
        'pages' => $pages,
        'page' => $page
    ];
}


    public static function find(int $id, bool $visibleOnly = false): ?array
    {
        $sql = 'SELECT s.*, d.TenDanhMuc FROM SanPham s JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc WHERE s.MaSanPham = ?';
        if ($visibleOnly) $sql .= " AND s.TrangThai = 'HIEN' AND d.TrangThai = 'HIEN'";
        $s = db()->prepare($sql);
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /**
     * Mã SKU tự động kế tiếp của một danh mục, dạng TIENTO-0001 (số thứ tự tăng dần theo từng tiền tố).
     * Chỉ tính các mã đúng dạng TIENTO-số, nên mã đặt tay như LTG-ASUS-G614JV không ảnh hưởng.
     */
    public static function nextSku(string $catName): string
    {
        $prefix = sku_prefix($catName);
        $s = db()->prepare('SELECT MAX(CAST(SUBSTRING(MaSKU, ?) AS UNSIGNED)) FROM SanPham WHERE MaSKU REGEXP ?');
        $s->execute([strlen($prefix) + 2, '^' . $prefix . '-[0-9]+$']);
        return sprintf('%s-%04d', $prefix, (int)$s->fetchColumn() + 1);
    }

    /**
     * Gợi ý SKU theo danh mục + tên sản phẩm: TIENTO-HÃNG-MẪU (VD: LTG-ASUS-G614JV).
     * Trùng với sản phẩm khác thì thêm hậu tố -2, -3... Tên không đủ thông tin thì dùng số thứ tự (nextSku).
     */
    public static function suggestSku(string $catName, string $productName, int $exceptId = 0): string
    {
        $stem = sku_stem_from_name($productName);
        if ($stem === '') return self::nextSku($catName);

        $base = substr(sku_prefix($catName) . '-' . $stem, 0, 54);
        $sku = $base;
        for ($n = 2; self::skuExists($sku, $exceptId); $n++) {
            $sku = $base . '-' . $n;
        }
        return $sku;
    }

    public static function skuExists(string $sku, int $exceptId = 0): bool
    {
        $s = db()->prepare('SELECT 1 FROM SanPham WHERE MaSKU = ? AND MaSanPham <> ?');
        $s->execute([$sku, $exceptId]);
        return (bool)$s->fetchColumn();
    }

    
public static function save(array $d, int $id = 0): int
{
    $d += ['MoTa' => null, 'RAM' => null, 'VGA' => null, 'SSD' => null, 'HinhAnh' => null, 'SoLuongTon' => 0];
    $v = [
        $d['MaDanhMuc'],
        $d['TenSanPham'],
        $d['MaSKU'],
        $d['MoTa'] ?: null,
        $d['RAM'] ?: null,
        $d['VGA'] ?: null,
        $d['SSD'] ?: null,
        $d['GiaNhap'],
        $d['GiaBan'],
        $d['HinhAnh'] ?: null,
        $d['TrangThai']
    ];

    if ($id > 0) {
        db()->prepare('
            UPDATE SanPham SET
                MaDanhMuc = ?,
                TenSanPham = ?,
                MaSKU = ?,
                MoTa = ?,
                RAM = ?,
                VGA = ?,
                SSD = ?,
                GiaNhap = ?,
                GiaBan = ?,
                HinhAnh = ?,
                TrangThai = ?
            WHERE MaSanPham = ?
        ')->execute([...$v, $id]);

        return $id;
    }

    db()->prepare('
        INSERT INTO SanPham (
            MaDanhMuc,
            TenSanPham,
            MaSKU,
            MoTa,
            RAM,
            VGA,
            SSD,
            GiaNhap,
            GiaBan,
            HinhAnh,
            TrangThai,
            SoLuongTon
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ')->execute([
        ...$v,
        (int)($d['SoLuongTon'] ?? 0)
    ]);

    return (int)db()->lastInsertId();
}


    /** Danh sách gọn (không tính đánh giá) cho các ô chọn sản phẩm ở phiếu nhập/xuất */
    public static function options(): array
    {
        return db()->query('SELECT MaSanPham, TenSanPham, MaSKU, GiaNhap, SoLuongTon FROM SanPham ORDER BY TenSanPham')->fetchAll();
    }

    public static function setStatus(int $id, string $status): void
    {
        db()->prepare('UPDATE SanPham SET TrangThai = ? WHERE MaSanPham = ?')->execute([$status, $id]);
    }

    public static function related(int $catId, int $exceptId, int $n = 4): array
    {
        $n = (int)$n;
        $s = db()->prepare("SELECT s.*, d.TenDanhMuc FROM SanPham s JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
                WHERE s.MaDanhMuc = ? AND s.MaSanPham <> ? AND s.TrangThai = 'HIEN' ORDER BY RAND() LIMIT $n");
        $s->execute([$catId, $exceptId]);
        return $s->fetchAll();
    }
  /**
 * Sản phẩm liên quan: giá chênh lệch trong khoảng ± $percent (mặc định 10%),
 * ưu tiên cùng danh mục, sau đó ưu tiên giá gần nhất.
 */
public static function relatedByPrice(int $catId, int $exceptId, float $price, float $percent = 0.10, int $n = 4): array
{
    $n = (int)$n;
    $s = db()->prepare("SELECT s.*, d.TenDanhMuc
            FROM SanPham s
            JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
            WHERE s.MaSanPham <> ?
              AND s.TrangThai = 'HIEN'
              AND d.TrangThai = 'HIEN'
              AND s.GiaBan BETWEEN ? AND ?
            ORDER BY (s.MaDanhMuc = ?) DESC, ABS(s.GiaBan - ?) ASC
            LIMIT $n");
    $s->execute([$exceptId, $price * (1 - $percent), $price * (1 + $percent), $catId, $price]);
    return $s->fetchAll();
}

    
public static function bestSellers(int $n = 4): array
{
    $n = max(1, (int)$n);

    $sql = "
        SELECT
            s.*,
            d.TenDanhMuc,
            SUM(c.SoLuong) AS DaBan,

            (
                SELECT ROUND(AVG(g.SoSao), 1)
                FROM DanhGia g
                WHERE g.MaSanPham = s.MaSanPham
                  AND g.TrangThai = 'DA_DUYET'
            ) AS Sao,

            (
                SELECT COUNT(*)
                FROM DanhGia g
                WHERE g.MaSanPham = s.MaSanPham
                  AND g.TrangThai = 'DA_DUYET'
            ) AS SoDanhGia

        FROM ChiTietDonHang c
        JOIN DonHang o
            ON o.MaDonHang = c.MaDonHang
            AND o.TrangThai NOT IN ('DA_HUY', 'TRA_HANG')

        JOIN SanPham s
            ON s.MaSanPham = c.MaSanPham

        JOIN DanhMuc d
            ON d.MaDanhMuc = s.MaDanhMuc

        WHERE s.TrangThai = 'HIEN'

        GROUP BY s.MaSanPham

        ORDER BY DaBan DESC

        LIMIT $n
    ";

    return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


    public static function lowStock(int $n = 8): array
    {
        $n = (int)$n;
        return db()->query("SELECT * FROM SanPham WHERE SoLuongTon <= 5 AND TrangThai = 'HIEN' ORDER BY SoLuongTon ASC LIMIT $n")->fetchAll();
    }

    /* ---------- Đánh giá ---------- */
    public static function reviews(int $id): array
{
    $s = db()->prepare("
        SELECT
            g.*,
            k.HoTen,
            k.Avatar
        FROM DanhGia g
        JOIN KhachHang k
            ON k.MaKhachHang = g.MaKhachHang
        WHERE g.MaSanPham = ?
          AND g.TrangThai = 'DA_DUYET'
        ORDER BY g.NgayDanhGia DESC
    ");

    $s->execute([$id]);

    return $s->fetchAll();
}

    /** Chỉ khách đã nhận hàng (đơn DA_GIAO) mới được đánh giá */
    public static function hasPurchased(int $khId, int $spId): bool
    {
        $s = db()->prepare("SELECT 1 FROM ChiTietDonHang c JOIN DonHang o ON o.MaDonHang = c.MaDonHang
                            WHERE o.MaKhachHang = ? AND c.MaSanPham = ? AND o.TrangThai = 'DA_GIAO' LIMIT 1");
        $s->execute([$khId, $spId]);
        return (bool)$s->fetchColumn();
    }

    public static function saveReview(int $khId, int $spId, int $stars, ?string $text): void
    {
        db()->prepare("INSERT INTO DanhGia (MaKhachHang, MaSanPham, SoSao, NoiDung, TrangThai) VALUES (?,?,?,?, 'DA_DUYET')
                       ON DUPLICATE KEY UPDATE SoSao = VALUES(SoSao), NoiDung = VALUES(NoiDung), NgayDanhGia = NOW()")
            ->execute([$khId, $spId, $stars, $text ?: null]);
    }
}
