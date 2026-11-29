<?php
class TaiKhoan
{
    public static function findByLogin(string $id): ?array
    {
        $s = db()->prepare('SELECT * FROM TaiKhoan WHERE TenDangNhap = ? OR Email = ? LIMIT 1');
        $s->execute([$id, $id]);
        return $s->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT * FROM TaiKhoan WHERE MaTaiKhoan = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    /** Kiểm tra trùng TenDangNhap hoặc Email */
    public static function exists(string $field, string $value, int $exceptId = 0): bool
    {
        if (!in_array($field, ['TenDangNhap', 'Email'], true)) return false;
        $s = db()->prepare("SELECT 1 FROM TaiKhoan WHERE $field = ? AND MaTaiKhoan <> ? LIMIT 1");
        $s->execute([$value, $exceptId]);
        return (bool)$s->fetchColumn();
    }

    public static function create(string $user, string $email, string $pass, ?string $phone, string $role = 'KHACH_HANG'): int
    {
        $s = db()->prepare('INSERT INTO TaiKhoan (TenDangNhap, Email, MatKhau, SoDienThoai, VaiTro) VALUES (?,?,?,?,?)');
        $s->execute([$user, $email, password_hash($pass, PASSWORD_DEFAULT), $phone ?: null, $role]);
        return (int)db()->lastInsertId();
    }

    public static function setStatus(int $id, string $status): void
    {
        db()->prepare('UPDATE TaiKhoan SET TrangThai = ? WHERE MaTaiKhoan = ?')->execute([$status, $id]);
    }

    public static function setRole(int $id, string $role): void
    {
        db()->prepare('UPDATE TaiKhoan SET VaiTro = ? WHERE MaTaiKhoan = ?')->execute([$role, $id]);
    }

    public static function setPassword(int $id, string $pass): void
    {
        db()->prepare('UPDATE TaiKhoan SET MatKhau = ? WHERE MaTaiKhoan = ?')
            ->execute([password_hash($pass, PASSWORD_DEFAULT), $id]);
    }

    public static function updateContact(int $id, string $email, ?string $phone): void
    {
        db()->prepare('UPDATE TaiKhoan SET Email = ?, SoDienThoai = ? WHERE MaTaiKhoan = ?')
            ->execute([$email, $phone ?: null, $id]);
    }

    public static function all(string $q = '', string $role = ''): array
    {
        $sql = 'SELECT * FROM TaiKhoan WHERE 1=1'; $p = [];
        if ($q !== '') { $sql .= ' AND (TenDangNhap LIKE ? OR Email LIKE ? OR SoDienThoai LIKE ?)'; array_push($p, "%$q%", "%$q%", "%$q%"); }
        if ($role !== '') { $sql .= ' AND VaiTro = ?'; $p[] = $role; }
        $s = db()->prepare($sql . ' ORDER BY MaTaiKhoan DESC');
        $s->execute($p);
        return $s->fetchAll();
    }
}
