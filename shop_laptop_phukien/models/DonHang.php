<?php
class DonHang
{
    /** Luồng chuyển trạng thái hợp lệ */
    public const FLOW = [
        'CHO_XAC_NHAN' => ['DA_XAC_NHAN', 'DA_HUY'],
        'DA_XAC_NHAN'  => ['DANG_GIAO', 'DA_HUY'],
        'DANG_GIAO'    => ['DA_GIAO', 'DA_HUY'],
        'DA_GIAO'      => ['TRA_HANG'],
        'DA_HUY'       => [],
        'TRA_HANG'     => [],
    ];

    /** Tạo đơn từ giỏ hàng trong 1 transaction, khóa dòng tồn kho để tránh bán quá số lượng */
    public static function createFromCart(int $khId, array $info, string $method): int
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $gid = GioHang::id($khId);
            $st = $pdo->prepare('SELECT c.SoLuong, s.*
                FROM ChiTietGioHang c JOIN SanPham s ON s.MaSanPham = c.MaSanPham
                WHERE c.MaGioHang = ? ORDER BY s.MaSanPham FOR UPDATE');
            $st->execute([$gid]);
            // Áp giá giảm của hôm nay: DonGia lưu đúng giá khách đã trả
            $lines = array_map([GiamGia::class, 'apply'], $st->fetchAll());
            if (!$lines) throw new RuntimeException('Giỏ hàng đang trống.');

            $sub = 0;
            foreach ($lines as $l) {
                if ($l['TrangThai'] !== 'HIEN') throw new RuntimeException('"' . $l['TenSanPham'] . '" không còn kinh doanh. Hãy xóa khỏi giỏ.');
                if ($l['SoLuongTon'] < $l['SoLuong']) throw new RuntimeException('"' . $l['TenSanPham'] . '" chỉ còn ' . $l['SoLuongTon'] . ' sản phẩm.');
                $sub += $l['GiaBan'] * $l['SoLuong'];
            }
            $ship = GioHang::shipping($sub);
            $total = $sub + $ship;
            $code = gen_code('DH');

            $pdo->prepare('INSERT INTO DonHang (MaKhachHang, MaDonHangCode, HoTenNguoiNhan, SoDienThoaiNhan, DiaChiGiaoHang, GhiChu,
                    TongTienHang, GiamGia, PhiVanChuyen, TongThanhToan) VALUES (?,?,?,?,?,?,?,0,?,?)')
                ->execute([$khId, $code, $info['ten'], $info['sdt'], $info['diachi'], $info['ghichu'] ?: null, $sub, $ship, $total]);
            $oid = (int)$pdo->lastInsertId();

            $ins = $pdo->prepare('INSERT INTO ChiTietDonHang (MaDonHang, MaSanPham, TenSanPhamLucDat, MaSKULucDat, SoLuong, DonGia) VALUES (?,?,?,?,?,?)');
            $dec = $pdo->prepare('UPDATE SanPham SET SoLuongTon = SoLuongTon - ? WHERE MaSanPham = ? AND SoLuongTon >= ?');
            foreach ($lines as $l) {
                $ins->execute([$oid, $l['MaSanPham'], $l['TenSanPham'], $l['MaSKU'], $l['SoLuong'], $l['GiaBan']]);
                $dec->execute([$l['SoLuong'], $l['MaSanPham'], $l['SoLuong']]);
                if (!$dec->rowCount()) throw new RuntimeException('"' . $l['TenSanPham'] . '" vừa hết hàng, vui lòng kiểm tra lại giỏ.');
            }
            $pdo->prepare('INSERT INTO ThanhToan (MaDonHang, PhuongThuc, SoTien) VALUES (?,?,?)')->execute([$oid, $method, $total]);
            self::log($oid, null, null, 'CHO_XAC_NHAN', 'Khách hàng đặt hàng');
            $pdo->prepare('DELETE FROM ChiTietGioHang WHERE MaGioHang = ?')->execute([$gid]);
            $pdo->commit();
            return $oid;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function log(int $oid, ?int $nvId, ?string $old, string $new, ?string $note): void
    {
        db()->prepare('INSERT INTO LichSuDonHang (MaDonHang, MaNhanVien, TrangThaiCu, TrangThaiMoi, GhiChu) VALUES (?,?,?,?,?)')
            ->execute([$oid, $nvId, $old, $new, $note]);
    }

    /** Đổi trạng thái đơn. Hủy/trả hàng sẽ hoàn lại tồn kho. */
    public static function updateStatus(int $oid, string $new, ?int $nvId = null, ?string $note = null, ?int $onlyCustomer = null, ?array $onlyFrom = null): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT * FROM DonHang WHERE MaDonHang = ? FOR UPDATE');
            $s->execute([$oid]);
            $o = $s->fetch();
            if (!$o) throw new RuntimeException('Không tìm thấy đơn hàng.');
            if ($onlyCustomer !== null && (int)$o['MaKhachHang'] !== $onlyCustomer) throw new RuntimeException('Bạn không có quyền với đơn này.');
            if (!in_array($new, self::FLOW[$o['TrangThai']] ?? [], true)) throw new RuntimeException('Không thể chuyển trạng thái này.');
            if ($onlyFrom !== null && !in_array($o['TrangThai'], $onlyFrom, true)) throw new RuntimeException('Đơn hàng đã được xử lý, bạn không thể thực hiện thao tác này. Vui lòng liên hệ cửa hàng.');

            if (in_array($new, ['DA_HUY', 'TRA_HANG'], true)) {
                $its = $pdo->prepare('SELECT MaSanPham, SoLuong FROM ChiTietDonHang WHERE MaDonHang = ?');
                $its->execute([$oid]);
                $up = $pdo->prepare('UPDATE SanPham SET SoLuongTon = SoLuongTon + ? WHERE MaSanPham = ?');
                foreach ($its->fetchAll() as $i) $up->execute([$i['SoLuong'], $i['MaSanPham']]);
            }
            $pdo->prepare(
    'UPDATE DonHang
     SET TrangThai = ?, MaNhanVien = COALESCE(?, MaNhanVien)
     WHERE MaDonHang = ?'
)->execute([$new, $nvId, $oid]);

// Khi admin xác nhận đơn hàng: tự động tạo phiếu xuất
if ($new === 'DA_XAC_NHAN') {
    if ($nvId === null) {
        throw new RuntimeException('Không xác định được nhân viên xác nhận đơn hàng.');
    }

    Kho::createExportFromOrder($oid, $nvId, $pdo);
}

// Khi đơn hàng bị hủy hoặc trả hàng: hủy phiếu xuất liên kết
if (in_array($new, ['DA_HUY', 'TRA_HANG'], true)) {
    $pdo->prepare(
        "UPDATE PhieuXuat
         SET TrangThai = 'DA_HUY'
         WHERE MaDonHang = ?
           AND TrangThai = 'DA_XAC_NHAN'"
    )->execute([$oid]);
}

            // Đồng bộ thanh toán
            if ($new === 'DA_GIAO') {
                $pdo->prepare("UPDATE ThanhToan SET TrangThai='THANH_CONG', NgayThanhToan=COALESCE(NgayThanhToan, NOW()) WHERE MaDonHang=? AND TrangThai='CHO_THANH_TOAN'")->execute([$oid]);
            } elseif ($new === 'DA_HUY') {
                $pdo->prepare("UPDATE ThanhToan SET TrangThai='THAT_BAI' WHERE MaDonHang=? AND TrangThai='CHO_THANH_TOAN'")->execute([$oid]);
                $pdo->prepare("UPDATE ThanhToan SET TrangThai='HOAN_TIEN' WHERE MaDonHang=? AND TrangThai='THANH_CONG'")->execute([$oid]);
            } elseif ($new === 'TRA_HANG') {
                $pdo->prepare("UPDATE ThanhToan SET TrangThai='HOAN_TIEN' WHERE MaDonHang=? AND TrangThai='THANH_CONG'")->execute([$oid]);
            }
            self::log($oid, $nvId, $o['TrangThai'], $new, $note);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function markPaid(int $oid, ?int $nvId): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT TrangThai FROM DonHang WHERE MaDonHang = ? FOR UPDATE');
            $s->execute([$oid]);
            $st = $s->fetchColumn();
            if ($st === false) throw new RuntimeException('Không tìm thấy đơn hàng.');
            if (in_array($st, ['DA_HUY', 'TRA_HANG'], true)) throw new RuntimeException('Đơn đã hủy/trả hàng, không thể ghi nhận thanh toán.');
            $u = $pdo->prepare("UPDATE ThanhToan SET TrangThai='THANH_CONG', NgayThanhToan=NOW() WHERE MaDonHang=? AND TrangThai='CHO_THANH_TOAN'");
            $u->execute([$oid]);
            if (!$u->rowCount()) throw new RuntimeException('Đơn này không có khoản nào đang chờ thanh toán.');
            self::log($oid, $nvId, $st, $st, 'Xác nhận đã nhận thanh toán');
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT d.*, k.HoTen AS TenKhach, t.Email, nv.HoTen AS TenNhanVien
            FROM DonHang d JOIN KhachHang k ON k.MaKhachHang = d.MaKhachHang
            JOIN TaiKhoan t ON t.MaTaiKhoan = k.MaTaiKhoan
            LEFT JOIN NhanVien nv ON nv.MaNhanVien = d.MaNhanVien WHERE d.MaDonHang = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function items(int $id): array
    {
        $s = db()->prepare('SELECT c.*, s.HinhAnh FROM ChiTietDonHang c JOIN SanPham s ON s.MaSanPham = c.MaSanPham WHERE c.MaDonHang = ?');
        $s->execute([$id]);
        return $s->fetchAll();
    }

    public static function payment(int $id): ?array
    {
        $s = db()->prepare('SELECT * FROM ThanhToan WHERE MaDonHang = ? ORDER BY MaThanhToan DESC LIMIT 1');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function history(int $id): array
    {
        $s = db()->prepare('SELECT l.*, n.HoTen AS TenNhanVien FROM LichSuDonHang l LEFT JOIN NhanVien n ON n.MaNhanVien = l.MaNhanVien
                            WHERE l.MaDonHang = ? ORDER BY l.ThoiGian, l.MaLichSu');
        $s->execute([$id]);
        return $s->fetchAll();
    }

    public static function byCustomer(
    int $khId,
    string $keyword = '',
    string $status = '',
    string $fromDate = '',
    string $toDate = ''
): array {
    $sql = "
        SELECT
            d.*,
            COALESCE(ct.SoSP, 0) AS SoSP,
            (
                SELECT GROUP_CONCAT(
                    DISTINCT c2.TenSanPhamLucDat
                    SEPARATOR '|||'
                )
                FROM ChiTietDonHang c2
                WHERE c2.MaDonHang = d.MaDonHang
            ) AS TenSanPham

        FROM DonHang d

        LEFT JOIN (
            SELECT MaDonHang, SUM(SoLuong) AS SoSP
            FROM ChiTietDonHang
            GROUP BY MaDonHang
        ) ct ON ct.MaDonHang = d.MaDonHang

        WHERE d.MaKhachHang = ?
    ";

    $params = [$khId];

    // Tìm theo tên sản phẩm
    if ($keyword !== '') {
        $sql .= "
            AND EXISTS (
                SELECT 1
                FROM ChiTietDonHang c
                WHERE c.MaDonHang = d.MaDonHang
                  AND c.TenSanPhamLucDat LIKE ?
            )
        ";

        $params[] = '%' . $keyword . '%';
    }

    // Lọc theo trạng thái
    $allowedStatuses = [
        'CHO_XAC_NHAN',
        'DA_XAC_NHAN',
        'DANG_GIAO',
        'DA_GIAO',
        'DA_HUY',
        'TRA_HANG'
    ];

    if (in_array($status, $allowedStatuses, true)) {
        $sql .= " AND d.TrangThai = ?";
        $params[] = $status;
    }

    // Kiểm tra ngày hợp lệ theo định dạng YYYY-MM-DD
    $isValidDate = static function ($date): bool {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $date));

        return checkdate($month, $day, $year);
    };

    // Lọc từ ngày
    if ($fromDate !== '' && $isValidDate($fromDate)) {
        $sql .= " AND d.NgayDat >= ?";
        $params[] = $fromDate . ' 00:00:00';
    }

    // Lọc đến hết ngày
    if ($toDate !== '' && $isValidDate($toDate)) {
        $sql .= " AND d.NgayDat < DATE_ADD(?, INTERVAL 1 DAY)";
        $params[] = $toDate;
    }

    $sql .= " ORDER BY d.NgayDat DESC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public static function list(array $f = [], int $page = 1, int $per = 15): array
    {
        $w = ['1=1']; $p = [];
        if (($f['status'] ?? '') !== '') { $w[] = 'd.TrangThai = ?'; $p[] = $f['status']; }
        if (($f['q'] ?? '') !== '') {
            $w[] = '(d.MaDonHangCode LIKE ? OR d.HoTenNguoiNhan LIKE ? OR d.SoDienThoaiNhan LIKE ?)';
            $like = '%' . like_escape($f['q']) . '%';
            array_push($p, $like, $like, $like);
        }
        if (($f['from'] ?? '') !== '') { $w[] = 'DATE(d.NgayDat) >= ?'; $p[] = $f['from']; }
        if (($f['to'] ?? '') !== '') { $w[] = 'DATE(d.NgayDat) <= ?'; $p[] = $f['to']; }
        $ws = implode(' AND ', $w);
        $c = db()->prepare("SELECT COUNT(*) FROM DonHang d WHERE $ws");
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $pages = max(1, (int)ceil($total / $per));
        $page = min(max(1, $page), $pages);
        $off = ($page - 1) * $per; $per = (int)$per;
        $s = db()->prepare("SELECT d.*, t.PhuongThuc, t.TrangThai AS TTThanhToan FROM DonHang d
            LEFT JOIN ThanhToan t ON t.MaThanhToan = (SELECT MAX(MaThanhToan) FROM ThanhToan WHERE MaDonHang = d.MaDonHang)
            WHERE $ws ORDER BY d.NgayDat DESC LIMIT $per OFFSET $off");
        $s->execute($p);
        return ['rows' => $s->fetchAll(), 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    /* ---------- Thống kê ---------- */
    public static function dashboard(): array
    {
        $q = fn(string $sql) => (float)db()->query($sql)->fetchColumn();
        return [
            'doanhthu_homnay' => $q("SELECT COALESCE(SUM(TongThanhToan),0) FROM DonHang WHERE TrangThai='DA_GIAO' AND DATE(NgayCapNhat)=CURDATE()"),
            'doanhthu_thang'  => $q("SELECT COALESCE(SUM(TongThanhToan),0) FROM DonHang WHERE TrangThai='DA_GIAO' AND YEAR(NgayCapNhat)=YEAR(CURDATE()) AND MONTH(NgayCapNhat)=MONTH(CURDATE())"),
            'cho_xac_nhan'    => $q("SELECT COUNT(*) FROM DonHang WHERE TrangThai='CHO_XAC_NHAN'"),
            'dang_giao'       => $q("SELECT COUNT(*) FROM DonHang WHERE TrangThai IN ('DA_XAC_NHAN','DANG_GIAO')"),
            'khach_hang'      => $q('SELECT COUNT(*) FROM KhachHang'),
            'san_pham'        => $q("SELECT COUNT(*) FROM SanPham WHERE TrangThai='HIEN'"),
            'sap_het'         => $q("SELECT COUNT(*) FROM SanPham WHERE SoLuongTon <= 5 AND TrangThai='HIEN'"),
        ];
    }

    public static function revenueByDay(string $from, string $to): array
    {
        $s = db()->prepare("SELECT DATE(NgayCapNhat) AS Ngay, SUM(TongThanhToan) AS DoanhThu, COUNT(*) AS SoDon
            FROM DonHang WHERE TrangThai='DA_GIAO' AND DATE(NgayCapNhat) BETWEEN ? AND ? GROUP BY DATE(NgayCapNhat) ORDER BY Ngay");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    public static function statusCounts(string $from, string $to): array
    {
        $s = db()->prepare('SELECT TrangThai, COUNT(*) AS SoDon FROM DonHang WHERE DATE(NgayDat) BETWEEN ? AND ? GROUP BY TrangThai');
        $s->execute([$from, $to]);
        return $s->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function topProducts(string $from, string $to, int $n = 10): array
    {
        $n = (int)$n;
        $s = db()->prepare("SELECT c.MaSanPham, c.TenSanPhamLucDat AS Ten, SUM(c.SoLuong) AS SoLuong, SUM(c.ThanhTien) AS DoanhThu,
                SUM((c.DonGia - s.GiaNhap) * c.SoLuong) AS LoiNhuan
            FROM ChiTietDonHang c JOIN DonHang d ON d.MaDonHang = c.MaDonHang JOIN SanPham s ON s.MaSanPham = c.MaSanPham
            WHERE d.TrangThai='DA_GIAO' AND DATE(d.NgayCapNhat) BETWEEN ? AND ?
            GROUP BY c.MaSanPham, c.TenSanPhamLucDat ORDER BY DoanhThu DESC LIMIT $n");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    public static function recent(int $n = 6): array
    {
        $n = (int)$n;
        return db()->query("SELECT * FROM DonHang ORDER BY NgayDat DESC LIMIT $n")->fetchAll();
    }
}
