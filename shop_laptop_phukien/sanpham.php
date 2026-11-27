
<?php
require_once __DIR__ . '/includes/functions.php';

$danhmuc = get_categories($pdo);

$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['danhmuc'] ?? 0);

$sql = "
    SELECT sp.*, dm.TenDanhMuc
    FROM SanPham sp
    JOIN DanhMuc dm
        ON sp.MaDanhMuc = dm.MaDanhMuc
    WHERE sp.TrangThai = 'HIEN'
      AND dm.TrangThai = 'HIEN'
";

$params = [];

if ($search !== '') {
    $sql .= " AND sp.TenSanPham LIKE ?";
    $params[] = '%' . $search . '%';
}

if ($category > 0) {
    $sql .= " AND sp.MaDanhMuc = ?";
    $params[] = $category;
}

$sql .= " ORDER BY sp.MaSanPham DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$sanpham = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">

    <h2 class="fw-bold mb-4">
        <i class="bi bi-grid"></i>
        Danh sách sản phẩm
    </h2>

    <!-- TÌM KIẾM -->

    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-6">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Tìm kiếm sản phẩm..."
                   value="<?= e($search) ?>">

        </div>

        <div class="col-md-4">

            <select name="danhmuc"
                    class="form-select">

                <option value="0">
                    Tất cả danh mục
                </option>

                <?php foreach ($danhmuc as $dm): ?>

                    <option value="<?= (int)$dm['MaDanhMuc'] ?>"
                        <?= $category == $dm['MaDanhMuc'] ? 'selected' : '' ?>>

                        <?= e($dm['TenDanhMuc']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-2">

            <button class="btn btn-primary w-100">

                <i class="bi bi-search"></i>
                Tìm kiếm

            </button>

        </div>

    </form>

    <!-- DANH SÁCH -->

    <div class="row g-4">

        <?php if (count($sanpham) > 0): ?>

            <?php foreach ($sanpham as $sp): ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="card product-card">

                        <?php
                        $img = !empty($sp['HinhAnh'])
                            ? '/shop_laptop_phukien/' . ltrim($sp['HinhAnh'], '/')
                            : '';
                        ?>

                        <?php if ($img): ?>

                            <img src="<?= e($img) ?>"
                                 class="product-image"
                                 alt="<?= e($sp['TenSanPham']) ?>"
                                 onerror="this.onerror=null;this.src='/shop_laptop_phukien/assets/images/no-image.jpg';">

                        <?php else: ?>

                            <img src="/shop_laptop_phukien/assets/images/no-image.jpg"
                                 class="product-image"
                                 alt="Không có ảnh">

                        <?php endif; ?>

                        <div class="card-body">

                            <div class="small text-muted">
                                <?= e($sp['TenDanhMuc']) ?>
                            </div>

                            <h6 class="card-title mt-2">
                                <?= e($sp['TenSanPham']) ?>
                            </h6>

                            <div class="price">
                                <?= format_price($sp['GiaBan']) ?>
                            </div>

                            <p class="small text-muted mt-2">
                                Tồn kho: <?= (int)$sp['SoLuongTon'] ?>
                            </p>

                            <a href="/shop_laptop_phukien/chitietsanpham.php?id=<?= (int)$sp['MaSanPham'] ?>"
                               class="btn btn-outline-primary mt-auto">

                                <i class="bi bi-eye"></i>
                                Xem chi tiết

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="alert alert-warning text-center">
                    Không tìm thấy sản phẩm phù hợp.
                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
