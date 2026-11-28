<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\CartHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$selected = $_SESSION['battery_plan_next_month'] ?? null;
$plans = $batteryPlans ?? [];
if (empty($plans)) {
    $plans = [
        ['id' => 1, 'name' => 'Eco', 'price' => 199000, 'description' => 'Phù hợp di chuyển hằng ngày trong nội đô (~500 km/tháng)'],
        ['id' => 2, 'name' => 'Smart', 'price' => 349000, 'description' => 'Cân bằng tối ưu chi phí & tần suất đổi pin (~1.200 km/tháng)'],
        ['id' => 3, 'name' => 'Pro', 'price' => 499000, 'description' => 'Không giới hạn quãng đường, ưu tiên đổi pin 24/7'],
    ];
}
$locations = array_map(static fn($l) => is_array($l) ? ($l['name'] . (!empty($l['district']) ? ' — ' . $l['district'] : '')) : (string)$l, $batteryLocations ?? []);
if (empty($locations)) {
    $locations = ['Cầu Giấy — Hà Nội', 'Nam Từ Liêm — Hà Nội', 'Thanh Xuân — Hà Nội', 'Hà Đông — Hà Nội', 'Hoàng Mai — Hà Nội', 'Đống Đa — Hà Nội', 'Ba Đình — Hà Nội', 'Long Biên — Hà Nội'];
}
$planPerks = [
    'Eco'   => ['Tối đa 500 km / tháng', 'Miễn phí 4 lượt đổi pin/tháng tại trạm', 'Bảo dưỡng & kiểm tra pin định kỳ'],
    'Smart' => ['Tối đa 1.200 km / tháng', 'Miễn phí 12 lượt đổi pin/tháng toàn mạng lưới', 'Ưu tiên giữ pin đầy tại trạm giờ cao điểm'],
    'Pro'   => ['Không giới hạn km di chuyển', 'Đổi pin không giới hạn 24/7 tại mọi trạm', 'Hỗ trợ cứu hộ pin lưu động tận nơi'],
];
$batteryOptions = CartHelper::getBatteryOptions();
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Đổi pin &amp; Gói năng lượng</span></nav>

    <section class="bat-pro-hero">
        <div class="bat-pro-hero-copy">
            <span class="auth-pro-eyebrow">⚡ ESFAST BATTERY ECOSYSTEM</span>
            <h1>Đổi pin siêu tốc 90 giây.<br><span>Đi xa không giới hạn.</span></h1>
            <p>Chủ động lựa chọn thuê bao đổi pin theo tháng, mua trọn gói pin LFP chính hãng theo xe hoặc mua thêm pin LFP ngoài dự phòng để sạc tại nhà.</p>
            <div class="bat-hero-stats">
                <div><strong>90 giây</strong><span>Thời gian đổi pin</span></div>
                <div><strong><?= count($locations) ?>+</strong><span>Điểm trạm khu vực</span></div>
                <div><strong>IP67</strong><span>Pin LFP chống nước</span></div>
            </div>
            <div class="es-banner-actions">
                <a href="#battery-plans" class="btn btn-light">Chọn gói đổi pin</a>
                <a href="<?= BASE_URL ?>/products" class="btn admin-hero-btn-ghost">Mua xe kèm pin →</a>
            </div>
        </div>
        <div class="bat-pro-hero-media">
            <img src="<?= ASSETS_URL ?>/images/ai_battery_station.jpg"
                 alt="Trạm đổi pin thông minh ESFAST LFP"
                 onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>/images/products/bike_feliz_s.jpg';">
            <div class="bat-media-badge">
                <span class="pulse-dot"></span>
                <span>Mạng lưới trạm LFP · Trực tuyến 24/7</span>
            </div>
        </div>
    </section>

    <?php if ($selected): ?>
    <section class="bat-active-banner card">
        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
            <span style="width:46px;height:46px;border-radius:14px;background:#dcfce7;display:grid;place-items:center;font-size:22px">🔋</span>
            <div>
                <span class="status-badge badge-green">ĐÃ KÍCH HOẠT CHU KỲ TIẾP THEO</span>
                <h3 style="margin:6px 0 2px">Gói <?= htmlspecialchars($selected['plan'], ENT_QUOTES, 'UTF-8') ?> — <?= FormatHelper::formatMoney((float)($selected['price'] ?? 0)) ?>/tháng</h3>
                <p class="muted" style="margin:0;font-size:13px">Khu vực phục vụ: <strong><?= htmlspecialchars($selected['location'], ENT_QUOTES, 'UTF-8') ?></strong> · Thanh toán qua <?= htmlspecialchars($selected['payment_method'] ?? 'QR Pay', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
        <a href="#battery-plans" class="btn btn-outline btn-sm">Nâng cấp gói khác</a>
    </section>
    <?php endif; ?>

    <section class="bat-flow-grid">
        <div class="bat-flow-card"><span>01</span><h3>Chọn xe &amp; phương án pin</h3><p>Thuê bao đổi pin, mua trọn gói pin theo xe hoặc mua thêm pin ngoài dự phòng.</p></div>
        <div class="bat-flow-card"><span>02</span><h3>Chọn gói &amp; khu vực</h3><p>Lựa chọn gói Eco, Smart hoặc Pro và trạm phục vụ gần nơi ở của bạn.</p></div>
        <div class="bat-flow-card"><span>03</span><h3>Thanh toán trực tuyến</h3><p>Xác nhận thanh toán nhanh qua QR Pay, chuyển khoản hoặc tại điểm dịch vụ.</p></div>
        <div class="bat-flow-card"><span>04</span><h3>Đổi pin 90 giây</h3><p>Đưa xe tới trạm ESFAST, quét mã và nhận viên pin LFP đầy 100% tức thì.</p></div>
    </section>

    <section id="battery-plans" style="margin-top:42px">
        <div class="section-head" style="margin-top:0">
            <div>
                <span class="es-section-kicker">SUBSCRIPTION PLANS</span>
                <h2>Gói cước thuê bao &amp; đổi pin theo tháng</h2>
                <p class="muted">Áp dụng cho khách hàng chọn phương án thuê pin hoặc sử dụng dịch vụ đổi pin mở rộng tại trạm.</p>
            </div>
        </div>

        <div class="bat-plans-grid">
            <?php foreach ($plans as $i => $plan):
                $pName = $plan['name'] ?? 'Smart';
                $isFeatured = ($pName === 'Smart' || $i === 1);
                $perks = $planPerks[$pName] ?? $planPerks['Smart'];
            ?>
            <article class="bat-plan-card <?= $isFeatured ? 'featured' : '' ?>">
                <?php if ($isFeatured): ?><span class="bat-popular-tag">PHỔ BIẾN NHẤT</span><?php endif; ?>
                <div class="bat-plan-head">
                    <span class="bat-plan-name">Gói <?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?></span>
                    <div class="bat-plan-price"><?= number_format((float)$plan['price'], 0, ',', '.') ?> ₫<small>/tháng</small></div>
                    <p><?= htmlspecialchars($plan['description'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <ul class="bat-plan-list">
                    <?php foreach ($perks as $pk): ?>
                        <li>✓ <?= htmlspecialchars($pk, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
                <form action="<?= BASE_URL ?>/pin-upgrade" method="post" class="bat-plan-form">
                    <?= CsrfHelper::field() ?>
                    <input type="hidden" name="plan" value="<?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="field">
                        <label>Chọn trạm / khu vực ưu tiên</label>
                        <select name="location" required>
                            <?php foreach ($locations as $loc): ?>
                                <option value="<?= htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn <?= $isFeatured ? 'btn-primary' : 'btn-outline' ?>" style="width:100%;margin-top:12px" type="submit">
                        Đăng ký &amp; Thanh toán gói <?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?> →
                    </button>
                </form>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bat-bundle-section">
        <div class="section-head" style="margin-top:0">
            <div>
                <span class="es-section-kicker">FLEXIBLE OWNERSHIP</span>
                <h2>Mua trọn gói pin theo xe</h2>
                <p class="muted">Chọn gói trọn gói pin LFP chính hãng khi mua xe — đầy đủ hỗ trợ đổi pin 24/7 trên toàn hệ thống.</p>
            </div>
            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/products">Chọn xe &amp; gói pin ngay →</a>
        </div>
        <div class="bat-bundle-grid">
            <?php
            // Chỉ hiển thị 2 gói trọn gói (loại bỏ gói đổi pin - đã đẩy lên mục thuê pin)
            $bundleOpts = array_filter($batteryOptions, function($opt) {
                // Chỉ lấy gói có addon_price > 0 (trọn gói), bỏ gói 'swap_support' không có phí
                return !empty($opt['code']) && $opt['code'] !== 'swap_support' && ($opt['addon_price'] ?? 0) > 0;
            });
            // Nếu không có filter được, lấy 2 gói đầu tiên có addon_price > 0
            if (empty($bundleOpts)) {
                $bundleOpts = array_slice(array_filter($batteryOptions, fn($o) => ($o['addon_price'] ?? 0) > 0), 0, 2);
            }
            foreach ($bundleOpts as $opt): ?>
            <div class="card bat-bundle-card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                    <span class="status-badge badge-blue"><?= htmlspecialchars($opt['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                    <strong style="color:#0052cc;font-size:15px">+<?= \App\Helpers\FormatHelper::formatMoney($opt['addon_price']) ?></strong>
                </div>
                <h3><?= htmlspecialchars($opt['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="muted"><?= htmlspecialchars($opt['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                <div class="bat-swap-guarantee">⚡ Có hỗ trợ đổi pin 24/7 tại trạm ESFAST</div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bat-stations-panel">
        <div>
            <span class="auth-pro-eyebrow">STATION DIRECTORY</span>
            <h2>Khu vực trạm đổi pin &amp; Showroom hỗ trợ</h2>
            <p>Khách hàng có thể đổi pin trực tiếp tại các điểm trạm tự động hoặc showroom chính hãng ESFAST.</p>
            <div class="bat-location-chips">
                <?php foreach ($locations as $idx => $loc): ?>
                    <span class="bat-loc-chip <?= $idx === 0 ? 'active' : '' ?>">📍 <?= htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="bat-showroom-cards">
            <?php foreach (array_slice($showrooms ?? [], 0, 3) as $sr): ?>
            <div class="bat-showroom-item">
                <span class="status-badge badge-green">Trạm &amp; Showroom</span>
                <strong><?= htmlspecialchars($sr['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <small><?= htmlspecialchars($sr['address'] . ', ' . ($sr['city'] ?? ''), ENT_QUOTES, 'UTF-8') ?></small>
                <span>Hotline: <?= htmlspecialchars($sr['hotline'] ?? HOTLINE, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
