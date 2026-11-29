<?php
class SanPham
{
    /**
     * Tìm kiếm + lọc + phân trang.
     * $f: q, danhmuc, min, max, sort, visible (true = chỉ hàng đang hiển thị, dùng cho website), stock (low|out)
     */
    public static function search(array $f = [], int $page = 1, int $per = PER_PAGE): array
    {
        $where = ['1=1']; $p = [];
        if (!empty($f['visible'])) { $where[] = 's.TrangThai = "HIEN"'; $where[] = 'd.TrangThai = "HIEN"'; }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(s.TenSanPham LIKE ? OR s.MaSKU LIKE ?)';
            array_push($p, '%' . $f['q'] . '%', '%' . $f['q'] . '%');
        }
        if (!empty($f['danhmuc'])) { $where[] = 's.MaDanhMuc = ?'; $p[] = (int)$f['danhmuc']; }
        if (($f['min'] ?? '') !== '') { $where[] = 's.GiaBan >= ?'; $p[] = (float)$f['min']; }
        if (($f['max'] ?? '') !== '') { $where[] = 's.GiaBan <= ?'; $p[] = (float)$f['max']; }
        if (($f['status'] ?? '') !== '') { $where[] = 's.TrangThai = ?'; $p[] = $f['status']; }
        if (($f['stock'] ?? '') === 'low') $where[] = 's.SoLuongTon BETWEEN 1 AND 5';
        if (($f['stock'] ?? '') === 'out') $where[] = 's.SoLuongTon = 0';

        $order = [
            'moi'      => 's.NgayTao DESC',
            'gia_tang' => 's.GiaBan ASC',
            'gia_giam' => 's.GiaBan DESC',
            'ten'      => 's.TenSanPham ASC',
            'ton'      => 's.SoLuongTon ASC',
        ][$f['sort'] ?? 'moi'] ?? 's.NgayTao DESC';

        $w = implode(' AND ', $where);
        $c = db()->prepare("SELECT COUNT(*) FROM SanPham s JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc WHERE $w");
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $pages = max(1, (int)ceil($total / $per));
        $page = min(max(1, $page), $pages);
        $off = ($page - 1) * $per; $per = (int)$per;

        $s = db()->prepare("SELECT s.*, d.TenDanhMuc,
                (SELECT ROUND(AVG(SoSao),1) FROM DanhGia g WHERE g.MaSanPham = s.MaSanPham AND g.TrangThai='DA_DUYET') AS Sao,
                (SELECT COUNT(*) FROM DanhGia g WHERE g.MaSanPham = s.MaSanPham AND g.TrangThai='DA_DUYET') AS SoDanhGia
            FROM SanPham s JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
            WHERE $w ORDER BY $order LIMIT $per OFFSET $off");
        $s->execute($p);
        return ['rows' => $s->fetchAll(), 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function find(int $id, bool $visibleOnly = false): ?array
    {
        $sql = 'SELECT s.*, d.TenDanhMuc FROM SanPham s JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc WHERE s.MaSanPham = ?';
        if ($visibleOnly) $sql .= ' AND s.TrangThai = "HIEN" AND d.TrangThai = "HIEN"';
        $s = db()->prepare($sql);
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function skuExists(string $sku, int $exceptId = 0): bool
    {
        $s = db()->prepare('SELECT 1 FROM SanPham WHERE MaSKU = ? AND MaSanPham <> ?');
        $s->execute([$sku, $exceptId]);
        return (bool)$s->fetchColumn();
    }

    public static function save(array $d, int $id = 0): int
    {
        $v = [$d['MaDanhMuc'], $d['TenSanPham'], $d['MaSKU'], $d['MoTa'] ?: null, $d['GiaNhap'], $d['GiaBan'], $d['HinhAnh'] ?: null, $d['TrangThai']];
        if ($id > 0) {
            db()->prepare('UPDATE SanPham SET MaDanhMuc=?, TenSanPham=?, MaSKU=?, MoTa=?, GiaNhap=?, GiaBan=?, HinhAnh=?, TrangThai=? WHERE MaSanPham=?')
                ->execute([...$v, $id]);
            return $id;
        }
        db()->prepare('INSERT INTO SanPham (MaDanhMuc, TenSanPham, MaSKU, MoTa, GiaNhap, GiaBan, HinhAnh, TrangThai, SoLuongTon) VALUES (?,?,?,?,?,?,?,?,?)')
            ->execute([...$v, (int)($d['SoLuongTon'] ?? 0)]);
        return (int)db()->lastInsertId();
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

    public static function bestSellers(int $n = 4): array
    {
        $n = (int)$n;
        return db()->query("SELECT s.*, d.TenDanhMuc, SUM(c.SoLuong) AS DaBan
            FROM ChiTietDonHang c JOIN DonHang o ON o.MaDonHang = c.MaDonHang AND o.TrangThai NOT IN ('DA_HUY','TRA_HANG')
            JOIN SanPham s ON s.MaSanPham = c.MaSanPham JOIN DanhMuc d ON d.MaDanhMuc = s.MaDanhMuc
            WHERE s.TrangThai = 'HIEN' GROUP BY s.MaSanPham ORDER BY DaBan DESC LIMIT $n")->fetchAll();
    }

    public static function lowStock(int $n = 8): array
    {
        $n = (int)$n;
        return db()->query("SELECT * FROM SanPham WHERE SoLuongTon <= 5 AND TrangThai = 'HIEN' ORDER BY SoLuongTon ASC LIMIT $n")->fetchAll();
    }

    /* ---------- Đánh giá ---------- */
    public static function reviews(int $id): array
    {
        $s = db()->prepare("SELECT g.*, k.HoTen FROM DanhGia g JOIN KhachHang k ON k.MaKhachHang = g.MaKhachHang
                            WHERE g.MaSanPham = ? AND g.TrangThai = 'DA_DUYET' ORDER BY g.NgayDanhGia DESC");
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
