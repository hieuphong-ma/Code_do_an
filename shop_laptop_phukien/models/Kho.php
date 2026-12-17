<?php
/** Quản lý kho: nhà cung cấp, phiếu nhập, phiếu xuất */
class Kho
{
    /* ---------- Nhà cung cấp ---------- */
    public static function suppliers(bool $activeOnly = false): array
    {
        return db()->query('SELECT * FROM NhaCungCap' . ($activeOnly ? " WHERE TrangThai='HOAT_DONG'" : '') . ' ORDER BY TenNhaCungCap')->fetchAll();
    }

    public static function saveSupplier(array $d, int $id = 0): void
    {
        $v = [$d['TenNhaCungCap'], $d['NguoiLienHe'] ?: null, $d['SoDienThoai'] ?: null, $d['Email'] ?: null, $d['DiaChi'] ?: null, $d['TrangThai']];
        if ($id > 0) {
            db()->prepare('UPDATE NhaCungCap SET TenNhaCungCap=?, NguoiLienHe=?, SoDienThoai=?, Email=?, DiaChi=?, TrangThai=? WHERE MaNhaCungCap=?')->execute([...$v, $id]);
        } else {
            db()->prepare('INSERT INTO NhaCungCap (TenNhaCungCap, NguoiLienHe, SoDienThoai, Email, DiaChi, TrangThai) VALUES (?,?,?,?,?,?)')->execute($v);
        }
    }

    /* ---------- Phiếu nhập ---------- */
    public static function importList(): array
{
    return db()->query(
        'SELECT
            p.*,
            n.TenNhaCungCap,
            nv.HoTen AS TenNhanVien,
            nv2.HoTen AS TenNhanVienXacNhan
         FROM PhieuNhap p
         JOIN NhaCungCap n
            ON n.MaNhaCungCap = p.MaNhaCungCap
         JOIN NhanVien nv
            ON nv.MaNhanVien = p.MaNhanVien
         LEFT JOIN NhanVien nv2
            ON nv2.MaNhanVien = p.MaNhanVienXacNhan
         ORDER BY p.NgayNhap DESC
         LIMIT 100'
    )->fetchAll();
}
    
public static function importItems(int $id): array
{
    $s = db()->prepare(
        'SELECT
            c.MaPhieuNhap,
            c.MaSanPham,
            c.SoLuong,
            c.DonGiaNhap,
            c.DonGiaBan,
            (c.SoLuong * c.DonGiaNhap) AS ThanhTien,
            s.TenSanPham,
            s.MaSKU
         FROM ChiTietPhieuNhap c
         JOIN SanPham s ON s.MaSanPham = c.MaSanPham
         WHERE c.MaPhieuNhap = ?'
    );

    $s->execute([$id]);

    return $s->fetchAll(PDO::FETCH_ASSOC);
}


    /** $lines = [[sp, soluong, dongia], ...] */
    

public static function createImport(int $supplierId, int $nvId, array $lines, ?string $note): int
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $total = array_sum(array_map(
            fn($l) => $l[1] * $l[2],
            $lines
        ));

        $pdo->prepare(
            'INSERT INTO PhieuNhap
            (MaNhaCungCap, MaNhanVien, MaPhieuNhapCode, TongTienNhap, GhiChu)
            VALUES (?,?,?,?,?)'
        )->execute([
            $supplierId,
            $nvId,
            gen_code('PN'),
            $total,
            $note ?: null
        ]);

        $id = (int)$pdo->lastInsertId();

        $ins = $pdo->prepare(
            'INSERT INTO ChiTietPhieuNhap
            (MaPhieuNhap, MaSanPham, SoLuong, DonGiaNhap, DonGiaBan)
            VALUES (?,?,?,?,?)'
        );

        foreach ($lines as $l) {
            $ins->execute([
                $id,
                $l[0],
                $l[1],
                $l[2],
                $l[3]
            ]);
        }

        $pdo->commit();
        return $id;

    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}



    /** Xác nhận nhập: cộng tồn kho, cập nhật giá nhập mới nhất */
    
/** Xác nhận nhập: cộng tồn kho, cập nhật giá và lưu người xác nhận */
public static function confirmImport(int $id, int $nvId): void
{
    if ($nvId <= 0) {
        throw new RuntimeException('Không xác định được nhân viên xác nhận.');
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $s = $pdo->prepare(
            'SELECT TrangThai
             FROM PhieuNhap
             WHERE MaPhieuNhap = ?
             FOR UPDATE'
        );

        $s->execute([$id]);

        if ($s->fetchColumn() !== 'TAO_MOI') {
            throw new RuntimeException(
                'Phiếu không ở trạng thái chờ xác nhận.'
            );
        }

        // Cập nhật giá nhập, giá bán và số lượng tồn kho
        $up = $pdo->prepare(
            'UPDATE SanPham
             SET GiaNhap = ?,
                 GiaBan = ?,
                 SoLuongTon = SoLuongTon + ?
             WHERE MaSanPham = ?'
        );

        foreach (self::importItems($id) as $i) {
            $up->execute([
                $i['DonGiaNhap'],
                $i['DonGiaBan'],
                $i['SoLuong'],
                $i['MaSanPham']
            ]);
        }

        // Cập nhật trạng thái và người xác nhận
        $pdo->prepare(
            "UPDATE PhieuNhap
             SET TrangThai = 'DA_XAC_NHAN',
                 MaNhanVienXacNhan = ?
             WHERE MaPhieuNhap = ?"
        )->execute([$nvId, $id]);

        $pdo->commit();

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}


    public static function cancelImport(int $id): void
    {
        $s = db()->prepare("UPDATE PhieuNhap SET TrangThai='DA_HUY' WHERE MaPhieuNhap = ? AND TrangThai='TAO_MOI'");
        $s->execute([$id]);
        if (!$s->rowCount()) throw new RuntimeException('Chỉ hủy được phiếu đang chờ xác nhận.');
    }

    /* ---------- Phiếu xuất ---------- */
    public static function exportList(): array
    {
        return db()->query('SELECT p.*, nv.HoTen AS TenNhanVien, (SELECT SUM(SoLuong) FROM ChiTietPhieuXuat c WHERE c.MaPhieuXuat = p.MaPhieuXuat) AS TongSL
            FROM PhieuXuat p JOIN NhanVien nv ON nv.MaNhanVien = p.MaNhanVien ORDER BY p.NgayXuat DESC LIMIT 100')->fetchAll();
    }

    public static function exportItems(int $id): array
    {
        $s = db()->prepare('SELECT c.*, s.TenSanPham, s.MaSKU FROM ChiTietPhieuXuat c JOIN SanPham s ON s.MaSanPham = c.MaSanPham WHERE c.MaPhieuXuat = ?');
        $s->execute([$id]);
        return $s->fetchAll();
    }

    /** $lines = [[sp, soluong, ghichu], ...] */
    public static function createExport(int $nvId, string $type, array $lines, ?string $reason): int
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO PhieuXuat (MaNhanVien, MaPhieuXuatCode, LoaiXuat, LyDo) VALUES (?,?,?,?)')
                ->execute([$nvId, gen_code('PX'), $type, $reason ?: null]);
            $id = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO ChiTietPhieuXuat (MaPhieuXuat, MaSanPham, SoLuong, GhiChu) VALUES (?,?,?,?)');
            foreach ($lines as $l) $ins->execute([$id, $l[0], $l[1], $l[2] ?: null]);
            $pdo->commit();
            return $id;
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }

    /** Xác nhận xuất: trừ tồn kho (không cho âm) */
    public static function confirmExport(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT TrangThai FROM PhieuXuat WHERE MaPhieuXuat = ? FOR UPDATE');
            $s->execute([$id]);
            if ($s->fetchColumn() !== 'TAO_MOI') throw new RuntimeException('Phiếu không ở trạng thái chờ xác nhận.');
            $up = $pdo->prepare('UPDATE SanPham SET SoLuongTon = SoLuongTon - ? WHERE MaSanPham = ? AND SoLuongTon >= ?');
            foreach (self::exportItems($id) as $i) {
                $up->execute([$i['SoLuong'], $i['MaSanPham'], $i['SoLuong']]);
                if (!$up->rowCount()) throw new RuntimeException('Tồn kho không đủ để xuất "' . $i['TenSanPham'] . '".');
            }
            $pdo->prepare("UPDATE PhieuXuat SET TrangThai='DA_XAC_NHAN' WHERE MaPhieuXuat = ?")->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    }

    public static function cancelExport(int $id): void
    {
        $s = db()->prepare("UPDATE PhieuXuat SET TrangThai='DA_HUY' WHERE MaPhieuXuat = ? AND TrangThai='TAO_MOI'");
        $s->execute([$id]);
        if (!$s->rowCount()) throw new RuntimeException('Chỉ hủy được phiếu đang chờ xác nhận.');
    }
    /**
 * Tạo phiếu xuất tự động từ đơn hàng.
 * Hàm sử dụng transaction đang mở của DonHang::updateStatus().
 * Không trừ tồn kho vì đơn hàng đã trừ kho khi đặt hàng.
 */
/**
 * Tạo phiếu xuất tự động từ đơn hàng.
 * Không trừ tồn kho lần nữa.
 */
public static function createExportFromOrder(
    int $oid,
    int $nvId,
    ?PDO $pdo = null
): void {
    $pdo = $pdo ?? db();

    // Chỉ tự tạo transaction nếu chưa có transaction bên ngoài
    $ownTransaction = !$pdo->inTransaction();

    if ($ownTransaction) {
        $pdo->beginTransaction();
    }

    try {
        // Kiểm tra phiếu xuất đã tồn tại chưa
        $check = $pdo->prepare(
            'SELECT MaPhieuXuat
             FROM PhieuXuat
             WHERE MaDonHang = ?
             FOR UPDATE'
        );
        $check->execute([$oid]);

        if ($check->fetchColumn()) {
            if ($ownTransaction) $pdo->commit();
            return;
        }

        // Lấy mã đơn hàng
        $s = $pdo->prepare(
            'SELECT MaDonHangCode
             FROM DonHang
             WHERE MaDonHang = ?'
        );
        $s->execute([$oid]);
        $order = $s->fetch();

        if (!$order) {
            throw new RuntimeException('Không tìm thấy đơn hàng.');
        }

        // Lấy sản phẩm trong đơn
        $items = $pdo->prepare(
            'SELECT MaSanPham, SoLuong, TenSanPhamLucDat
             FROM ChiTietDonHang
             WHERE MaDonHang = ?'
        );
        $items->execute([$oid]);
        $lines = $items->fetchAll();

        if (!$lines) {
            throw new RuntimeException('Đơn hàng không có sản phẩm.');
        }

        // Tạo phiếu xuất đã xác nhận, không trừ tồn kho
        $pdo->prepare(
            "INSERT INTO PhieuXuat
            (MaNhanVien, MaDonHang, MaPhieuXuatCode, LoaiXuat, LyDo, TrangThai)
            VALUES (?, ?, ?, 'BAN_HANG', ?, 'DA_XAC_NHAN')"
        )->execute([
            $nvId,
            $oid,
            gen_code('PX'),
            'Xuất hàng cho đơn hàng ' . $order['MaDonHangCode']
        ]);

        $exportId = (int)$pdo->lastInsertId();

        // Thêm chi tiết phiếu xuất
        $ins = $pdo->prepare(
            'INSERT INTO ChiTietPhieuXuat
            (MaPhieuXuat, MaSanPham, SoLuong, GhiChu)
            VALUES (?, ?, ?, ?)'
        );

        foreach ($lines as $line) {
            $ins->execute([
                $exportId,
                $line['MaSanPham'],
                $line['SoLuong'],
                'Xuất theo đơn hàng ' . $order['MaDonHangCode']
            ]);
        }

        if ($ownTransaction) {
            $pdo->commit();
        }

    } catch (Throwable $e) {
        if ($ownTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}
}
