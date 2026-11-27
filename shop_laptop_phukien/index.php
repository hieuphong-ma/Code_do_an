
<?php
require_once __DIR__ . '/includes/functions.php';

$danhmuc = get_categories($pdo);
$sanpham = get_products($pdo, 8);

require_once __DIR__ . '/includes/header.php';
?>

<!-- BANNER -->

<section class="hero">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1 class="display-5 fw-bold">
                    PHONG COMPUTER
                </h1>

                <h3>
                    Công nghệ cho mọi nhu cầu
                </h3>

                <p class="mt-3">
                    Laptop, máy tính và phụ kiện công nghệ
                    dành cho học tập, làm việc và giải trí.
                </p>

                <a href="/shop_laptop_phukien/sanpham.php"
                   class="btn btn-light btn-lg mt-3">

                    <i class="bi bi-bag"></i>
                    Khám phá sản phẩm

                </a>

            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">

                <i class="bi bi-laptop"
                   style="font-size:180px"></i>

            </div>

        </div>

    </div>
</section>

<!-- DANH MỤC -->

<div class="container mt-5">

    <h3 class="fw-bold mb-4">
        <i class="bi bi-grid"></i>
        Danh mục sản phẩm
    </h3>

    <div class="row g-3">

        <?php foreach ($danhmuc as $dm): ?>

            <div class="col-6 col-md-4 col-lg-3">

                <a href="/shop_laptop_phukien/sanpham.php?danhmuc=<?= (int)$dm['MaDanhMuc'] ?>"
                   class="text-decoration-none text-dark">

                    <div class="card category-box h-100">

                        <div class="card-body text-center">

                            <i class="bi bi-box-seam text-primary"
                               style="font-size:35px"></i>

                            <h6 class="mt-3 fw-bold">
                                <?= e($dm['TenDanhMuc']) ?>
                            </h6>

                        </div>

                    </div>

                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- SẢN PHẨM -->

<section class="container mt-5" id="sanpham">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold">
            <i class="bi bi-stars"></i>
            Sản phẩm mới
        </h3>

        <a href="/shop_laptop_phukien/sanpham.php"
           class="btn btn-outline-primary">

            Xem tất cả
            <i class="bi bi-arrow-right"></i>

        </a>

    </div>

    <div class="row g-4">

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

                        <div class="small text-muted mb-2">
                            <?= e($sp['TenDanhMuc']) ?>
                        </div>

                        <h6 class="card-title">
                            <?= e($sp['TenSanPham']) ?>
                        </h6>

                        <div class="price mb-2">
                            <?= format_price($sp['GiaBan']) ?>
                        </div>

                        <div class="small text-muted mb-3">
                            Còn <?= (int)$sp['SoLuongTon'] ?> sản phẩm
                        </div>

                        <a href="/shop_laptop_phukien/chitietsanpham.php?id=<?= (int)$sp['MaSanPham'] ?>"
                           class="btn btn-outline-primary mt-auto">

                            <i class="bi bi-eye"></i>
                            Chi tiết

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- LỢI ÍCH -->

<section class="container mt-5 mb-5">

    <div class="row g-3">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-shield-check text-primary"
                       style="font-size:40px"></i>

                    <h5 class="mt-3">
                        Sản phẩm chất lượng
                    </h5>

                    <p class="text-muted">
                        Đa dạng thiết bị và phụ kiện công nghệ.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-truck text-primary"
                       style="font-size:40px"></i>

                    <h5 class="mt-3">
                        Hỗ trợ giao hàng
                    </h5>

                    <p class="text-muted">
                        Hỗ trợ xử lý đơn hàng thuận tiện.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body text-center">

                    <i class="bi bi-headset text-primary"
                       style="font-size:40px"></i>

                    <h5 class="mt-3">
                        Hỗ trợ khách hàng
                    </h5>

                    <p class="text-muted">
                        Hỗ trợ giải đáp thông tin sản phẩm.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
