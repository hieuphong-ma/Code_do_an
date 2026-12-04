<?php
class NhanVien
{
    public static function byAccount(int $accountId): ?array
    {
        $s = db()->prepare('SELECT * FROM NhanVien WHERE MaTaiKhoan = ?');
        $s->execute([$accountId]);
        return $s->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT n.*, t.TenDangNhap, t.Email, t.SoDienThoai, t.VaiTro FROM NhanVien n
                            JOIN TaiKhoan t ON t.MaTaiKhoan = n.MaTaiKhoan WHERE n.MaNhanVien = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function all(): array
    {
        return db()->query('SELECT n.*, t.TenDangNhap, t.Email, t.SoDienThoai, t.VaiTro, t.TrangThai AS TrangThaiTK
                            FROM NhanVien n JOIN TaiKhoan t ON t.MaTaiKhoan = n.MaTaiKhoan ORDER BY n.MaNhanVien DESC')->fetchAll();
    }

    public static function createFor(int $accountId, string $name, ?string $position = null, ?string $joined = null, ?string $address = null): int
    {
        db()->prepare('INSERT INTO NhanVien (MaTaiKhoan, HoTen, ChucVu, NgayVaoLam, DiaChi) VALUES (?,?,?,?,?)')
            ->execute([$accountId, $name, $position, $joined ?: date('Y-m-d'), $address]);
        return (int)db()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        db()->prepare('UPDATE NhanVien SET HoTen=?, ChucVu=?, NgayVaoLam=?, DiaChi=?, TrangThai=? WHERE MaNhanVien=?')
            ->execute([$d['HoTen'], $d['ChucVu'] ?: null, $d['NgayVaoLam'] ?: null, $d['DiaChi'] ?: null, $d['TrangThai'], $id]);
    }
}
