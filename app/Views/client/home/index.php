<?php use App\Helpers\ProductImageHelper; ?>
<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$banner = $banners[0] ?? null;
?>
<div class="es-container">
    <section class="es-model-banner">
        <div class="es-model-banner-copy">
            <span class="es-eyebrow">ESFAST SMART ELECTRIC</span>
            <h1><?= htmlspecialchars($banner['title'] ?? 'Mỗi hành trình, một phong cách ESFAST', ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars($banner['subtitle'] ?? 'Xe máy điện hiện đại, vận hành êm và tối ưu chi phí cho nhịp sống đô thị.', ENT_QUOTES, 'UTF-8') ?></p>
            <div class="es-banner-actions">
                <a class="btn btn-primary" href="<?= BASE_URL ?>/products">Khám phá mẫu xe</a>
                <a class="btn btn-outline" href="<?= BASE_URL ?>/test-ride">Đăng ký lái thử</a>
            </div>
        </div>
        <div class="es-model-banner-vehicle">
            <img src="<?= htmlspecialchars(ProductImageHelper::url($banner['title'] ?? '', $banner['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="Mẫu xe ESFAST" loading="eager" onerror="this.onerror=null;this.src='<?= ProductImageHelper::localUrl($banner['title'] ?? '') ?>';">
        </div>
    </section>

    <?php if (!empty($categories)): ?>
    <div class="section-head">
        <div>
            <h2>Danh mục nổi bật</h2>
            <p class="muted">Lựa chọn phân khúc xe máy điện phù hợp nhu cầu di chuyển.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/category">Tất cả danh mục</a>
    </div>
    <div class="es-grid-4">
        <?php foreach ($categories as $cat): ?>
        <a class="card" href="<?= BASE_URL ?>/category/<?= (int)$cat['id'] ?>" style="padding:20px;display:block;transition:transform .18s">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                <span class="status-badge badge-blue">⚡ Phân khúc</span>
                <span class="muted" style="font-size:12px;font-weight:700"><?= (int)($cat['product_count'] ?? 0) ?> mẫu xe</span>
            </div>
            <h3 style="margin:6px 0;font-size:16.5px"><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="muted" style="font-size:13px;margin:0"><?= htmlspecialchars(mb_strimwidth((string)($cat['description'] ?? ''), 0, 85, '...'), ENT_QUOTES, 'UTF-8') ?></p>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="section-head">
        <div>
            <h2>Sản phẩm nổi bật</h2>
            <p class="muted">Các mẫu xe chủ lực được khách hàng ESFAST tin chọn nhiều nhất.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/products">Xem tất cả xe</a>
    </div>
    <div class="grid products-grid">
        <?php foreach ($featuredProducts as $p): $price = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div class="muted" style="font-size:11.5px;font-weight:600"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div>
                    <span class="price"><?= FormatHelper::formatMoney($price) ?></span>
                    <?php if (!empty($p['sale_price']) && (float)$p['sale_price'] < (float)$p['price']): ?>
                        <span class="old-price"><?= FormatHelper::formatMoney($p['price']) ?></span>
                    <?php endif; ?>
                </div>
                <div style="display:flex;gap:8px;margin-top:auto;padding-top:14px">
                    <a class="btn btn-primary btn-sm" style="flex:1" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Chi tiết</a>
                    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/compare?ids=<?= (int)$p['id'] ?>">So sánh</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($newProducts)): ?>
    <div class="section-head">
        <div>
            <h2>Mẫu xe mới & Đề xuất</h2>
            <p class="muted">Cập nhật phiên bản mới nhất cùng công nghệ pin LFP thông minh.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/products?sort=newest">Khám phá thêm</a>
    </div>
    <div class="grid products-grid">
        <?php foreach ($newProducts as $p): $price = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="muted" style="font-size:11.5px"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="status-badge badge-green">Mới</span>
                </div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div class="price"><?= FormatHelper::formatMoney($price) ?></div>
                <div style="margin-top:auto;padding-top:14px">
                    <a class="btn btn-secondary btn-sm" style="width:100%" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Xem chi tiết</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($bestSellers)): ?>
    <div class="section-head">
        <div>
            <h2>Sản phẩm bán chạy</h2>
            <p class="muted">Những dòng xe được đặt cọc và lái thử nhiều nhất tại hệ thống Showroom.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/products?sort=bestseller">Xem bảng xếp hạng</a>
    </div>
    <div class="grid products-grid">
        <?php foreach ($bestSellers as $p): $price = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span class="muted" style="font-size:11.5px"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="status-badge badge-amber">Bán chạy</span>
                </div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div class="price"><?= FormatHelper::formatMoney($price) ?></div>
                <div style="margin-top:auto;padding-top:14px">
                    <a class="btn btn-primary btn-sm" style="width:100%" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Đặt cọc ngay</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($vouchers)): ?>
    <div class="section-head">
        <div>
            <h2>Khuyến mãi & Voucher nổi bật</h2>
            <p class="muted">Áp dụng trực tiếp khi đặt cọc xe trên hệ thống ESFAST.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/voucher">Xem kho Voucher</a>
    </div>
    <div class="es-grid-3">
        <?php foreach ($vouchers as $v): ?>
        <div class="card" style="padding:20px;border-left:4px solid #0052cc">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                <strong style="font-size:17px;color:#0052cc"><?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span class="status-badge badge-blue">
                    <?= $v['type'] === 'percentage' ? ('Giảm ' . (float)$v['value'] . '%') : ('Giảm ' . FormatHelper::formatMoney($v['value'])) ?>
                </span>
            </div>
            <p style="margin:8px 0 6px;font-weight:600"><?= htmlspecialchars($v['name'] ?? 'Ưu đãi ESFAST', ENT_QUOTES, 'UTF-8') ?></p>
            <div class="muted" style="font-size:12.5px">
                Đơn tối thiểu: <?= FormatHelper::formatMoney($v['min_order']) ?> · HSD: <?= htmlspecialchars($v['end_date'] ?: '31/12/2026', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="section-head">
        <div>
            <h2>Quy trình mua xe trực tuyến ESFAST</h2>
            <p class="muted">Kết nối xuyên suốt từ Showroom trực tuyến đến duyệt cọc, tất toán và bàn giao xe.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/about">Tìm hiểu về ESFAST</a>
    </div>
    <div class="es-grid-4">
        <?php foreach ([
            ['1', 'Chọn xe & biến thể', 'So sánh thông số, chọn màu sắc và phiên bản phù hợp.'],
            ['2', 'Giỏ hàng & Voucher', 'Kiểm tra tồn kho theo thời gian thực và áp mã ưu đãi.'],
            ['3', 'Đặt cọc minh bạch', 'Đặt cọc 30% giá trị đơn và gửi xác nhận thanh toán trực tuyến.'],
            ['4', 'Tất toán & Nhận xe', 'Theo dõi duyệt cọc, xem hóa đơn điện tử và nhận xe tại showroom.'],
        ] as $step): ?>
        <div class="card" style="padding:20px">
            <div style="font-size:28px;font-weight:800;color:#0052cc"><?= $step[0] ?></div>
            <h3 style="margin:6px 0"><?= $step[1] ?></h3>
            <p class="muted" style="margin:0;font-size:13.5px"><?= $step[2] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
