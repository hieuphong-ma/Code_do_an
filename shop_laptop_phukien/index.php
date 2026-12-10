
<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/includes/product_card.php';

$pageTitle = 'Laptop & phụ kiện chính hãng';

$new = SanPham::search([
    'visible' => true,
    'sort' => 'moi'
], 1, 8)['rows'];

$best = SanPham::bestSellers(4);
$cats = DanhMuc::all(true);

// Lấy tối đa 4 sản phẩm cho banner
$heroProducts = [];
$usedIds = [];

foreach (array_merge($best, $new) as $p) {
    $id = (int)$p['MaSanPham'];

    if (!isset($usedIds[$id])) {
        $heroProducts[] = $p;
        $usedIds[$id] = true;
    }

    if (count($heroProducts) >= 4) {
        break;
    }
}

include ROOT_PATH . '/includes/header.php';
?>
 <!-- =====================================
         BANNER SLIDER
    ====================================== -->
    
<section class="tz-hero-section" aria-label="Banner nổi bật">
    <div class="tz-hero-carousel" id="hero-carousel">

        <div class="tz-hero-track" id="hero-track">

            <!-- SLIDE 1 -->
            <div class="tz-hero-slide active">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAVf8RXwFkafSUnN7UKlmlvPFNEKSzfrJouhuuYwaYdCdqqCKawhAfmPUjzkytc-V0A8TBPKyGe7KD988pfxx-PqpjjKMROtVsQ9BmXxzuhXHIQ3Xqni3G8eOzkfxEXGrt7WiRgKm7mT4rRT80dpE0m4wAZo-TpVkZFUNI6aHQq2wch0ol5m4-PLstc6y2B5BwqRuJZ8m1qS0r0602hnv2BlVCGePI0I75ymw2tyAlKffJnfauCSgMJaSeGrFI"
                     alt="Laptop chính hãng">

                <div class="tz-hero-overlay"></div>

                <div class="tz-hero-content">
                    <span class="tz-hero-label">
                        Laptop chính hãng · Bảo hành 24 tháng
                    </span>

                    <h1>Chọn đúng laptop theo cấu hình thực tế</h1>

                    <p>
                        So sánh trực tiếp CPU, RAM, SSD và GPU RTX ngay trên từng thẻ máy.
                        Hàng chính hãng nguyên seal, vệ sinh tản nhiệt miễn phí trọn đời tại TECHZONE.
                    </p>

                    <a href="<?= url('pages/sanpham.php') ?>" class="tz-hero-button">
                        <i class="bi bi-sliders"></i>
                        Lọc theo cấu hình
                    </a>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="tz-hero-slide">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDCoR2spYTU_sYCzLTynqFI1jFLvU7dmiE_OgIRQjI6XNZOG4yTO17SmGaGyjFpY_R6NRMOjHwjeetBwSjW79dplGJLNTskbNTIVqtTnVvfX7alHw-ZZqskrd0Wi84fVQBUEDmHTmUYYxTVqNQRPQ8MKL9s64Sl1M1nPU1vDC26L89KuTseY5pSBe3pKT-TfvE5UzYVl6TuTtElZZJXgdVrTXFQJLxPQD1_LYdR6EqeHjDYg7zin3E77ahvQ"
                     alt="Laptop gaming RTX 4060">

                <div class="tz-hero-overlay"></div>

                <div class="tz-hero-content">
                    <span class="tz-hero-label">
                        Laptop Gaming · RTX 40 Series
                    </span>

                    <h2>Chiến game mượt mà với RTX 4060 & màn 165Hz</h2>

                    <p>
                        Trang bị vi xử lý Intel Core i7 Gen 14 và tản nhiệt buồng hơi thế hệ mới.
                        Tặng ngay balo gaming và chuột không dây khi đặt máy hôm nay.
                    </p>

                    <a href="<?= url('pages/sanpham.php') ?>" class="tz-hero-button">
                        <i class="bi bi-controller"></i>
                        Xem Laptop Gaming
                    </a>
                </div>
            </div>

            <!-- SLIDE 3 -->
            <div class="tz-hero-slide">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrD54Ujnjr9H3PQuP3xIIvjbnMJAFCHgUvedXKd7Vau-12oNp0hIMl2MtUnktP0yUzhOakGq4QqvOWEUfXL8sVY4CRCm9gFXx5yM1gbBLoAncXlvegN7CReTpYxNQEj2th4jik2XshDOJA4ysnq_DsIWPd0BkeGQ9OSzLse81Sc2tP8N0QtntlWa5brDAXewkeXtA1_RoPaSjwHflCk4HMF9KddK0zcD-XAUGl81ipEiimsLCjNiyBqx-dxRXg"
                     alt="Bàn phím cơ và phụ kiện">

                <div class="tz-hero-overlay"></div>

                <div class="tz-hero-content">
                    <span class="tz-hero-label">
                        Phụ kiện · Tai nghe · Chuột · Bàn phím
                    </span>

                    <h2>Nâng cấp góc làm việc với Gear không dây</h2>

                    <p>
                        Bàn phím cơ CNC Gasket Mount, chuột siêu nhẹ 60g và tai nghe chống ồn
                        chính hãng Keychron, Logitech, HyperX và Sony.
                    </p>

                    <a href="<?= url('pages/sanpham.php') ?>" class="tz-hero-button">
                        <i class="bi bi-keyboard"></i>
                        Khám phá phụ kiện
                    </a>
                </div>
            </div>

            <!-- SLIDE 4 -->
            <div class="tz-hero-slide">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDfwbruT8FuJmtIwWWrJChGdrUEkwYPUuFz1nft09LlCwMb0P4Uz8Ppg8o06ETZPR2n21qT0LuQeofMcxlxglriN9dSSOhL9HRLBksVvlRqe5UB2FZDipRq6EJq7jQ2xCfHFJBrJNQMF928p1Km4R7YZEEQDBBhZu4b7VmIK320_bb2xODyqmkz2_zplyb93pCfpJe9UpJh_N0sYOD_Di401fmNS6NOLh3m1gSnuLG0ledJal1mBdNv1xWkVWS7"
                     alt="Laptop đồ họa OLED">

                <div class="tz-hero-overlay"></div>

                <div class="tz-hero-content">
                    <span class="tz-hero-label">
                        Đồ họa & AI · Màn hình OLED
                    </span>

                    <h2>Chuẩn màu từng điểm ảnh cho Designer & AI</h2>

                    <p>
                        Laptop đồ họa mỏng nhẹ với màn hình OLED sắc nét,
                        cấu hình lên tới 64GB RAM và GPU RTX Studio.
                    </p>

                    <a href="<?= url('pages/sanpham.php') ?>" class="tz-hero-button">
                        <i class="bi bi-palette"></i>
                        Xem máy đồ họa
                    </a>
                </div>
            </div>

        </div>

        <!-- ĐIỀU KHIỂN SLIDE -->
        <button class="tz-hero-arrow tz-hero-prev" type="button"
                aria-label="Slide trước">
            <i class="bi bi-chevron-left"></i>
        </button>

        <button class="tz-hero-arrow tz-hero-next" type="button"
                aria-label="Slide tiếp theo">
            <i class="bi bi-chevron-right"></i>
        </button>

        <div class="tz-hero-dots" id="hero-dots"></div>

    </div>
</section>

   

<!-- Các nội dung bên dưới vẫn giữ nguyên -->
<div class="container">



    <!-- =====================================
         ƯU ĐÃI
    ====================================== -->
    <div class="perks mt-4">

        <div class="perk">
            <i class="bi bi-patch-check"></i>
            <div>
                <b>Chính hãng 100%</b>
                <span>Hóa đơn VAT đầy đủ</span>
            </div>
        </div>

        <div class="perk">
            <i class="bi bi-truck"></i>
            <div>
                <b>Giao nhanh toàn quốc</b>
                <span>Miễn phí từ <?= money(FREE_SHIP_FROM) ?></span>
            </div>
        </div>

        <div class="perk">
            <i class="bi bi-shield-check"></i>
            <div>
                <b>Bảo hành tận nơi</b>
                <span>Đổi mới trong 7 ngày lỗi NSX</span>
            </div>
        </div>

        <div class="perk">
            <i class="bi bi-headset"></i>
            <div>
                <b>Hỗ trợ <?= SHOP_PHONE ?></b>
                <span>8:00 – 21:00 mỗi ngày</span>
            </div>
        </div>

    </div>


    <!-- =====================================
         DANH MỤC SẢN PHẨM
    ====================================== -->
    <div class="section-title">
        <h2>Danh mục sản phẩm</h2>
        
    </div>
<hr class="hrtt">
    <div class="row g-3">

        <?php foreach ($cats as $c): ?>

            <div class="col-6 col-md-4 col-lg-2">

                <a
                    class="cat-tile"
                    href="<?= url('pages/sanpham.php?danhmuc=' . $c['MaDanhMuc']) ?>"
                >
                    <b><?= e($c['TenDanhMuc']) ?></b>
                    <small><?= $c['SoSP'] ?> sản phẩm</small>
                </a>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- =====================================
         SẢN PHẨM MỚI
    ====================================== -->
    <div class="section-title">
        <h2>Sản phẩm mới</h2>
          
        <a href="<?= url('pages/sanpham.php?sort=moi') ?>">
            Xem tất cả
        </a>
    </div>
<hr class="hrtt">
        <div class="row g-3">

        <?php foreach ($new as $p): ?>
            <div class="col-6 col-md-4 col-xl-3">
                <?php product_card($p); ?>
            </div>
        <?php endforeach; ?>

    </div>

    <?php if (!$new): ?>

        <div class="box text-center text-muted">
            Chưa có sản phẩm nào.
            Hãy chạy <code>install.php</code> để nạp dữ liệu mẫu.
        </div>

    <?php endif; ?>


    <!-- =====================================
         SẢN PHẨM BÁN CHẠY
    ====================================== -->
    <?php if ($best): ?>

        <div class="section-title">
            <h2>Bán chạy</h2>
        </div>
<hr class="hrtt">
                <div class="row g-3">

            <?php foreach ($best as $p): ?>
                <div class="col-6 col-md-4 col-xl-3">
                    <?php product_card($p); ?>
                </div>
            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>


<!-- =====================================
     JAVASCRIPT SLIDER
====================================== -->
<script>

document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('hero-carousel');

    if (!slider) return;

    const slides = slider.querySelectorAll('.tz-hero-slide');
    const dotsContainer = document.getElementById('hero-dots');

    const prev = slider.querySelector('.tz-hero-prev');
    const next = slider.querySelector('.tz-hero-next');

    if (!slides.length || !dotsContainer || !prev || !next) return;

    let current = 0;
    let timer = null;

    // Xóa chấm cũ nếu có
    dotsContainer.innerHTML = '';

    // Tạo chấm điều hướng
    slides.forEach((slide, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';
        dot.className = 'tz-hero-dot';

        dot.setAttribute(
            'aria-label',
            'Chuyển đến slide ' + (index + 1)
        );

        dot.addEventListener('click', function () {
            showSlide(index);
            restartTimer();
        });

        dotsContainer.appendChild(dot);
    });

    const dots = dotsContainer.querySelectorAll('.tz-hero-dot');

    // Chuyển slide
    function showSlide(index) {

        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {

            slide.classList.toggle('active', i === current);

            slide.setAttribute(
                'aria-hidden',
                i !== current ? 'true' : 'false'
            );

        });

        dots.forEach((dot, i) => {

            dot.classList.toggle('active', i === current);

        });

    }

    function nextSlide() {
        showSlide(current + 1);
    }

    function prevSlide() {
        showSlide(current - 1);
    }

    function stopTimer() {
        clearInterval(timer);
        timer = null;
    }

    function startTimer() {

        stopTimer();

        if (slides.length > 1 && !document.hidden) {
            timer = setInterval(nextSlide, 5000);
        }

    }

    function restartTimer() {
        startTimer();
    }

    next.addEventListener('click', function () {
        nextSlide();
        restartTimer();
    });

    prev.addEventListener('click', function () {
        prevSlide();
        restartTimer();
    });

    slider.addEventListener('mouseenter', stopTimer);
    slider.addEventListener('mouseleave', startTimer);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopTimer();
        } else {
            startTimer();
        }
    });

    // Khởi chạy
    showSlide(0);
    startTimer();

});

</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
