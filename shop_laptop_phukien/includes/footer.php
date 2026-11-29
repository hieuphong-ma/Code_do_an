</main>
<footer class="site-footer mt-5">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="brand mb-2"><i class="bi bi-cpu-fill"></i> <?= APP_NAME ?></div>
        <p class="mb-0">Laptop chính hãng và phụ kiện công nghệ, bảo hành rõ ràng, giao hàng toàn quốc.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Mua sắm</h6>
        <ul class="list-unstyled">
          <li><a href="<?= url('pages/sanpham.php') ?>">Tất cả sản phẩm</a></li>
          <li><a href="<?= url('pages/giohang.php') ?>">Giỏ hàng</a></li>
          <li><a href="<?= url('pages/taikhoan.php?tab=donhang') ?>">Tra cứu đơn hàng</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Về cửa hàng</h6>
        <ul class="list-unstyled">
          <li><a href="<?= url('pages/gioithieu.php') ?>">Giới thiệu</a></li>
          <li><a href="<?= url('pages/lienhe.php') ?>">Liên hệ</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6>Liên hệ</h6>
        <ul class="list-unstyled mb-0">
          <li><i class="bi bi-geo-alt"></i> <?= SHOP_ADDRESS ?></li>
          <li><i class="bi bi-telephone"></i> <?= SHOP_PHONE ?></li>
          <li><i class="bi bi-envelope"></i> <?= SHOP_EMAIL ?></li>
        </ul>
      </div>
    </div>
    <hr>
    <small>© <?= date('Y') ?> <?= APP_NAME ?>. Đồ án website bán laptop & phụ kiện.</small>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
