<?php
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$selectedIds = $selectedIds ?? array_map('intval', array_column($products ?? [], 'id'));
$allProducts = $allProducts ?? ($products ?? []);

$specRows = [
    'max_speed'        => 'Tốc độ tối đa',
    'max_distance'     => 'Quãng đường / 1 lần sạc',
    'motor_power'      => 'Công suất động cơ',
    'battery_type'     => 'Loại pin',
    'battery_capacity' => 'Dung lượng pin',
    'charging_time'    => 'Thời gian sạc tiêu chuẩn',
    'weight'           => 'Trọng lượng xe',
    'waterproof'       => 'Chuẩn chống nước',
    'trunk_capacity'   => 'Dung tích cốp xe',
];
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/products">Sản phẩm</a> / <span>So sánh xe điện</span></nav>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>So sánh thông số xe máy điện ESFAST</h2>
            <p class="muted">Đối chiếu giá bán, tồn kho và thông số kỹ thuật tối đa 4 mẫu xe cùng lúc.</p>
        </div>
        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/products">Đến Showroom →</a>
    </div>

    <?php if (!empty($allProducts)): ?>
    <div class="card" style="padding:18px 20px;margin-bottom:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
            <strong style="font-size:13.5px">Chọn nhanh mẫu xe để đối chiếu (đang chọn <?= count($products) ?>/4):</strong>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/compare">Đặt lại mặc định</a>
        </div>
        <div class="es-compare-picker">
            <?php foreach ($allProducts as $ap):
                $apId = (int)$ap['id'];
                $isActive = in_array($apId, $selectedIds, true);
                if ($isActive) {
                    $nextIds = array_values(array_filter($selectedIds, static fn(int $id): bool => $id !== $apId));
                    if (empty($nextIds)) {
                        $nextIds = [$apId];
                    }
                } else {
                    $nextIds = array_slice(array_merge($selectedIds, [$apId]), -4);
                }
                $href = BASE_URL . '/compare?ids=' . implode(',', $nextIds);
            ?>
                <a class="es-compare-chip <?= $isActive ? 'active' : '' ?>" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
                    <?= $isActive ? '✓ ' : '+ ' ?><?= htmlspecialchars($ap['name'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="card" style="padding:40px;text-align:center">
            <p class="muted">Chưa có mẫu xe nào để so sánh.</p>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/products">Xem Showroom</a>
        </div>
    <?php else: ?>
    <div class="card table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:220px;vertical-align:top">Tiêu chí so sánh</th>
                    <?php foreach ($products as $p):
                        $img = ProductImageHelper::url($p['name'], $p['image'] ?? null);
                        $price = (float)($p['sale_price'] ?: $p['price']);
                    ?>
                    <th style="text-transform:none;letter-spacing:0;background:#fff;vertical-align:top">
                        <div class="es-compare-head-card">
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="status-badge badge-blue" style="align-self:flex-start"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></span>
                            <a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>" style="font-size:15.5px;font-weight:800;color:#0f172a">
                                <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <div style="font-size:17px;font-weight:800;color:#0052cc"><?= FormatHelper::formatMoney($price) ?></div>
                        </div>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Thương hiệu</th>
                    <?php foreach ($products as $p): ?>
                        <td><strong><?= htmlspecialchars($p['brand_name'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <?php endforeach; ?>
                </tr>
                <tr>
                    <th>Tình trạng kho</th>
                    <?php foreach ($products as $p): ?>
                        <td>
                            <span class="status-badge <?= (int)$p['stock_quantity'] > 0 ? 'badge-green' : 'badge-red' ?>">
                                <?= (int)$p['stock_quantity'] > 0 ? ('Còn ' . (int)$p['stock_quantity'] . ' xe') : 'Tạm hết hàng' ?>
                            </span>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php foreach ($specRows as $key => $label): ?>
                <tr>
                    <th><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></th>
                    <?php foreach ($products as $p):
                        $val = $p['specs'][$key] ?? null;
                        if ($val !== null && $val !== '') {
                            if ($key === 'max_speed') $val .= ' km/h';
                            if ($key === 'max_distance') $val .= ' km';
                        }
                    ?>
                        <td><strong><?= htmlspecialchars((string)($val ?: 'Đang cập nhật'), ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <th>Hành động</th>
                    <?php foreach ($products as $p): ?>
                        <td>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Chi tiết &amp; Đặt cọc</a>
                                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/test-ride">Lái thử</a>
                            </div>
                        </td>
                    <?php endforeach; ?>
                </tr>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
