<?php
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';

$maxChartVal = 1.0;
foreach ($monthlyRevenue ?? [] as $m) {
    $maxChartVal = max($maxChartVal, (float)($m['gross_value'] ?? 0), (float)($m['collected_revenue'] ?? 0));
}

$payLabelMap = [
    'paid'                     => ['Đã thanh toán đủ', 'success'],
    'paid_deposit'             => ['Đã duyệt cọc', 'info'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'warning'],
    'unpaid'                   => ['Chưa thanh toán', 'muted'],
];
$ordLabelMap = [
    'processing'   => ['Đang xử lý', 'warning'],
    'ready_pickup' => ['Đã chuẩn bị xe', 'info'],
    'shipping'     => ['Đang giao xe', 'info'],
    'completed'    => ['Hoàn tất', 'success'],
    'cancelled'    => ['Đã hủy', 'danger'],
];
?>

<section class="admin-hero-banner">
    <div class="admin-hero-copy">
        <div class="admin-hero-badges">
            <span class="admin-hero-pill"><span class="admin-online-dot"></span> ESFAST EXECUTIVE COMMAND</span>
            <span class="admin-hero-pill subtle"><?= (int)($pendingDeposits ?? 0) ?> đơn chờ duyệt cọc</span>
        </div>
        <h1>Trung tâm điều hành Showroom &amp; Dịch vụ ESFAST</h1>
        <p>Theo dõi doanh thu đặt cọc, duyệt thanh toán, điều phối giao xe, quản lý gói đổi pin và hỗ trợ khách hàng trên cùng một bảng điều khiển.</p>
        <div class="admin-hero-actions">
            <a class="btn btn-light" href="<?= BASE_URL ?>/admin/orders?payment_status=pending_deposit_approval">⚡ Duyệt cọc (<?= (int)($pendingDeposits ?? 0) ?>)</a>
            <a class="btn admin-hero-btn-ghost" href="<?= BASE_URL ?>/admin/products/create">+ Thêm mẫu xe mới</a>
            <a class="btn admin-hero-btn-ghost" href="<?= BASE_URL ?>/admin/battery">🔋 Cấu hình đổi pin</a>
        </div>
    </div>
    <div class="admin-hero-media">
        <img src="<?= ASSETS_URL ?>/images/ai_admin_command.jpg"
             alt="ESFAST Admin Command"
             onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>/images/ai_auth_showcase.jpg';">
        <div class="admin-hero-media-caption">
            <div>
                <small>TRẠNG THÁI VẬN HÀNH</small>
                <strong>Đồng bộ Client ↔ Admin 24/7</strong>
            </div>
            <span class="status-pill success">Sẵn sàng</span>
        </div>
    </div>
</section>

<section class="admin-kpi-grid">
    <article class="admin-kpi-card rev">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">💰</span>
            <span class="status-pill success">Thực thu</span>
        </div>
        <div class="admin-kpi-label">Doanh thu đã ghi nhận</div>
        <div class="admin-kpi-value"><?= FormatHelper::formatMoney((float)($totalRevenue ?? 0)) ?></div>
        <div class="admin-kpi-sub"><a href="<?= BASE_URL ?>/admin/reports">Xem báo cáo chi tiết →</a></div>
    </article>

    <article class="admin-kpi-card ord">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">📦</span>
            <span class="status-pill info"><?= (int)($paidOrders ?? 0) ?> đã thu tiền</span>
        </div>
        <div class="admin-kpi-label">Tổng đơn đặt mua xe</div>
        <div class="admin-kpi-value"><?= number_format((int)($totalOrders ?? 0)) ?> đơn</div>
        <div class="admin-kpi-sub"><a href="<?= BASE_URL ?>/admin/orders">Quản lý đơn hàng →</a></div>
    </article>

    <article class="admin-kpi-card prod">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">🛵</span>
            <span class="status-pill muted">Showroom</span>
        </div>
        <div class="admin-kpi-label">Mẫu xe đang kinh doanh</div>
        <div class="admin-kpi-value"><?= number_format((int)($totalProducts ?? 0)) ?> mẫu</div>
        <div class="admin-kpi-sub"><a href="<?= BASE_URL ?>/admin/products">Kho xe &amp; biến thể →</a></div>
    </article>

    <article class="admin-kpi-card usr">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">👥</span>
            <span class="status-pill muted">ESFAST ID</span>
        </div>
        <div class="admin-kpi-label">Tài khoản khách hàng</div>
        <div class="admin-kpi-value"><?= number_format((int)($totalUsers ?? 0)) ?> tài khoản</div>
        <div class="admin-kpi-sub"><a href="<?= BASE_URL ?>/admin/customers">Danh sách thành viên →</a></div>
    </article>
</section>

<section class="admin-alerts-strip">
    <a class="admin-alert-chip <?= !empty($pendingDeposits) ? 'highlight' : '' ?>" href="<?= BASE_URL ?>/admin/orders?payment_status=pending_deposit_approval">
        <span>💳</span>
        <div>
            <strong><?= (int)($pendingDeposits ?? 0) ?> đơn chờ duyệt cọc</strong>
            <small>Xác nhận chuyển khoản của khách</small>
        </div>
    </a>
    <a class="admin-alert-chip <?= !empty($pendingReviews) ? 'highlight' : '' ?>" href="<?= BASE_URL ?>/admin/reviews?status=pending">
        <span>⭐</span>
        <div>
            <strong><?= (int)($pendingReviews ?? 0) ?> đánh giá chờ duyệt</strong>
            <small>Kiểm duyệt nhận xét sản phẩm</small>
        </div>
    </a>
    <a class="admin-alert-chip <?= !empty($pendingRides) ? 'highlight' : '' ?>" href="<?= BASE_URL ?>/admin/test-rides">
        <span>🏁</span>
        <div>
            <strong><?= (int)($pendingRides ?? 0) ?> lịch lái thử mới</strong>
            <small>Sắp xếp lịch tại Showroom</small>
        </div>
    </a>
    <a class="admin-alert-chip <?= !empty($newContacts) ? 'highlight' : '' ?>" href="<?= BASE_URL ?>/admin/contacts">
        <span>✉️</span>
        <div>
            <strong><?= (int)($newContacts ?? 0) ?> yêu cầu tư vấn mới</strong>
            <small>Phản hồi khách hàng liên hệ</small>
        </div>
    </a>
</section>

<section class="admin-analytics-grid" style="margin-bottom:22px">
    <article class="admin-card">
        <div class="admin-card-head">
            <div>
                <span class="admin-kicker">REVENUE ANALYTICS</span>
                <h3>Biểu đồ doanh thu &amp; Giá trị đơn theo tháng</h3>
                <p>So sánh tổng giá trị đơn phát sinh và thực thu tiền cọc / tất toán.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/reports">Chi tiết →</a>
        </div>

        <?php if (empty($monthlyRevenue)): ?>
            <div class="admin-empty-chart">
                <span>📊</span>
                <strong>Chưa có dữ liệu doanh thu theo tháng</strong>
                <small>Biểu đồ sẽ tự động hiển thị khi phát sinh đơn đặt xe trên hệ thống.</small>
            </div>
        <?php else: ?>
            <div class="admin-bar-chart">
                <?php foreach ($monthlyRevenue as $m):
                    $gross = (float)($m['gross_value'] ?? 0);
                    $collected = (float)($m['collected_revenue'] ?? 0);
                    $grossPct = max(6, (int)round(($gross / $maxChartVal) * 100));
                    $colPct = max(4, (int)round(($collected / $maxChartVal) * 100));
                ?>
                <div class="admin-bar-col">
                    <div class="admin-bar-value"><?= number_format($collected / 1000000, 1) ?>M</div>
                    <div class="admin-bar-track">
                        <div class="admin-bar-gross" style="height:<?= $grossPct ?>%"></div>
                        <div class="admin-bar-fill" style="height:<?= $colPct ?>%"></div>
                    </div>
                    <div class="admin-bar-label"><?= htmlspecialchars((string)$m['month_key'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="admin-chart-legend">
                <span><i class="legend-dot primary"></i>Thực thu cọc &amp; tất toán</span>
                <span><i class="legend-dot soft"></i>Tổng giá trị đơn hàng</span>
            </div>
        <?php endif; ?>
    </article>

    <article class="admin-card">
        <div class="admin-card-head">
            <div>
                <span class="admin-kicker">FLEET LINEUP</span>
                <h3>Mẫu xe chủ lực tại Showroom</h3>
                <p>Theo dõi giá niêm yết và tồn kho hiện tại.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/products">Tất cả xe →</a>
        </div>

        <div class="admin-fleet-list">
            <?php foreach ($topProducts ?? [] as $p):
                $pPrice = (float)($p['sale_price'] ?: $p['price']);
                $pImg = ProductImageHelper::url($p['name'], $p['image'] ?? null);
            ?>
            <div class="admin-fleet-item">
                <img src="<?= htmlspecialchars($pImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="admin-fleet-meta">
                    <strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <small><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?> · SKU: <?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></small>
                    <div class="admin-fleet-price"><?= FormatHelper::formatMoney($pPrice) ?></div>
                </div>
                <div class="admin-fleet-right">
                    <span class="status-pill <?= (int)$p['stock_quantity'] > 5 ? 'success' : 'warning' ?>"><?= (int)$p['stock_quantity'] ?> xe</span>
                    <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/products/edit/<?= (int)$p['id'] ?>">Sửa</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="admin-card admin-table-card" style="margin-bottom:22px">
    <div class="admin-table-title">
        <div>
            <h3>Đơn đặt cọc &amp; Mua xe gần đây</h3>
            <p>Cập nhật mới nhất từ khách hàng đặt xe trực tuyến.</p>
        </div>
        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/admin/orders">Xem toàn bộ đơn hàng →</a>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Mã đơn &amp; Xe</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Tiền cọc</th>
                    <th>Thanh toán</th>
                    <th>Vận hành</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="7" class="empty-state">Chưa có đơn hàng nào trên hệ thống.</td></tr>
                <?php endif; ?>
                <?php foreach ($recentOrders ?? [] as $o):
                    $firstItem = $o['items'][0] ?? null;
                    $bikeName = $firstItem['product_name'] ?? 'Xe điện ESFAST';
                    $bikeImg = !empty($firstItem['image']) ? $firstItem['image'] : ProductImageHelper::url($bikeName);
                    $pm = $payLabelMap[$o['payment_status']] ?? [$o['payment_status'], 'muted'];
                    $om = $ordLabelMap[$o['order_status']] ?? [$o['order_status'], 'muted'];
                ?>
                <tr>
                    <td>
                        <div class="admin-product-cell">
                            <img src="<?= htmlspecialchars($bikeImg, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($bikeName, ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars(ProductImageHelper::localUrl($bikeName), ENT_QUOTES, 'UTF-8') ?>';">
                            <div>
                                <strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small><?= htmlspecialchars($bikeName, ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <br><small class="muted"><?= htmlspecialchars($o['customer_phone'], ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                    <td><?= FormatHelper::formatMoney($o['deposit_amount']) ?></td>
                    <td><span class="status-pill <?= $pm[1] ?>"><?= htmlspecialchars($pm[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="status-pill <?= $om[1] ?>"><?= htmlspecialchars($om[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <?php if (($o['payment_status'] ?? '') === 'pending_deposit_approval'): ?>
                                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/admin/orders/approve-deposit/<?= (int)$o['id'] ?>">✓ Duyệt cọc</a>
                            <?php endif; ?>
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/orders/detail/<?= (int)$o['id'] ?>">Chi tiết</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="admin-infra-grid">
    <article class="admin-card admin-infra-visual-card">
        <img src="<?= ASSETS_URL ?>/images/ai_battery_station.jpg"
             alt="Trạm đổi pin ESFAST"
             onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>/images/ai_admin_command.jpg';">
        <div class="admin-infra-overlay">
            <span class="admin-hero-pill"><span class="admin-online-dot"></span> BATTERY NETWORK</span>
            <h3><?= count($batteryLocations ?? []) ?>+ Khu vực trạm đổi pin hoạt động</h3>
            <p>Đồng bộ trực tiếp với trang Đổi pin &amp; Gói năng lượng của khách hàng.</p>
            <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/admin/battery">Quản lý trạm &amp; gói pin →</a>
        </div>
    </article>

    <article class="admin-card">
        <div class="admin-card-head">
            <div>
                <span class="admin-kicker">SUBSCRIPTION PLANS</span>
                <h3>Các gói thuê &amp; đổi pin hiện hành</h3>
                <p>Khách hàng có thể đăng ký và nâng cấp trực tiếp theo chu kỳ.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/battery">Chỉnh sửa →</a>
        </div>
        <div class="admin-mini-plans">
            <?php foreach ($batteryPlans ?? [] as $bp): ?>
            <div class="admin-mini-plan">
                <div>
                    <strong>Gói <?= htmlspecialchars($bp['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <small><?= htmlspecialchars($bp['description'], ENT_QUOTES, 'UTF-8') ?></small>
                </div>
                <div style="text-align:right">
                    <div class="admin-mini-plan-price"><?= number_format((float)$bp['price'], 0, ',', '.') ?> ₫<span>/tháng</span></div>
                    <span class="status-pill <?= !empty($bp['is_active']) ? 'success' : 'muted' ?>"><?= !empty($bp['is_active']) ? 'Đang mở' : 'Đang ẩn' ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
