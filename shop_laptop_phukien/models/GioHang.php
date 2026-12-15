<?php
class GioHang
{
    public static function id(int $khId): int
    {
        $s = db()->prepare('SELECT MaGioHang FROM GioHang WHERE MaKhachHang = ?');
        $s->execute([$khId]);
        $id = $s->fetchColumn();
        if (!$id) {
            db()->prepare('INSERT INTO GioHang (MaKhachHang) VALUES (?)')->execute([$khId]);
            $id = db()->lastInsertId();
        }
        return (int)$id;
    }

    public static function items(int $khId): array
    {
        $s = db()->prepare('SELECT c.SoLuong, s.* FROM ChiTietGioHang c
            JOIN SanPham s ON s.MaSanPham = c.MaSanPham WHERE c.MaGioHang = ? ORDER BY c.NgayThem DESC');
        $s->execute([self::id($khId)]);
        // GiaBan trong giỏ là giá đã giảm hôm nay; giá gốc nằm ở GiaGoc
        return array_map([GiamGia::class, 'apply'], $s->fetchAll());
    }

    public static function count(int $khId): int
    {
        $s = db()->prepare('SELECT COALESCE(SUM(c.SoLuong),0) FROM ChiTietGioHang c JOIN GioHang g ON g.MaGioHang = c.MaGioHang WHERE g.MaKhachHang = ?');
        $s->execute([$khId]);
        return (int)$s->fetchColumn();
    }

    public static function subtotal(array $items): float
    {
        return array_sum(array_map(fn($i) => $i['GiaBan'] * $i['SoLuong'], $items));
    }

    public static function shipping(float $subtotal): float
    {
        return ($subtotal <= 0 || $subtotal >= FREE_SHIP_FROM) ? 0 : SHIP_FEE;
    }

    /** Trả về chuỗi lỗi hoặc null nếu thành công */
    public static function add(int $khId, int $spId, int $qty): ?string
    {
        $qty = max(1, $qty);
        $sp = SanPham::find($spId, true);
        if (!$sp) return 'Sản phẩm không còn kinh doanh.';
        $gid = self::id($khId);
        $s = db()->prepare('SELECT SoLuong FROM ChiTietGioHang WHERE MaGioHang = ? AND MaSanPham = ?');
        $s->execute([$gid, $spId]);
        $new = (int)$s->fetchColumn() + $qty;
        if ($sp['SoLuongTon'] < 1) return 'Sản phẩm đã hết hàng.';
        if ($new > $sp['SoLuongTon']) return 'Chỉ còn ' . $sp['SoLuongTon'] . ' sản phẩm trong kho.';
        db()->prepare('INSERT INTO ChiTietGioHang (MaGioHang, MaSanPham, SoLuong) VALUES (?,?,?)
                       ON DUPLICATE KEY UPDATE SoLuong = VALUES(SoLuong)')->execute([$gid, $spId, $new]);
        return null;
    }

    public static function setQty(int $khId, int $spId, int $qty): ?string
    {
        if ($qty < 1) { self::remove($khId, $spId); return null; }
        $sp = SanPham::find($spId, true);
        if (!$sp) { self::remove($khId, $spId); return 'Sản phẩm không còn kinh doanh, đã xóa khỏi giỏ.'; }
        if ($qty > $sp['SoLuongTon']) { $qty = (int)$sp['SoLuongTon']; $err = 'Số lượng đã điều chỉnh theo tồn kho (' . $qty . ').'; }
        if ($qty < 1) { self::remove($khId, $spId); return 'Sản phẩm đã hết hàng.'; }
        db()->prepare('UPDATE ChiTietGioHang SET SoLuong = ? WHERE MaGioHang = ? AND MaSanPham = ?')->execute([$qty, self::id($khId), $spId]);
        return $err ?? null;
    }

    public static function remove(int $khId, int $spId): void
    {
        db()->prepare('DELETE FROM ChiTietGioHang WHERE MaGioHang = ? AND MaSanPham = ?')->execute([self::id($khId), $spId]);
    }

    public static function clear(int $khId): void
    {
        db()->prepare('DELETE FROM ChiTietGioHang WHERE MaGioHang = ?')->execute([self::id($khId)]);
    }
}
