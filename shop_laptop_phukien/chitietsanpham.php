
<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$sp = get_product($pdo, $id);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">

    <?php if (!$sp): ?>

        <div class="alert alert-warning">
            Sản phẩm không tồn tại hoặc đã bị ẩn.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <div class="col-md-6">

                <?php
                $img = !empty($sp['HinhAnh'])
                    ? '/shop_laptop_phukien/' . ltrim($sp['HinhAnh'], '/')
                    : '';
                ?>

                <?php if ($img): ?>

                    <img src="<?= e($img) ?>"
                         class="img-fluid rounded shadow-sm bg-white p-3"
                         style="width:100%;height:400px;object-fit:contain"
                         alt="<?= e($sp['TenSanPham']) ?>"
                         onerror="this.onerror=null;this.src='/shop_laptop_phukien/assets/images/no-image.jpg';">

                <?php else: ?>

                    <img src="/shop_laptop_phukien/assets/images/no-image.jpg"
                         class="img-fluid rounded shadow-sm bg-white p-3"
                         style="width:100%;height:400px;object-fit:contain"
                         alt="Không có ảnh">

                <?php endif; ?>

            </div>

            <div class="col-md-6">

                <div class="small text-muted mb-2">
                    <?= e($sp['TenDanhMuc']) ?>
                </div>

                <h2 class="fw-bold">
                    <?= e($sp['TenSanPham']) ?>
                </h2>

                <div class="price fs-3 mt-3">
                    <?= format_price($sp['GiaBan']) ?>
                </div>

                <p class="mt-3">
                    <strong>Mã SKU:</strong>
                    <?= e($sp['MaSKU']) ?>
                </p>

                <p>
                    <strong>Số lượng tồn:</strong>
                    <?= (int)$sp['SoLuongTon'] ?>
                </p>

                <hr>

                <h5>Mô tả sản phẩm</h5>

                <div class="mb-4">
                    <?= nl2br(e($sp['MoTa'] ?? 'Chưa có mô tả')) ?>
                </div>

                <?php if ((int)$sp['SoLuongTon'] > 0): ?>

                    <form action="/shop_laptop_phukien/cart_action.php"
                          method="POST">

                        <input type="hidden"
                               name="action"
                               value="add">

                        <input type="hidden"
                               name="id"
                               value="<?= (int)$sp['MaSanPham'] ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Số lượng
                            </label>

                            <input type="number"
                                   name="soluong"
                                   class="form-control"
                                   value="1"
                                   min="1"
                                   max="<?= (int)$sp['SoLuongTon'] ?>"
                                   required>

                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-lg">

                            <i class="bi bi-cart-plus"></i>
                            Thêm vào giỏ hàng

                        </button>

                    </form>

                <?php else: ?>

                    <button class="btn btn-secondary btn-lg"
                            disabled>

                        Hết hàng

                    </button>

                <?php endif; ?>

            </div>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
