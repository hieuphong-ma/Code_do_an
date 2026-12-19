<?php
class KhachHang
{
    public static function createFor(int $accountId, string $name, ?string $address = null): int
    {
        $pdo = db();
        $pdo->prepare('INSERT INTO KhachHang (MaTaiKhoan, HoTen, DiaChi) VALUES (?,?,?)')->execute([$accountId, $name, $address]);
        $id = (int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO GioHang (MaKhachHang) VALUES (?)')->execute([$id]);
        return $id;
    }
    public static function updateAvatar(int $id, string $avatar): void
{
    db()->prepare(
        'UPDATE KhachHang SET Avatar = ? WHERE MaKhachHang = ?'
    )->execute([$avatar, $id]);
}
    public static function byAccount(int $accountId): ?array
    {
        $s = db()->prepare('SELECT * FROM KhachHang WHERE MaTaiKhoan = ?');
        $s->execute([$accountId]);
        return $s->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT k.*, t.TenDangNhap, t.Email, t.SoDienThoai, t.TrangThai AS TrangThaiTK
                            FROM KhachHang k JOIN TaiKhoan t ON t.MaTaiKhoan = k.MaTaiKhoan WHERE k.MaKhachHang = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    
public static function all(string $q = ''): array
{
    $sql = 'SELECT k.*, t.TenDangNhap, t.Email, t.SoDienThoai, t.TrangThai AS TrangThaiTK,

                   (SELECT COUNT(*)
                    FROM DonHang d
                    WHERE d.MaKhachHang = k.MaKhachHang) AS SoDon,

                   (SELECT COUNT(*)
                    FROM DonHang d
                    WHERE d.MaKhachHang = k.MaKhachHang
                    AND d.TrangThai = "DA_GIAO") AS SoDonHoanThanh,

                   (SELECT COALESCE(SUM(d.TongThanhToan), 0)
                    FROM DonHang d
                    WHERE d.MaKhachHang = k.MaKhachHang
                    AND d.TrangThai = "DA_GIAO") AS TongMua

            FROM KhachHang k
            JOIN TaiKhoan t ON t.MaTaiKhoan = k.MaTaiKhoan
            WHERE 1=1';

    $p = [];

    if ($q !== '') {
        $sql .= ' AND (
            k.HoTen LIKE ?
            OR t.Email LIKE ?
            OR t.SoDienThoai LIKE ?
            OR t.TenDangNhap LIKE ?
        )';

        array_push($p, "%$q%", "%$q%", "%$q%", "%$q%");
    }

    $s = db()->prepare($sql . ' ORDER BY k.MaKhachHang DESC');
    $s->execute($p);

    return $s->fetchAll();
}


    public static function update(int $id, array $d): void
    {
        db()->prepare('UPDATE KhachHang SET HoTen=?, NgaySinh=?, GioiTinh=?, DiaChi=?, GhiChu=? WHERE MaKhachHang=?')
            ->execute([$d['HoTen'], $d['NgaySinh'] ?: null, $d['GioiTinh'] ?: null, $d['DiaChi'] ?: null, $d['GhiChu'] ?? null, $id]);
    }

    public static function count(): int { return (int)db()->query('SELECT COUNT(*) FROM KhachHang')->fetchColumn(); }
}
