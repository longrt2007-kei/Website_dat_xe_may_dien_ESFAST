<?php
use App\Helpers\ProductImageHelper;
$isAdmin=false; require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-page-shell">
    <section class="es-page-hero about-hero">
        <div class="es-page-hero-copy">
            <span class="es-eyebrow">ESFAST / ABOUT</span>
            <h1>Di chuyển thông minh.<br><span>Sống xanh mỗi ngày.</span></h1>
            <p>ESFAST xây dựng hệ sinh thái xe máy điện và dịch vụ năng lượng dành cho người dùng đô thị: dễ chọn xe, dễ sở hữu, dễ sử dụng và luôn có đội ngũ đồng hành.</p>
            <div class="es-banner-actions"><a class="btn btn-primary" href="<?= BASE_URL ?>/products">Xem các mẫu xe</a><a class="btn btn-light" href="<?= BASE_URL ?>/contact">Tìm showroom</a></div>
        </div>
        <div class="es-page-hero-product"><img src="<?= ProductImageHelper::url('ESFAST Evo Lite') ?>" alt="Xe máy điện ESFAST" loading="lazy"></div>
    </section>

    <section class="es-story-grid">
        <div><span class="es-section-kicker">Câu chuyện thương hiệu</span><h2>Không chỉ bán một chiếc xe.</h2><p>ESFAST tập trung vào trải nghiệm sở hữu trọn vẹn: từ việc chọn mẫu xe phù hợp, đặt cọc minh bạch, chăm sóc sau bán hàng đến giải pháp đổi pin theo nhu cầu.</p><p>Chúng tôi hướng tới một cách di chuyển mới gọn gàng hơn cho thành phố Việt Nam — ít tiếng ồn, ít chi phí vận hành và nhiều kết nối số hơn.</p></div>
        <div class="es-stats-panel"><div><strong>01</strong><span>Showroom & điểm dịch vụ</span></div><div><strong>24/7</strong><span>Kênh hỗ trợ trực tuyến</span></div><div><strong>5+</strong><span>Nhóm giải pháp năng lượng</span></div></div>
    </section>

    <section class="es-values">
        <div class="es-section-head"><div><span class="es-section-kicker">Giá trị cốt lõi</span><h2>Thiết kế cho nhu cầu thật</h2></div></div>
        <div class="es-value-grid">
            <article><div class="value-no">01</div><h3>Minh bạch</h3><p>Giá, phiên bản, tồn kho và quy trình đặt xe được trình bày rõ ràng.</p></article>
            <article><div class="value-no">02</div><h3>Hiện đại</h3><p>Trải nghiệm mua xe số hóa, giao diện tinh gọn và thông tin dễ hiểu.</p></article>
            <article><div class="value-no">03</div><h3>Đồng hành</h3><p>Từ lái thử đến bảo hành, đổi pin và chăm sóc sau mua đều có đội ngũ hỗ trợ.</p></article>
        </div>
    </section>

    <section class="es-brand-cta"><div><span class="es-eyebrow">READY TO RIDE?</span><h2>Chọn chiếc xe hợp với nhịp sống của bạn.</h2><p>Đến showroom, lái thử hoặc xem toàn bộ mẫu xe online.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/test-ride">Đăng ký lái thử</a></section>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
