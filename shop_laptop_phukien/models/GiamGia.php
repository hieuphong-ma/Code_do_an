<?php
/**
 * Giảm giá sản phẩm theo mốc giảm dần.
 * Ví dụ bắt đầu 01/12: 30% trong 3 ngày -> 20% trong 5 ngày -> 10% trong 7 ngày -> hết khuyến mãi.
 * Dữ liệu: bảng giamgiasanpham (các mốc) + cột sanpham.GiamGiaBatDau (ngày bắt đầu).
 * Nếu chưa chạy database/giam_gia.sql, mọi hàm đọc đều trả về "không có giảm giá" nên website vẫn chạy bình thường.
 */
class GiamGia
{
    public const MAX_TIERS = 10;
    private static ?array $cache = null;

    /** Nạp một lần toàn bộ mốc giảm giá của mọi sản phẩm (bảng nhỏ nên tránh truy vấn lặp theo từng thẻ sản phẩm). */
    private static function all(): array
    {
        if (self::$cache !== null) return self::$cache;
        self::$cache = [];
        try {
            $q = db()->query('SELECT MaSanPham, PhanTram, SoNgay FROM giamgiasanpham ORDER BY MaSanPham, ThuTu');
            foreach ($q as $r) {
                self::$cache[(int)$r['MaSanPham']][] = ['PhanTram' => (float)$r['PhanTram'], 'SoNgay' => (int)$r['SoNgay']];
            }
        } catch (Throwable $e) {
            // chưa tạo bảng giamgiasanpham
        }
        return self::$cache;
    }

    /** Các mốc của một sản phẩm: [['PhanTram' => 30.0, 'SoNgay' => 3], ...] theo thứ tự chạy. */
    public static function tiers(int $id): array
    {
        return self::all()[$id] ?? [];
    }

    /** Hiển thị 30.00 -> "30", 12.50 -> "12.5" */
    public static function fmtPct(float $p): string
    {
        return rtrim(rtrim(number_format($p, 2, '.', ''), '0'), '.');
    }

    /**
     * Mốc giảm giá đang chạy hôm nay của một dòng sản phẩm (cần MaSanPham, GiaBan, GiamGiaBatDau).
     * Trả về null nếu chưa bắt đầu, đã hết hạn hoặc không cấu hình.
     */
    public static function info(array $sp): ?array
    {
        $start = $sp['GiamGiaBatDau'] ?? null;
        $tiers = self::tiers((int)($sp['MaSanPham'] ?? 0));
        if (!$start || !$tiers) return null;

        try {
            $d0 = new DateTimeImmutable($start);
        } catch (Throwable $e) {
            return null;
        }
        $today = new DateTimeImmutable('today');
        if ($today < $d0) return null;

        $gia  = (float)($sp['GiaGoc'] ?? $sp['GiaBan'] ?? 0);   // GiaGoc có khi dòng đã qua apply()
        $day  = (int)$d0->diff($today)->days;                    // 0 = ngày bắt đầu
        $from = 0;
        foreach ($tiers as $i => $t) {
            $to = $from + $t['SoNgay'];
            if ($day < $to) {
                return [
                    'phan_tram'    => $t['PhanTram'],
                    'gia_goc'      => $gia,
                    'gia_ban'      => round($gia * (1 - $t['PhanTram'] / 100)),
                    'ngay_con_lai' => $to - $day,                // tính cả hôm nay
                    'moc'          => $i + 1,
                    'tong_moc'     => count($tiers),
                    'moc_ke_tiep'  => $tiers[$i + 1]['PhanTram'] ?? null,
                ];
            }
            $from = $to;
        }
        return null;
    }

    /** Giá bán thực tế hôm nay (đã trừ giảm giá nếu có). */
    public static function price(array $sp): float
    {
        $i = self::info($sp);
        return $i ? (float)$i['gia_ban'] : (float)($sp['GiaGoc'] ?? $sp['GiaBan'] ?? 0);
    }

    /**
     * Dùng cho giỏ hàng / đơn hàng: ghi đè GiaBan bằng giá đã giảm, giữ giá gốc ở GiaGoc.
     * KHÔNG dùng cho dữ liệu sắp lưu ngược vào bảng sanpham.
     */
    public static function apply(array $sp): array
    {
        $i = self::info($sp);
        if ($i) {
            $sp['GiaGoc']       = $i['gia_goc'];
            $sp['PhanTramGiam'] = $i['phan_tram'];
            $sp['GiaBan']       = $i['gia_ban'];
        }
        return $sp;
    }

    /**
     * Đọc & kiểm tra dữ liệu từ form. Trả về [mốc, ngàyBắtĐầu|null, lỗi|null].
     * Quy tắc: % trong (0;100), số ngày 1..365, % phải giảm dần nghiêm ngặt, tối đa MAX_TIERS mốc.
     */
    public static function parse(array $src): array
    {
        $ps = $src['GiamGia_PhanTram'] ?? [];
        $ns = $src['GiamGia_SoNgay'] ?? [];
        if (!is_array($ps) || !is_array($ns)) return [[], null, 'Dữ liệu giảm giá không hợp lệ.'];
        $ps = array_values($ps);
        $ns = array_values($ns);

        $tiers = [];
        $prev  = INF;
        foreach ($ps as $i => $p) {
            $p = trim((string)$p);
            $n = trim((string)($ns[$i] ?? ''));
            if ($p === '' && $n === '') continue;                 // bỏ qua dòng để trống
            $no = count($tiers) + 1;
            if (!is_numeric($p) || !ctype_digit($n)) return [[], null, "Mốc $no: nhập phần trăm và số ngày hợp lệ."];
            $p = round((float)$p, 2);
            $n = (int)$n;
            if ($p <= 0 || $p >= 100) return [[], null, "Mốc $no: phần trăm giảm phải lớn hơn 0 và nhỏ hơn 100."];
            if ($n < 1 || $n > 365)   return [[], null, "Mốc $no: số ngày phải từ 1 đến 365."];
            if ($p >= $prev)          return [[], null, "Mốc $no: phần trăm giảm phải nhỏ hơn mốc trước (giảm dần)."];
            $tiers[] = ['PhanTram' => $p, 'SoNgay' => $n];
            $prev = $p;
        }
        if (count($tiers) > self::MAX_TIERS) return [[], null, 'Tối đa ' . self::MAX_TIERS . ' mốc giảm giá.'];
        if (!$tiers) return [[], null, null];

        $start = trim((string)($src['GiamGia_BatDau'] ?? ''));
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $start);
        if ($start === '' || !$dt || $dt->format('Y-m-d') !== $start) {
            return [[], null, 'Vui lòng chọn ngày bắt đầu giảm giá.'];
        }
        return [$tiers, $start, null];
    }

    /** Ghi đè toàn bộ lịch giảm giá của sản phẩm (gọi trong transaction của nơi lưu sản phẩm). */
    public static function replace(int $id, array $tiers, ?string $start): void
    {
        $pdo = db();
        $pdo->prepare('DELETE FROM giamgiasanpham WHERE MaSanPham = ?')->execute([$id]);
        $ins = $pdo->prepare('INSERT INTO giamgiasanpham (MaSanPham, ThuTu, PhanTram, SoNgay) VALUES (?,?,?,?)');
        foreach (array_values($tiers) as $i => $t) {
            $ins->execute([$id, $i + 1, $t['PhanTram'], $t['SoNgay']]);
        }
        $pdo->prepare('UPDATE sanpham SET GiamGiaBatDau = ? WHERE MaSanPham = ?')->execute([$tiers ? $start : null, $id]);
        self::$cache = null;
    }
}
