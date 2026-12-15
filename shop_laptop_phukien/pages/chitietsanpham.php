
<?php
require_once __DIR__ . '/../config/app.php';
require_once ROOT_PATH . '/includes/product_card.php';

$id = (int)get('id');
$p = SanPham::find($id, true);

if (!$p) {
    flash('warning', 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.');
    redirect('pages/sanpham.php');
}

$u = current_user();

if (is_post() && post('action') === 'review') {
    csrf_check();
    require_customer();

    $stars = (int)post('sosao');

    if ($stars < 1 || $stars > 5) {
        flash('danger', 'Vui lòng chọn số sao.');
    } elseif (!SanPham::hasPurchased((int)$u['kh_id'], $id)) {
        flash('warning', 'Bạn cần mua và nhận hàng trước khi đánh giá.');
    } else {
        SanPham::saveReview((int)$u['kh_id'], $id, $stars, post('noidung'));
        flash('success', 'Cảm ơn bạn đã đánh giá!');
    }

    redirect('pages/chitietsanpham.php?id=' . $id . '#danhgia');
}

$reviews = SanPham::reviews($id);
$avg = $reviews
    ? round(array_sum(array_column($reviews, 'SoSao')) / count($reviews), 1)
    : 0;

$related = SanPham::relatedByPrice(
    (int)$p['MaDanhMuc'],
    $id,
    (float)$p['GiaBan'],
    0.20,
    4
);

$canReview = $u
    && $u['role'] === 'KHACH_HANG'
    && SanPham::hasPurchased((int)$u['kh_id'], $id);

$pageTitle = $p['TenSanPham'];

include ROOT_PATH . '/includes/header.php';
?>

<style>
/* =================================
   TECHZONE - PRODUCT DETAIL
   WHITE - BLUE - BLACK
================================= */

:root {
    --detail-blue: #0866bd;
    --detail-blue-dark: #064b91;
    --detail-blue-light: #eaf4ff;
    --detail-black: #101828;
    --detail-text: #344054;
    --detail-muted: #667085;
    --detail-border: #e2e8f0;
    --detail-white: #ffffff;
    --detail-bg: #f5f8fc;
}

/* Tổng thể */
.detail-page {
    background: var(--detail-bg);
    color: var(--detail-black);
    min-height: 100vh;
}

.detail-container {
     background: linear-gradient(90deg, #ffffff 0%, #eaf4ff 100%);
    max-width: 1280px;
}

/* Breadcrumb */
.detail-breadcrumb {
    background: linear-gradient(90deg, #ffffff 0%, #eaf4ff 100%);
    border-bottom: 1px solid var(--detail-border);
    padding: 14px 0;
}

.detail-breadcrumb .breadcrumb {
    margin: 0;
    font-size: 13px;
}

.detail-breadcrumb a {
    color: var(--detail-blue);
    text-decoration: none;
    font-weight: 500;
}

.detail-breadcrumb a:hover {
    color: var(--detail-blue-dark);
}

.detail-breadcrumb .active {
    color: var(--detail-black);
    font-weight: 600;
}

/* Khối sản phẩm */
.detail-main {
    padding-top: 30px;
}

.detail-image-card,
.detail-info-card,
.detail-content-card,
.detail-review-card,
.detail-purchase-card {
    border-radius: 20px;
    background: var(--detail-white);
    border: 1px solid var(--detail-border);
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(16, 24, 40, .035);
}

.detail-image-card {
    border-radius: 20px;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.detail-image-card::before {
  border-radius: 20px;
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    top: -100px;
    right: -70px;
    background: linear-gradient(135deg, #bfdbfe, #e0f2fe);
    border-radius: 50%;
    opacity: .6;
}

.detail-image {
    border-radius: 20px;
    position: relative;
    z-index: 1;
    width: 100%;
    height: 420px;
    object-fit: contain;
    display: block;
    transition: transform .35s ease;
}

.detail-image-card:hover .detail-image {
  border-radius: 20px;
    transform: scale(1.035);
}

.detail-image-badge {
  border-radius: 20px;
    position: absolute;
    z-index: 2;
    top: 18px;
    left: 18px;
    background: linear-gradient(135deg, #0866bd, #0284c7);
    color: #fff;
    padding: 7px 13px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 30px;
    box-shadow: 0 4px 12px rgba(8, 102, 189, .2);
}

/* Thông tin sản phẩm */
.detail-info-card {
    padding: 25px;
}

.detail-category {
    display: inline-block;
    background: var(--detail-blue-light);
    color: var(--detail-blue);
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 13px;
}

.detail-title {
    font-size: 29px;
    font-weight: 800;
    line-height: 1.4;
    color: var(--detail-black);
    margin-bottom: 12px;
}

.detail-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 17px;
}

.detail-sku {
    font-family: monospace;
    color: var(--detail-muted);
    font-size: 12px;
}

.detail-stock {
    font-size: 12px;
    font-weight: 700;
    color: #15803d;
}

.detail-stock.out {
    color: #dc2626;
}

/* Sao đánh giá */
.detail-stars {
    color: #f59e0b;
    font-size: 16px;
    letter-spacing: 1px;
}

.detail-rating-text {
    color: var(--detail-muted);
    font-size: 12px;
}

/* Mô tả ngắn */
.detail-short-desc {
    font-size: 13px;
    line-height: 1.8;
    color: var(--detail-text);
    margin-bottom: 20px;
}

/* Giá */
.detail-price-box {
    padding: 20px;
    border-radius: 10px;
    background: linear-gradient(120deg, #eaf4ff 0%, #f5faff 55%, #ffffff 100%);
    border: 1px solid #c9e1fa;
    margin: 20px 0;
}

.detail-price-label {
    font-size: 12px;
    color: var(--detail-muted);
    margin-bottom: 5px;
}

.detail-price {
    color: var(--detail-blue);
    font-size: 34px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.detail-price-note {
    color: var(--detail-muted);
    font-size: 11px;
    margin-top: 5px;
}

/* Thông tin nhanh */
.detail-heading-small {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 13px;
    color: var(--detail-black);
}

.detail-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid var(--detail-border);
    border-radius: 7px;
    margin-bottom: 8px;
    font-size: 12px;
    background: #fff;
    transition: .2s ease;
}

.detail-info-row:hover {
    border-color: #93c5fd;
    background: #f8fbff;
}

.detail-info-row span {
    color: var(--detail-muted);
}

.detail-info-row strong {
    text-align: right;
    color: var(--detail-black);
}

/* Số lượng */
.detail-quantity {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.detail-quantity label {
    font-size: 13px;
    font-weight: 700;
}

.detail-quantity .qty-box {
    margin: 0;
}

/* Nút */
.detail-buttons {
    display: flex;
    gap: 10px;
    margin-top: 17px;
}

.detail-buttons .btn {
    min-height: 47px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
    transition: all .25s ease;
}

.detail-btn-cart {
    flex: 1;
    color: #fff;
    border: none;
    background: linear-gradient(120deg, #0866bd, #0284c7);
    box-shadow: 0 5px 12px rgba(8, 102, 189, .18);
}

.detail-btn-cart:hover {
    color: #fff;
    background: linear-gradient(120deg, #064b91, #0369a1);
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(8, 102, 189, .25);
}

.detail-btn-buy {
    color: var(--detail-blue);
    border: 1px solid var(--detail-blue);
    background: #fff;
}

.detail-btn-buy:hover {
    color: #fff;
    background: var(--detail-blue);
}

/* Chính sách */
.detail-benefits {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid var(--detail-border);
}

.detail-benefit {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 11px;
    color: var(--detail-text);
}

.detail-benefit i {
    color: var(--detail-blue);
    font-size: 18px;
}

/* Khu vực nội dung */
.detail-content-section {
    margin-top: 30px;
    padding-bottom: 30px;
}

.detail-content-card {
    padding: 25px;
}

.detail-section-title {
    font-size: 21px;
    font-weight: 800;
    color: var(--detail-black);
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 2px solid #eaf4ff;
    position: relative;
}

.detail-section-title::after {
    content: "";
    width: 65px;
    height: 3px;
    background: linear-gradient(90deg, #0866bd, #38bdf8);
    position: absolute;
    bottom: -2px;
    left: 0;
    border-radius: 5px;
}

/* Mô tả */
.detail-description {
    font-size: 13px;
    color: var(--detail-text);
    line-height: 1.9;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* Thông số */
.detail-spec-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 14px 15px;
    font-size: 13px;
    border-bottom: 1px solid var(--detail-border);
}

.detail-spec-row:nth-child(even) {
    background: #f7faff;
}

.detail-spec-row:last-child {
    border-bottom: none;
}

.detail-spec-row span {
    color: var(--detail-muted);
}

.detail-spec-row strong {
    color: var(--detail-black);
    text-align: right;
    overflow-wrap: anywhere;
    max-width: 60%;
}

/* Thông tin mua hàng */
.detail-purchase-card {
    padding: 22px;
    height: 100%;
    background: linear-gradient(150deg, #ffffff 0%, #f0f7ff 100%);
}

.detail-purchase-card h5 {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 14px;
}

.detail-purchase-card p {
    color: var(--detail-muted);
    font-size: 12px;
    line-height: 1.8;
}

.detail-purchase-item {
    display: flex;
    gap: 10px;
    align-items: center;
    font-size: 12px;
    color: var(--detail-text);
    margin-bottom: 14px;
}

.detail-purchase-item i {
    color: #15803d;
    font-size: 17px;
}

/* Đánh giá */
.detail-review-card {
    padding: 25px;
}

.detail-review-form {
    background: #f7faff;
    border: 1px solid #dbeafe;
    padding: 18px;
    border-radius: 9px;
}

.detail-review-item {
    padding: 17px 0;
    border-top: 1px solid var(--detail-border);
}

.detail-review-name {
    color: var(--detail-black);
    font-weight: 700;
    font-size: 13px;
}

.detail-review-date {
    color: var(--detail-muted);
    font-size: 11px;
}

/* Sản phẩm liên quan */
.detail-related {
    margin-top: 35px;
}

.detail-related .section-title {
    margin-bottom: 20px;
}

.detail-related .section-title h2 {
    font-size: 22px;
    font-weight: 800;
    color: var(--detail-black);
    position: relative;
    padding-left: 13px;
}

.detail-related .section-title h2::before {
    content: "";
    position: absolute;
    left: 0;
    top: 3px;
    bottom: 3px;
    width: 4px;
    border-radius: 5px;
    background: linear-gradient(#0866bd, #38bdf8);
}

/* Responsive */
@media(max-width: 991px) {
    .detail-image {
        border-radius: 20px;
        height: 350px;
    }

    .detail-title {
        font-size: 24px;
    }

    .detail-info-card {
        padding: 20px;
    }
}

@media(max-width: 767px) {
    .detail-main {
        padding-top: 18px;
    }

    .detail-image {
      border-radius: 20px;
        height: 280px;
    }

    .detail-title {
        font-size: 22px;
    }

    .detail-price {
        font-size: 28px;
    }

    .detail-buttons {
        flex-direction: column;
    }

    .detail-benefits {
        grid-template-columns: 1fr;
    }

    .detail-content-card,
    .detail-review-card {
        padding: 17px;
    }

    .detail-section-title {
        font-size: 19px;
    }

    .detail-spec-row {
        align-items: flex-start;
    }
}
</style>

<div class="detail-page">

    <!-- BREADCRUMB -->
    <div class="detail-breadcrumb">
        <div class="container detail-container">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item">
                        <a href="<?= url() ?>">
                            <i class="bi bi-house-door me-1"></i>
                            Trang chủ
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="<?= url('pages/sanpham.php?danhmuc=' . $p['MaDanhMuc']) ?>">
                            <?= e($p['TenDanhMuc']) ?>
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        <?= e($p['TenSanPham']) ?>
                    </li>

                </ol>
            </nav>

        </div>
    </div>

    <div class="container detail-container">

        <!-- THÔNG TIN SẢN PHẨM -->
        <section class="detail-main">

            <div class="row g-8 align-items-start">

                <!-- ẢNH SẢN PHẨM -->
                <div class="col-lg-6">

                    <div class="detail-image-card">

                        <span class="detail-image-badge">
                            <i class="bi bi-patch-check-fill me-1"></i>
                            SẢN PHẨM CHÍNH HÃNG
                        </span>

                        <img
                            class="detail-image"
                            src="<?= e(product_image($p['HinhAnh'])) ?>"
                            alt="<?= e($p['TenSanPham']) ?>"
                        >
                        <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>

                            <form method="post"
                                  action="<?= url('pages/giohang.php') ?>">

                                <?= csrf_field() ?>

                                <input type="hidden" name="action" value="add">

                                <input type="hidden" name="id" value="<?= $id ?>">

                                <input type="hidden"
                                       name="back"
                                       value="<?= e($_SERVER['REQUEST_URI']) ?>">

                                <div class="detail-quantity">

                                    <label>Chọn số lượng:</label>

                                    <div class="qty-box">
                                        <button type="button" data-step="-">−</button>

                                        <input
                                            type="number"
                                            name="qty"
                                            value="1"
                                            min="1"
                                            max="<?= max(1, (int)$p['SoLuongTon']) ?>"
                                        >

                                        <button type="button" data-step="+">+</button>
                                    </div>

                                </div>

                                <div class="detail-buttons">

                                    <button
                                        type="submit"
                                        class="btn detail-btn-cart"
                                        <?= $p['SoLuongTon'] < 1 ? 'disabled' : '' ?>
                                    >
                                        <i class="bi bi-bag-plus-fill me-2"></i>
                                        Thêm vào giỏ hàng
                                    </button>

                                    <button
                                        type="submit"
                                        name="buynow"
                                        value="1"
                                        class="btn detail-btn-buy"
                                        <?= $p['SoLuongTon'] < 1 ? 'disabled' : '' ?>
                                    >
                                        <i class="bi bi-lightning-charge-fill me-1"></i>
                                        Mua ngay
                                    </button>

                                </div>

                            </form>

                        <?php endif; ?>

                        <!-- CHÍNH SÁCH -->
                        <div class="detail-benefits">

                            <div class="detail-benefit">
                                <i class="bi bi-shield-check"></i>
                                Hàng chính hãng
                            </div>

                            <div class="detail-benefit">
                                <i class="bi bi-truck"></i>
                                Giao hàng toàn quốc
                            </div>

                            <div class="detail-benefit">
                                <i class="bi bi-headset"></i>
                                Hỗ trợ khách hàng
                            </div>

                            <div class="detail-benefit">
                                <i class="bi bi-credit-card"></i>
                                Thanh toán tiện lợi
                            </div>

                        </div>
                    </div>
                  
                </div>

                <!-- THÔNG TIN -->
                <div class="col-lg-6">

                    <div class="detail-info-card">

                        <div class="detail-category">
                            <i class="bi bi-tag-fill me-1"></i>
                            <?= e($p['TenDanhMuc']) ?>
                        </div>

                        <h1 class="detail-title">
                            <?= e($p['TenSanPham']) ?>
                        </h1>

                        <div class="detail-meta">

                            <span class="detail-sku">
                                SKU: <?= e($p['MaSKU']) ?>
                            </span>

                            <span class="detail-stock <?= $p['SoLuongTon'] < 1 ? 'out' : '' ?>">

                                <i class="bi <?= $p['SoLuongTon'] > 0
                                    ? 'bi-check-circle-fill'
                                    : 'bi-x-circle-fill' ?> me-1"></i>

                                <?= $p['SoLuongTon'] > 0
                                    ? 'Còn hàng'
                                    : 'Tạm hết hàng' ?>

                            </span>

                        </div>

                        <?php if ($reviews): ?>
                            <div class="mb-3">

                                <span class="detail-stars">
                                    <?= str_repeat('★', (int)round($avg)) ?>
                                    <?= str_repeat('☆', 5 - (int)round($avg)) ?>
                                </span>

                                <span class="detail-rating-text">
                                    <?= $avg ?>/5 · <?= count($reviews) ?> đánh giá
                                </span>

                            </div>
                        <?php endif; ?>

                        <div class="detail-price-box">

                            <div class="detail-price-label">
                                GIÁ BÁN CHÍNH HÃNG
                            </div>

                            <?php $gg = GiamGia::info($p); ?>
                            <div class="detail-price">
                                <?php if ($gg): ?>
                                    <?= money($gg['gia_ban']) ?>
                                    <small class="text-muted ms-2" style="font-size:1rem;font-weight:400;"><s><?= money($gg['gia_goc']) ?></s></small>
                                    <span class="badge text-bg-danger ms-2" style="font-size:.85rem;">-<?= GiamGia::fmtPct($gg['phan_tram']) ?>%</span>
                                <?php else: ?>
                                    <?= money($p['GiaBan']) ?>
                                <?php endif; ?>
                            </div>
                            <?php if ($gg): ?>
                                <div class="text-danger fw-semibold small mt-1">
                                    Giảm giá còn <?= (int)$gg['ngay_con_lai'] ?> ngày<?= $gg['moc_ke_tiep'] !== null ? ', sau đó giảm ' . GiamGia::fmtPct($gg['moc_ke_tiep']) . '%' : '' ?>.
                                </div>
                            <?php endif; ?>

                            <div class="detail-price-note">
                                Giá bán theo dữ liệu quản lý của cửa hàng.
                            </div>

                        </div>

                        <h5 class="detail-heading-small">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i>
                            Thông tin sản phẩm
                        </h5>

                        <div class="detail-info-row">
                            <span>Mã sản phẩm</span>
                            <strong><?= e($p['MaSKU']) ?></strong>
                        </div>

                        <div class="detail-info-row">
                            <span>Danh mục</span>
                            <strong><?= e($p['TenDanhMuc']) ?></strong>
                        </div>

                        <div class="detail-info-row">
                            <span>Số lượng tồn kho</span>
                            <strong class="<?= $p['SoLuongTon'] > 0 ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($p['SoLuongTon']) ?> sản phẩm
                            </strong>
                        </div>

                        

                    </div>

                </div>
      
                        
             

            </div>

        </section>

        <!-- MÔ TẢ SẢN PHẨM -->
        <section class="detail-content-section">

            <div class="detail-content-card">

                <h2 class="detail-section-title">
                    <i class="bi bi-card-text text-primary me-2"></i>
                    Mô tả sản phẩm
                </h2>

                <div class="detail-description">
                    <?= $p['MoTa'] ? e($p['MoTa']) : 'Sản phẩm hiện đang được cập nhật mô tả.' ?>
                </div>

            </div>

        </section>

        <!-- THÔNG SỐ VÀ THÔNG TIN MUA HÀNG -->
        <section class="detail-content-section">

            <div class="row g-4">

                <div class="col-lg-8">

                    <div class="detail-content-card h-100">

                        <h2 class="detail-section-title">
                            <i class="bi bi-list-check text-primary me-2"></i>
                            Thông số và thông tin sản phẩm
                        </h2>

                        <div class="detail-spec-row">
                            <span>Tên sản phẩm</span>
                            <strong><?= e($p['TenSanPham']) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Mã SKU</span>
                            <strong><?= e($p['MaSKU']) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Danh mục</span>
                            <strong><?= e($p['TenDanhMuc']) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Giá bán</span>
                            <strong class="text-primary">
                                <?= money(GiamGia::price($p)) ?>
                            </strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Số lượng tồn kho</span>
                            <strong><?= number_format($p['SoLuongTon']) ?></strong>
                        </div>

                        <div class="detail-spec-row">
                            <span>Trạng thái</span>
                            <strong class="<?= $p['SoLuongTon'] > 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $p['SoLuongTon'] > 0 ? 'Còn hàng' : 'Hết hàng' ?>
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="detail-purchase-card">

                        <h5>
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            Thông tin mua hàng
                        </h5>

                        <p>
                            Sản phẩm được quản lý trực tiếp trên hệ thống.
                            Giá bán và số lượng tồn kho được cập nhật theo
                            dữ liệu của cửa hàng.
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

                        <div class="detail-purchase-item">
                            <i class="bi bi-truck"></i>
                            Hỗ trợ giao hàng
                        </div>

                        <div class="detail-purchase-item mb-0">
                            <i class="bi bi-headset"></i>
                            Hỗ trợ khách hàng
                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ĐÁNH GIÁ -->
        <section class="detail-content-section" id="danhgia">

            <div class="detail-review-card">

                <h2 class="detail-section-title">
                    <i class="bi bi-star-fill text-warning me-2"></i>
                    Đánh giá từ khách hàng
                </h2>

                <?php if ($reviews): ?>

                    <div class="mb-4">

                        <span class="detail-stars">
                            <?= str_repeat('★', (int)round($avg)) ?>
                            <?= str_repeat('☆', 5 - (int)round($avg)) ?>
                        </span>

                        <strong class="ms-2">
                            <?= $avg ?>/5
                        </strong>

                        <span class="detail-rating-text">
                            (<?= count($reviews) ?> đánh giá)
                        </span>

                    </div>

                <?php endif; ?>

                <?php if ($canReview): ?>

                    <form method="post" class="detail-review-form mb-4">

                        <?= csrf_field() ?>

                        <input type="hidden" name="action" value="review">

                        <div class="mb-3">

                            <label class="form-label fw-bold small">
                                Chọn số sao
                            </label>

                            <select class="form-select form-select-sm w-auto"
                                    name="sosao">

                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>">
                                        <?= $i ?> sao
                                    </option>
                                <?php endfor; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold small">
                                Nội dung đánh giá
                            </label>

                            <textarea
                                class="form-control"
                                name="noidung"
                                rows="3"
                                placeholder="Chia sẻ trải nghiệm của bạn..."
                            ></textarea>

                        </div>

                        <button class="btn detail-btn-cart px-4 py-2">
                            <i class="bi bi-send me-1"></i>
                            Gửi đánh giá
                        </button>

                    </form>

                <?php elseif (!$u): ?>

                    <p class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Đăng nhập và mua hàng để đánh giá sản phẩm.
                    </p>

                <?php endif; ?>

                <?php foreach ($reviews as $r): ?>

                    <div class="detail-review-item">

                        <div class="d-flex align-items-center flex-wrap gap-2">

                            <span class="detail-review-name">
                                <i class="bi bi-person-circle text-primary me-1"></i>
                                <?= e($r['HoTen']) ?>
                            </span>

                            <span class="detail-stars small">
                                <?= str_repeat('★', (int)$r['SoSao']) ?>
                                <?= str_repeat('☆', 5 - (int)$r['SoSao']) ?>
                            </span>

                            <span class="detail-review-date">
                                <?= date('d/m/Y', strtotime($r['NgayDanhGia'])) ?>
                            </span>

                        </div>

                        <?php if ($r['NoiDung']): ?>
                            <p class="mb-0 mt-2 small">
                                <?= e($r['NoiDung']) ?>
                            </p>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php if (!$reviews): ?>

                    <p class="text-muted small mb-0">
                        Chưa có đánh giá nào cho sản phẩm này.
                    </p>

                <?php endif; ?>

            </div>

        </section>

        <!-- SẢN PHẨM LIÊN QUAN -->
        <?php if ($related): ?>

            <section class="detail-related">

                <div class="section-title">
                    <h2>
                        Sản phẩm liên quan
                    </h2>
                </div>

                                <div class="row g-3">

                    <?php foreach ($related as $r): ?>
                        <!-- Bọc thẻ sản phẩm trong cột của Bootstrap -->
                        <div class="col-6 col-md-4 col-xl-3">
                            <?php product_card($r); ?>
                        </div>
                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

    </div>

</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
