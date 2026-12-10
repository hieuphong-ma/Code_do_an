
<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$sp = get_product($pdo, $id);

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ================================
   GIAO DIỆN CHI TIẾT SẢN PHẨM
================================ */

.product-detail-page {
    background: #f8fafc;
    color: #0a0d14;
    min-height: 100vh;
    font-family: 'Be Vietnam Pro', sans-serif;
}

.product-container {
    max-width: 1280px;
    margin: auto;
}

/* Breadcrumb */
.detail-breadcrumb {
    background: #f1f5f9;
    border-bottom: 1px solid #cbd5e1;
}

.detail-breadcrumb a {
    color: #475569;
    text-decoration: none;
}

.detail-breadcrumb a:hover {
    color: #005bbf;
}

.detail-breadcrumb .current {
    color: #0a0d14;
    font-weight: 600;
}

/* Khối sản phẩm */
.product-hero {
    padding: 35px 0;
}

.product-image-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 20px;
    position: relative;
}

.product-main-image {
    width: 100%;
    height: 430px;
    object-fit: contain;
    display: block;
}

.product-image-label {
    position: absolute;
    top: 18px;
    left: 18px;
    background: #0a0d14;
    color: #fff;
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

/* Thông tin sản phẩm */
.detail-category {
    color: #005bbf;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 10px;
    letter-spacing: .4px;
}

.detail-title {
    font-size: 30px;
    font-weight: 700;
    line-height: 1.35;
    color: #0a0d14;
    margin-bottom: 15px;
}

.detail-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.detail-stock {
    color: #15803d;
    font-size: 13px;
    font-weight: 600;
}

.detail-stock.out {
    color: #b91c1c;
}

.detail-sku {
    color: #64748b;
    font-family: monospace;
    font-size: 13px;
}

.detail-description {
    color: #475569;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 20px;
}

/* Giá bán */
.detail-price-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-left: 4px solid #005bbf;
    border-radius: 8px;
    padding: 20px;
    margin: 20px 0;
}

.detail-price-label {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 5px;
}

.detail-price {
    color: #005bbf;
    font-size: 32px;
    font-weight: 700;
    line-height: 1.3;
}

.detail-price-note {
    color: #64748b;
    font-size: 12px;
    margin-top: 5px;
}

/* Thông tin nhanh */
.detail-section-title {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 13px;
}

.detail-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 13px 15px;
    margin-bottom: 8px;
    font-size: 13px;
}

.detail-info-row span {
    color: #475569;
}

.detail-info-row strong {
    color: #0a0d14;
    text-align: right;
}

/* Số lượng */
.detail-quantity {
    max-width: 150px;
}

/* Nút chức năng */
.detail-actions {
    display: flex;
    gap: 10px;
    margin-top: 22px;
}

.detail-actions .btn {
    min-height: 48px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 5px;
}

.detail-add-cart {
    flex: 1;
    background: #005bbf;
    border-color: #005bbf;
}

.detail-add-cart:hover {
    background: #0369a1;
    border-color: #0369a1;
}

/* Chính sách */
.detail-policy {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 17px;
    margin-top: 22px;
}

.detail-policy p {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #475569;
    font-size: 13px;
    margin-bottom: 12px;
}

.detail-policy p:last-child {
    margin-bottom: 0;
}

.detail-policy i {
    color: #005bbf;
    font-size: 17px;
}

/* Khu vực thông số */
.detail-spec-area {
    background: #f1f5f9;
    border-top: 1px solid #cbd5e1;
    padding: 40px 0;
}

.detail-heading {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 8px;
}

.detail-subheading {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 22px;
}

.detail-spec-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 22px;
}

.detail-spec-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 14px 0;
    border-bottom: 1px solid #e2e8f0;
    font-size: 13px;
}

.detail-spec-row:last-child {
    border-bottom: none;
}

.detail-spec-row span {
    color: #64748b;
}

.detail-spec-row strong {
    color: #0a0d14;
    text-align: right;
    max-width: 65%;
    overflow-wrap: anywhere;
}

/* Thông tin mua hàng */
.detail-purchase-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 22px;
    height: 100%;
}

.detail-purchase-card h5 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 15px;
}

.detail-purchase-card p {
    color: #475569;
    font-size: 13px;
    line-height: 1.7;
}

.detail-purchase-item {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 13px;
    margin-bottom: 14px;
}

.detail-purchase-item i {
    color: #15803d;
    font-size: 17px;
}

/* Mô tả chi tiết */
.detail-description-area {
    padding: 35px 0 50px;
}

.detail-description-card {
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 25px;
}

.detail-description-content {
    color: #475569;
    font-size: 14px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}

/* Responsive */
@media (max-width: 991px) {
    .product-main-image {
        height: 350px;
    }

    .detail-title {
        font-size: 25px;
    }

    .detail-info-column {
        margin-top: 15px;
    }
}

@media (max-width: 767px) {
    .product-hero {
        padding: 20px 0;
    }

    .product-main-image {
        height: 280px;
    }

    .detail-title {
        font-size: 23px;
    }

    .detail-price {
        font-size: 27px;
    }

    .detail-actions {
        flex-direction: column;
    }

    .detail-actions .btn {
        width: 100%;
    }

    .detail-heading {
        font-size: 21px;
    }

    .detail-spec-card,
    .detail-purchase-card,
    .detail-description-card {
        padding: 16px;
    }

    .detail-spec-row {
        align-items: flex-start;
        gap: 12px;
    }
}
</style>

<div class="product-detail-page">

<?php if (!$sp): ?>

    <div class="container py-5">
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Sản phẩm không tồn tại hoặc đã bị ẩn.
        </div>

        <a href="/shop_laptop_phukien/"
           class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>
            Quay lại trang chủ
        </a>
    </div>

<?php else: ?>

    <?php
    $soLuong = (int)($sp['SoLuongTon'] ?? 0);

    $img = !empty($sp['HinhAnh'])
        ? '/shop_laptop_phukien/' . ltrim($sp['HinhAnh'], '/')
        : '/shop_laptop_phukien/assets/images/no-image.jpg';

    $tenDanhMuc = $sp['TenDanhMuc'] ?? 'Chưa phân loại';
    $tenSanPham = $sp['TenSanPham'] ?? 'Sản phẩm';
    $maSKU = $sp['MaSKU'] ?? 'Chưa cập nhật';
    $moTa = $sp['MoTa'] ?? '';
    ?>

    <!-- BREADCRUMB -->
    <div class="detail-breadcrumb">
        <div class="container product-container px-3 py-3">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">

                    <li class="breadcrumb-item">
                        <a href="/shop_laptop_phukien/">
                            <i class="bi bi-house-door me-1"></i>
                            Trang chủ
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="/shop_laptop_phukien/">
                            Sản phẩm
                        </a>
                    </li>

                    <li class="breadcrumb-item active current"
                        aria-current="page">
                        <?= e($tenSanPham) ?>
                    </li>

                </ol>
            </nav>

        </div>
    </div>

    <!-- THÔNG TIN SẢN PHẨM -->
    <section class="product-hero">

        <div class="container product-container px-3">

            <div class="row g-4 align-items-start">

                <!-- CỘT ẢNH -->
                <div class="col-lg-6">

                    <div class="product-image-card">

                        <span class="product-image-label">
                            <i class="bi bi-patch-check me-1"></i>
                            Sản phẩm chính hãng
                        </span>

                        <img
                            src="<?= e($img) ?>"
                            alt="<?= e($tenSanPham) ?>"
                            class="product-main-image"
                            onerror="this.onerror=null;this.src='/shop_laptop_phukien/assets/images/no-image.jpg';"
                        >

                    </div>

                </div>

                <!-- CỘT THÔNG TIN -->
                <div class="col-lg-6 detail-info-column">

                    <div class="detail-category">
                        <?= e($tenDanhMuc) ?>
                    </div>

                    <h1 class="detail-title">
                        <?= e($tenSanPham) ?>
                    </h1>

                    <div class="detail-meta">

                        <span class="detail-stock <?= $soLuong <= 0 ? 'out' : '' ?>">

                            <i class="bi <?= $soLuong > 0
                                ? 'bi-check-circle-fill'
                                : 'bi-x-circle-fill' ?> me-1"></i>

                            <?= $soLuong > 0
                                ? 'Còn ' . $soLuong . ' sản phẩm'
                                : 'Sản phẩm đã hết hàng' ?>

                        </span>

                        <span class="detail-sku">
                            SKU: <?= e($maSKU) ?>
                        </span>

                    </div>

                    <p class="detail-description">
                        <?= nl2br(e($moTa ?: 'Sản phẩm hiện chưa có mô tả.')) ?>
                    </p>

                    <!-- GIÁ BÁN -->
                    <div class="detail-price-card">

                        <div class="detail-price-label">
                            Giá bán chính hãng
                        </div>

                        <div class="detail-price">
                            <?= format_price($sp['GiaBan']) ?>
                        </div>

                        <div class="detail-price-note">
                            Giá bán theo thông tin quản lý của cửa hàng.
                        </div>

                    </div>

                    <!-- THÔNG TIN NHANH -->
                    <h5 class="detail-section-title">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Thông tin sản phẩm
                    </h5>

                    <div class="detail-info-row">
                        <span>
                            <i class="bi bi-upc-scan text-primary me-2"></i>
                            Mã SKU
                        </span>

                        <strong><?= e($maSKU) ?></strong>
                    </div>

                    <div class="detail-info-row">
                        <span>
                            <i class="bi bi-tags text-primary me-2"></i>
                            Danh mục
                        </span>

                        <strong><?= e($tenDanhMuc) ?></strong>
                    </div>

                    <div class="detail-info-row">
                        <span>
                            <i class="bi bi-box-seam text-primary me-2"></i>
                            Số lượng tồn kho
                        </span>

                        <strong><?= $soLuong ?></strong>
                    </div>

                    <!-- THÊM GIỎ HÀNG -->
                    <?php if ($soLuong > 0): ?>

                        <form action="/shop_laptop_phukien/cart_action.php"
                              method="POST">

                            <input type="hidden"
                                   name="action"
                                   value="add">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$sp['MaSanPham'] ?>">

                            <div class="mt-3">

                                <label class="form-label fw-semibold small">
                                    Chọn số lượng
                                </label>

                                <input
                                    type="number"
                                    name="soluong"
                                    class="form-control detail-quantity"
                                    value="1"
                                    min="1"
                                    max="<?= $soLuong ?>"
                                    required
                                >

                            </div>

                            <div class="detail-actions">

                                <button type="submit"
                                        class="btn btn-primary detail-add-cart">

                                    <i class="bi bi-cart-plus me-2"></i>
                                    Thêm vào giỏ hàng

                                </button>

                                <a href="/shop_laptop_phukien/"
                                   class="btn btn-outline-secondary">

                                    <i class="bi bi-arrow-left me-1"></i>
                                    Tiếp tục mua sắm

                                </a>

                            </div>

                        </form>

                    <?php else: ?>

                        <button type="button"
                                class="btn btn-secondary w-100 mt-4"
                                disabled>

                            <i class="bi bi-cart-x me-2"></i>
                            Sản phẩm đã hết hàng

                        </button>

                    <?php endif; ?>

                    <!-- CHÍNH SÁCH -->
                    <div class="detail-policy">

                        <p>
                            <i class="bi bi-shield-check"></i>
                            Chính sách bảo hành theo quy định của cửa hàng.
                        </p>

                        <p>
                            <i class="bi bi-tools"></i>
                            Hỗ trợ khách hàng trong quá trình sử dụng.
                        </p>

                        <p>
                            <i class="bi bi-truck"></i>
                            Hỗ trợ giao hàng và kiểm tra đơn hàng.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- THÔNG SỐ KỸ THUẬT -->
    <section class="detail-spec-area">

        <div class="container product-container px-3">

            <div class="mb-4">

                <h2 class="detail-heading">
                    Thông số kỹ thuật chi tiết
                </h2>

                <p class="detail-subheading">
                    Thông tin sản phẩm được lấy từ dữ liệu quản lý của cửa hàng.
                </p>

            </div>

            <div class="row g-4">

                <!-- BẢNG THÔNG SỐ -->
                <div class="col-lg-8">

                    <div class="detail-spec-card">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-list-check text-primary me-2"></i>
                            Thông tin cơ bản
                        </h5>

                        <div class="detail-spec-row">
                            <span>Tên sản phẩm</span>
                            <strong><?= e($tenSanPham) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Mã sản phẩm (SKU)</span>
                            <strong><?= e($maSKU) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Danh mục</span>
                            <strong><?= e($tenDanhMuc) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Giá bán</span>
                            <strong class="text-primary">
                                <?= format_price($sp['GiaBan']) ?>
                            </strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Số lượng tồn kho</span>
                            <strong><?= $soLuong ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Trạng thái</span>

                            <strong class="<?= $soLuong > 0
                                ? 'text-success'
                                : 'text-danger' ?>">

                                <?= $soLuong > 0
                                    ? 'Còn hàng'
                                    : 'Hết hàng' ?>

                            </strong>
                        </div>

                    </div>

                </div>

                <!-- THÔNG TIN MUA HÀNG -->
                <div class="col-lg-4">

                    <div class="detail-purchase-card">

                        <h5>
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            Thông tin mua hàng
                        </h5>

                        <p>
                            Giá bán và số lượng sản phẩm được lấy trực tiếp
                            từ dữ liệu quản lý của cửa hàng.
                        </p>

                        <hr>

                        <div class="detail-purchase-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Thông tin sản phẩm rõ ràng
                        </div>

                        <div class="detail-purchase-item">
                            <i class="bi bi-cart-check-fill"></i>
                            Hỗ trợ đặt hàng trực tuyến
                        </div>

                        <div class="detail-purchase-item mb-0">
                            <i class="bi bi-headset"></i>
                            Hỗ trợ khách hàng
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- MÔ TẢ CHI TIẾT -->
    <section class="detail-description-area">

        <div class="container product-container px-3">

            <h2 class="detail-heading mb-3">
                <i class="bi bi-card-text text-primary me-2"></i>
                Mô tả chi tiết sản phẩm
            </h2>

            <div class="detail-description-card">

                <?php if (!empty($moTa)): ?>

                    <div class="detail-description-content">
                        <?= nl2br(e($moTa)) ?>
                    </div>

                <?php else: ?>

                    <p class="text-muted mb-0">
                        Sản phẩm hiện chưa có mô tả chi tiết.
                    </p>

                <?php endif; ?>

            </div>

        </div>
    </section>
<?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>