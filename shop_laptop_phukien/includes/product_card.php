<?php
/** Thẻ sản phẩm dùng chung: product_card($row) */
function product_card(array $p): void
{
  
    $stock = (int)($p['SoLuongTon'] ?? 0);
    $out = $stock < 1;
    $u = current_user();
    $link = url('pages/chitietsanpham.php?id=' . $p['MaSanPham']);
    $gg = GiamGia::info($p);   // null nếu không có giảm giá đang chạy
    ?>
    <article class="product-card h-100 d-flex flex-column">
      
      <!-- Ảnh sản phẩm -->
      <a href="<?= $link ?>" class="pc-img-wrap position-relative d-block overflow-hidden rounded-top">
        <img src="<?= e(product_image($p['HinhAnh'])) ?>" 
             alt="<?= e($p['TenSanPham']) ?>" 
             loading="lazy"
             class="w-100 h-100 object-fit-cover">
             
        <?php if ($out): ?>
          <span class="pc-badge-out position-absolute top-0 start-0 m-2">
            <i class="bi bi-x-circle-fill me-1"></i> Hết hàng
          </span>
        <?php endif; ?>

        <?php if ($gg): ?>
          <span class="pc-badge-sale position-absolute top-0 end-0 m-2">-<?= GiamGia::fmtPct($gg['phan_tram']) ?>%</span>
        <?php endif; ?>
      </a>

      <!-- Nội dung thẻ -->
      <div class="pc-body p-3 d-flex flex-column flex-grow-1">
        
        <!-- Danh mục -->
        <div class="pc-cat mb-1 text-truncate"><?= e($p['TenDanhMuc'] ?? 'Sản phẩm') ?></div>

        <!-- Tên sản phẩm -->
        <h3 class="pc-title mb-2">
          <a href="<?= $link ?>" class="text-decoration-none"><?= e($p['TenSanPham']) ?></a>
        </h3>

     
        <!-- Đánh giá -->
        <div class="pc-stars mb-2">
            <?php
            $soDanhGia = (int)($p['SoDanhGia'] ?? 0);
            $sao = (float)($p['Sao'] ?? 0);
            ?>

            <?php if ($soDanhGia > 0): ?>
                <i class="bi bi-star-fill text-warning"></i>
                <span class="fw-bold text-dark">
                    <?= number_format($sao, 1) ?>
                </span>
                <span class="text-muted small">
                    (<?= $soDanhGia ?> đánh giá)
                </span>
            <?php else: ?>
                <span class="text-muted small">Chưa có đánh giá</span>
            <?php endif; ?>
        </div>

        <!-- Tình trạng kho -->
        <div class="pc-stock mb-2">
          <?php if ($out): ?>
            <span class="badge bg-secondary bg-opacity-10 text-secondary">
              <i class="bi bi-slash-circle me-1"></i> Tạm hết hàng
            </span>
          <?php elseif ($stock <= 5): ?>
            <span class="badge bg-danger bg-opacity-10 text-danger">
              <i class="bi bi-exclamation-circle me-1"></i> Chỉ còn <?= number_format($stock) ?>
            </span>
          <?php else: ?>
            <span class="badge bg-success bg-opacity-10 text-success">
              <i class="bi bi-check-circle me-1"></i> Sẵn hàng
            </span>
          <?php endif; ?>
        </div>

        <!-- Giá & Nút mua (đẩy xuống đáy) -->
        <div class="mt-auto pt-2">
          <div class="pc-price mb-2">
            <?php if ($gg): ?>
              <?= money($gg['gia_ban']) ?>
              <small class="pc-old"><?= money($gg['gia_goc']) ?></small>
              <div class="pc-sale-note">Còn <?= (int)$gg['ngay_con_lai'] ?> ngày</div>
            <?php else: ?>
              <?= money($p['GiaBan']) ?>
            <?php endif; ?>
          </div>

          <?php if (!$u || $u['role'] === 'KHACH_HANG'): ?>
            <form method="post" action="<?= url('pages/giohang.php') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="id" value="<?= $p['MaSanPham'] ?>">
              <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI']) ?>">
              <button class="btn pc-btn-cart w-100" <?= $out ? 'disabled' : '' ?>>
                <i class="bi bi-cart-plus me-1"></i> Thêm vào giỏ
              </button>
            </form>
          <?php endif; ?>
        </div>
        
      </div>
    </article>

    <!-- CSS Nội bộ được ép kiểu !important để đè CSS cũ -->
    <style>
      .product-card {
        background: #FFFFFF !important;
        border: 1px solid #E5E9F0 !important;
        border-radius: 14px !important;
        overflow: hidden !important;
        transition: all 0.25s ease !important;
        width: 100% !important; /* Ép thẻ phải rộng bằng cột */
      }
      .product-card:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 12px 24px -8px rgba(10, 102, 194, 0.15) !important;
        border-color: #BFD7F5 !important;
      }
      
      /* Khung ảnh vuông vức */
      .pc-img-wrap {
        aspect-ratio: 1 / 1 !important;
        background: #F7FAFF !important;
        width: 100% !important;
        display: block !important;
      }
      .pc-img-wrap img {
        transition: transform 0.4s ease !important;
        object-fit: cover !important;
      }
      .product-card:hover .pc-img-wrap img {
        transform: scale(1.05) !important;
      }
      
      /* Badge hết hàng */
      .pc-badge-out {
        background: rgba(220, 38, 38, 0.9) !important;
        color: #FFF !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
        z-index: 2;
      }

      /* Giảm giá */
      .pc-badge-sale {
        background: #DC2626 !important;
        color: #FFF !important;
        font-size: 0.8rem !important;
        font-weight: 700 !important;
        padding: 4px 8px !important;
        border-radius: 6px !important;
        z-index: 2;
      }
      .pc-old {
        font-size: 0.8rem !important;
        font-weight: 400 !important;
        color: #94A3B8 !important;
        text-decoration: line-through !important;
        margin-left: 4px;
      }
      .pc-sale-note {
        font-family: inherit !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        color: #DC2626 !important;
      }

      /* Text */
      .pc-cat {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        color: #64748B !important;
        text-transform: uppercase !important;
      }
      .pc-title {
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        color: #0B0F14 !important;
        /* Giới hạn 2 dòng chống vỡ layout */
        display: -webkit-box !important;
        -webkit-line-clamp: 2 !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        height: 2.8em !important;
      }
      .pc-title a { color: inherit !important; transition: color 0.2s !important; }
      .pc-title a:hover { color: #0A66C2 !important; }

      /* Giá */
      .pc-price {
        font-family: "Space Grotesk", sans-serif !important;
        font-size: 1.15rem !important;
        font-weight: 700 !important;
        color: #0A66C2 !important;
      }

      /* Nút mua */
      .pc-btn-cart {
        background: #0A66C2 !important;
        color: #FFFFFF !important;
        border: 1px solid #0A66C2 !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 0.85rem !important;
        padding: 0.5rem 1rem !important;
        transition: all 0.2s !important;
      }
      .pc-btn-cart:hover {
        background: #084F97 !important;
        border-color: #084F97 !important;
      }
      .pc-btn-cart:disabled {
        background: #E5E9F0 !important;
        border-color: #E5E9F0 !important;
        color: #94A3B8 !important;
      }
    </style>
    <?php
}