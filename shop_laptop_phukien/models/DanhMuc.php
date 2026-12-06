<?php
class DanhMuc
{
    private static array $cache = [];

    public static function all(bool $onlyVisible = false): array
    {
        if (isset(self::$cache[(int)$onlyVisible])) return self::$cache[(int)$onlyVisible];
        $sql = 'SELECT d.*, (SELECT COUNT(*) FROM SanPham s WHERE s.MaDanhMuc = d.MaDanhMuc AND s.TrangThai = "HIEN") AS SoSP
                FROM DanhMuc d' . ($onlyVisible ? ' WHERE d.TrangThai = "HIEN"' : '') . ' ORDER BY d.TenDanhMuc';
        return self::$cache[(int)$onlyVisible] = db()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT * FROM DanhMuc WHERE MaDanhMuc = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function nameExists(string $name, int $exceptId = 0): bool
    {
        $s = db()->prepare('SELECT 1 FROM DanhMuc WHERE TenDanhMuc = ? AND MaDanhMuc <> ?');
        $s->execute([$name, $exceptId]);
        return (bool)$s->fetchColumn();
    }

    public static function save(array $d, int $id = 0): int
    {
        self::$cache = [];
        if ($id > 0) {
            db()->prepare('UPDATE DanhMuc SET TenDanhMuc=?, MoTa=?, TrangThai=? WHERE MaDanhMuc=?')
                ->execute([$d['TenDanhMuc'], $d['MoTa'] ?: null, $d['TrangThai'], $id]);
            return $id;
        }
        db()->prepare('INSERT INTO DanhMuc (TenDanhMuc, MoTa, TrangThai) VALUES (?,?,?)')
            ->execute([$d['TenDanhMuc'], $d['MoTa'] ?: null, $d['TrangThai']]);
        return (int)db()->lastInsertId();
    }

    public static function productCount(int $id): int
    {
        $s = db()->prepare('SELECT COUNT(*) FROM SanPham WHERE MaDanhMuc = ?');
        $s->execute([$id]);
        return (int)$s->fetchColumn();
    }

    public static function delete(int $id): void
    {
        self::$cache = [];
        db()->prepare('DELETE FROM DanhMuc WHERE MaDanhMuc = ?')->execute([$id]);
    }
}
