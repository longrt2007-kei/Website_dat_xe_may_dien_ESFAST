<?php
use App\Helpers\AuthHelper;
use App\Helpers\CartHelper;
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$activePrice = (float)($product['sale_price'] ?: $product['price']);
$hasDiscount = !empty($product['sale_price']) && (float)$product['sale_price'] < (float)$product['price'];
$discountPct = $hasDiscount ? round((1 - ((float)$product['sale_price'] / (float)$product['price'])) * 100) : 0;
$mainImg = ProductImageHelper::url($product['name'], $product['image'] ?? null);
$galleryImgs = ProductImageHelper::gallery($product['name']);
$batteryOptions = CartHelper::getBatteryOptions();

$specLabels = [
    'max_speed'        => 'Tốc độ tối đa (km/h)',
    'max_distance'     => 'Quãng đường / 1 lần sạc (km)',
    'motor_power'      => 'Công suất động cơ',
    'battery_type'     => 'Loại pin',
    'battery_capacity' => 'Dung lượng pin',
    'charging_time'    => 'Thời gian sạc',
    'weight'           => 'Trọng lượng',
    'waterproof'       => 'Chuẩn chống nước',
    'trunk_capacity'   => 'Dung tích cốp',
];
?>
<div class="es-container">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> /
        <a href="<?= BASE_URL ?>/category/<?= (int)$product['category_id'] ?>"><?= htmlspecialchars($product['category_name'] ?? 'Danh mục', ENT_QUOTES, 'UTF-8') ?></a> /
        <span><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
    </nav>

    <div class="card pd-pro-shell">
        <div class="pd-pro-grid">
            <div class="pd-gallery-col">
                <div class="pd-main-frame">
                    <img src="<?= htmlspecialchars($mainImg, ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="pd-frame-badges">
                        <span class="status-badge badge-blue">⚡ Pin LFP Thế Hệ Mới</span>
                        <span class="status-badge badge-green">🔋 Hỗ trợ đổi pin 24/7</span>
                    </div>
                </div>

                <div class="pd-thumb-row">
                    <?php foreach ($galleryImgs as $idx => $gUrl): ?>
                        <div class="pd-thumb-item <?= $idx === 0 ? 'active' : '' ?>">
                            <img src="<?= htmlspecialchars($gUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Góc nhìn <?= $idx + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pd-trust-grid">
                    <div><span>🛡️</span><strong>Bảo hành 5 năm</strong><small>Chính hãng toàn quốc</small></div>
                    <div><span>🔋</span><strong>Đổi pin 90s</strong><small>Mạng lưới trạm ESFAST</small></div>
                    <div><span>💳</span><strong>Cọc 30% giữ xe</strong><small>Hoàn cọc minh bạch</small></div>
                </div>
            </div>

            <div class="pd-info-col">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span class="status-badge badge-blue"><?= htmlspecialchars($product['brand_name'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="status-badge badge-gray"><?= htmlspecialchars($product['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="muted" style="font-size:12px">SKU: <?= htmlspecialchars($product['sku'], ENT_QUOTES, 'UTF-8') ?> · 👁️ <?= (int)$product['view_count'] ?> lượt xem</span>
                </div>

                <h1 class="pd-title"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>

                <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;flex-wrap:wrap">
                    <span style="color:#f59e0b;font-weight:800">★ <?= number_format((float)($ratingStats['avg'] ?? 0), 1) ?></span>
                    <span class="muted" style="font-size:13px">(<?= (int)($ratingStats['total'] ?? 0) ?> đánh giá đã duyệt)</span>
                    <span class="status-badge <?= (int)$product['stock_quantity'] > 0 ? 'badge-green' : 'badge-red' ?>">
                        <?= (int)$product['stock_quantity'] > 0 ? ('Sẵn sàng giao: ' . (int)$product['stock_quantity'] . ' xe') : 'Tạm hết hàng' ?>
                    </span>
                </div>

                <div class="pd-price-box">
                    <div>
                        <span class="price" style="font-size:32px"><?= FormatHelper::formatMoney($activePrice) ?></span>
                        <?php if ($hasDiscount): ?>
                            <span class="old-price" style="font-size:16px"><?= FormatHelper::formatMoney($product['price']) ?></span>
                            <span class="status-badge badge-red" style="margin-left:8px">-<?= $discountPct ?>%</span>
                        <?php endif; ?>
                        <div class="muted" style="font-size:12.5px;margin-top:4px">Giá niêm yết đã gồm VAT · Đặt cọc giữ xe 30% (chỉ từ <strong><?= FormatHelper::formatMoney(ceil($activePrice * CartHelper::DEPOSIT_RATE)) ?></strong>)</div>
                    </div>
                </div>

                <?php if (!empty($product['specs'])): ?>
                <div class="pd-quick-specs">
                    <div><small>TỐC ĐỘ TỐI ĐA</small><strong><?= (int)($product['specs']['max_speed'] ?? 80) ?> km/h</strong></div>
                    <div><small>QUÃNG ĐƯỜNG</small><strong><?= (int)($product['specs']['max_distance'] ?? 150) ?> km/sạc</strong></div>
                    <div><small>PIN LFP</small><strong><?= htmlspecialchars((string)($product['specs']['battery_capacity'] ?? '3.5 kWh'), ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><small>CHỐNG NƯỚC</small><strong><?= htmlspecialchars((string)($product['specs']['waterproof'] ?? 'IP67'), ENT_QUOTES, 'UTF-8') ?></strong></div>
                </div>
                <?php endif; ?>

                <p class="pd-desc"><?= nl2br(htmlspecialchars((string)($product['description'] ?? 'Động cơ điện thông minh, thiết kế hiện đại.'), ENT_QUOTES, 'UTF-8')) ?></p>

                <form action="<?= BASE_URL ?>/cart/add" method="post" class="pd-buy-form">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

                    <div class="form-grid">
                        <div class="field">
                            <label>1. Chọn phiên bản &amp; màu sắc</label>
                            <select name="variant_id">
                                <?php if (!empty($product['variants'])): foreach ($product['variants'] as $v): ?>
                                    <option value="<?= (int)$v['id'] ?>" <?= (int)$v['stock'] <= 0 ? 'disabled' : '' ?>>
                                        <?= htmlspecialchars(($v['version_name'] ?? '') . ' - ' . ($v['color_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        · <?= FormatHelper::formatMoney($v['price']) ?> (Còn <?= (int)$v['stock'] ?>)
                                    </option>
                                <?php endforeach; else: ?>
                                    <option value="">Tiêu chuẩn · <?= FormatHelper::formatMoney($activePrice) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label>Số lượng</label>
                            <input type="number" name="quantity" value="1" min="1" max="20">
                        </div>
                    </div>

                    <div class="pd-battery-picker">
                        <div class="pd-picker-head">
                            <label>2. Tùy chọn Pin &amp; Hỗ trợ đổi pin *</label>
                            <a href="<?= BASE_URL ?>/battery-swap" target="_blank">Xem bảng giá trạm đổi pin ↗</a>
                        </div>
                        <div class="pd-battery-options">
                            <?php $idx = 0; foreach ($batteryOptions as $code => $opt): $idx++; ?>
                            <label class="pd-battery-option">
                                <input type="radio" name="battery_option" value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" <?= $idx === 1 ? 'checked' : '' ?>>
                                <div class="pd-bat-body">
                                    <div class="pd-bat-top">
                                        <strong><?= htmlspecialchars($opt['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <span class="pd-bat-price">
                                            <?= $opt['addon_price'] > 0 ? ('+' . FormatHelper::formatMoney($opt['addon_price'])) : 'Từ 199k/tháng' ?>
                                        </span>
                                    </div>
                                    <small><?= htmlspecialchars($opt['desc'], ENT_QUOTES, 'UTF-8') ?></small>
                                    <span class="pd-bat-tag">⚡ Hỗ trợ đổi pin tại trạm 24/7</span>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <!-- === GÓI THUÊ PIN: hiện khi chọn tùy chọn swap_support === -->
                        <div id="swap-plan-picker" style="display:none;margin-top:14px">
                            <div style="font-size:13px;font-weight:600;color:#1e3a8a;margin-bottom:10px">
                                🔋 Chọn gói thuê pin đề xuất cho bạn:
                            </div>
                            <div class="swap-plan-cards" style="display:grid;gap:10px">

                                <!-- Gói Eco -->
                                <label class="swap-plan-card" style="display:flex;align-items:flex-start;gap:12px;border:1.5px solid #e2e8f0;border-radius:12px;padding:12px 14px;cursor:pointer;transition:border-color .18s,background .18s">
                                    <input type="radio" name="swap_plan" value="Eco" style="margin-top:3px;accent-color:#2563eb">
                                    <div style="flex:1">
                                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px">
                                            <strong style="font-size:14px;color:#1e3a8a">Gói Eco</strong>
                                            <span style="background:#eff6ff;color:#2563eb;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px">199.000 ₫/tháng</span>
                                        </div>
                                        <div style="font-size:12.5px;color:#64748b;margin-top:4px">Tối đa 500 km/tháng · 4 lượt đổi pin · Phù hợp nội đô hàng ngày</div>
                                    </div>
                                </label>

                                <!-- Gói Smart (đề xuất) -->
                                <label class="swap-plan-card swap-plan-featured" style="display:flex;align-items:flex-start;gap:12px;border:2px solid #2563eb;border-radius:12px;padding:12px 14px;cursor:pointer;background:#f0f7ff;position:relative;transition:border-color .18s,background .18s">
                                    <span style="position:absolute;top:-10px;left:14px;background:#2563eb;color:#fff;font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px">ĐỀ XUẤT</span>
                                    <input type="radio" name="swap_plan" value="Smart" checked style="margin-top:3px;accent-color:#2563eb">
                                    <div style="flex:1">
                                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px">
                                            <strong style="font-size:14px;color:#1e3a8a">Gói Smart</strong>
                                            <span style="background:#2563eb;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px">349.000 ₫/tháng</span>
                                        </div>
                                        <div style="font-size:12.5px;color:#1e40af;margin-top:4px">Tối đa 1.200 km/tháng · 12 lượt đổi pin · Cân bằng chi phí &amp; tần suất</div>
                                    </div>
                                </label>

                                <!-- Gói Pro -->
                                <label class="swap-plan-card" style="display:flex;align-items:flex-start;gap:12px;border:1.5px solid #e2e8f0;border-radius:12px;padding:12px 14px;cursor:pointer;transition:border-color .18s,background .18s">
                                    <input type="radio" name="swap_plan" value="Pro" style="margin-top:3px;accent-color:#2563eb">
                                    <div style="flex:1">
                                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px">
                                            <strong style="font-size:14px;color:#1e3a8a">Gói Pro</strong>
                                            <span style="background:#7c3aed;color:#fff;font-size:12px;font-weight:700;padding:3px 10px;border-radius:20px">499.000 ₫/tháng</span>
                                        </div>
                                        <div style="font-size:12.5px;color:#64748b;margin-top:4px">Không giới hạn km · Đổi pin 24/7 mọi trạm · Hỗ trợ cứu hộ pin lưu động</div>
                                    </div>
                                </label>

                            </div>
                            <div style="font-size:11.5px;color:#94a3b8;margin-top:8px">* Gói thuê pin áp dụng khi xe được bàn giao. Có thể thay đổi sau khi nhận xe.</div>
                        </div>
                        <script>
                        (function(){
                            function syncSwapPicker(){
                                var checked = document.querySelector('input[name="battery_option"]:checked');
                                var picker = document.getElementById('swap-plan-picker');
                                if (!picker) return;
                                // Hiện khi chọn tùy chọn có "swap_support" hoặc giá từ 0đ (thuê pin)
                                var val = checked ? checked.value : '';
                                picker.style.display = (val === 'swap_support' || val === 'rent') ? 'block' : 'none';
                                // Animate
                                if (picker.style.display === 'block') {
                                    picker.style.opacity = '0';
                                    picker.style.transform = 'translateY(-8px)';
                                    setTimeout(function(){
                                        picker.style.transition = 'opacity .22s, transform .22s';
                                        picker.style.opacity = '1';
                                        picker.style.transform = 'translateY(0)';
                                    }, 10);
                                }
                            }
                            document.querySelectorAll('input[name="battery_option"]').forEach(function(r){
                                r.addEventListener('change', syncSwapPicker);
                            });
                            syncSwapPicker();
                        })();
                        </script>
                    </div>

                    <div class="pd-cta-row">
                        <button class="btn btn-outline" type="submit">🛒 Thêm vào giỏ hàng</button>
                        <button class="btn btn-primary" type="submit" name="buy_now" value="1">⚡ Đặt cọc giữ xe 30%</button>
                        <a class="btn btn-secondary" href="<?= BASE_URL ?>/compare?ids=<?= (int)$product['id'] ?>">⇄ So sánh</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="pd-tech-section">
            <div class="section-head" style="margin:0 0 18px">
                <div>
                    <span class="es-section-kicker">ENGINEERING HIGHLIGHTS</span>
                    <h2>Đột phá công nghệ trên <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                </div>
            </div>
            <div class="pd-tech-grid">
                <article>
                    <span>⚙️</span>
                    <h3>Động cơ hiệu suất cao</h3>
                    <p>Công suất mạnh mẽ <?= htmlspecialchars((string)($product['specs']['motor_power'] ?? '3000W+'), ENT_QUOTES, 'UTF-8') ?>, vận hành êm ái và tăng tốc tức thì trên mọi cung đường đô thị.</p>
                </article>
                <article>
                    <span>🔋</span>
                    <h3>Pin LFP thế hệ mới &amp; Đổi pin linh hoạt</h3>
                    <p>Tuổi thọ trên 2.000 chu kỳ sạc, tùy chọn trọn gói sở hữu pin, mua pin ngoài dự phòng hoặc thuê bao đổi pin tại trạm.</p>
                </article>
                <article>
                    <span>💧</span>
                    <h3>Chuẩn chống nước <?= htmlspecialchars((string)($product['specs']['waterproof'] ?? 'IP67'), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p>Hoạt động bền bỉ ngay cả khi đi qua vùng ngập nước sâu tới 0,5m trong 30 phút, an toàn tuyệt đối mùa mưa.</p>
                </article>
            </div>
        </div>

        <div style="margin-top:30px">
            <h2>Thông số kỹ thuật chi tiết</h2>
            <?php if (!empty($product['specs'])): ?>
            <div class="table-wrap">
                <table class="table">
                    <?php foreach ($product['specs'] as $k => $v): if ($k === 'product_id') continue; ?>
                    <tr>
                        <th style="width:320px"><?= htmlspecialchars($specLabels[$k] ?? ucwords(str_replace('_', ' ', $k)), ENT_QUOTES, 'UTF-8') ?></th>
                        <td><strong><?= htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8') ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php else: ?>
                <p class="muted">Đang cập nhật bảng thông số kỹ thuật.</p>
            <?php endif; ?>
        </div>

        <div class="pd-cost-card">
            <div>
                <span class="es-section-kicker">COST ESTIMATE</span>
                <h3>Dự toán chi phí đặt xe &amp; lăn bánh tham khảo</h3>
                <p class="muted" style="margin:4px 0 0">Áp dụng mức đặt cọc 30% giá trị đơn hàng, 70% còn lại thanh toán khi nhận xe.</p>
            </div>
            <div class="pd-cost-rows">
                <div><span>Giá xe niêm yết</span><strong><?= FormatHelper::formatMoney($activePrice) ?></strong></div>
                <div><span>Trọn gói pin LFP (tùy chọn)</span><strong>+6.900.000 ₫ (hoặc thuê từ 199k/tháng)</strong></div>
                <div><span>Mua thêm pin ngoài dự phòng (tùy chọn)</span><strong>+11.900.000 ₫</strong></div>
                <div><span>Tiền đặt cọc giữ xe (30%)</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney(ceil($activePrice * CartHelper::DEPOSIT_RATE)) ?></strong></div>
            </div>
        </div>

        <div style="margin-top:34px;border-top:1px solid #e2e8f0;padding-top:26px" id="reviews">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px">
                <div>
                    <h2 style="margin:0">Đánh giá từ khách hàng (<?= (int)($ratingStats['total'] ?? 0) ?>)</h2>
                    <p class="muted" style="margin:4px 0 0">Điểm trung bình: <strong style="color:#f59e0b">★ <?= number_format((float)($ratingStats['avg'] ?? 0), 1) ?> / 5.0</strong></p>
                </div>
            </div>

            <div class="form-grid" style="align-items:start">
                <div>
                    <?php if (empty($reviews)): ?>
                        <div class="card" style="padding:20px;background:#f8fafc">
                            <p class="muted" style="margin:0">Chưa có đánh giá nào được duyệt cho mẫu xe này.</p>
                        </div>
                    <?php else: foreach ($reviews as $rev): ?>
                        <div class="card" style="padding:16px;margin-bottom:12px;background:#f8fafc">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                                <strong><?= htmlspecialchars($rev['full_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <span style="color:#f59e0b;font-weight:800"><?= str_repeat('★', (int)$rev['rating']) . str_repeat('☆', max(0, 5 - (int)$rev['rating'])) ?></span>
                            </div>
                            <p style="margin:8px 0 6px"><?= nl2br(htmlspecialchars($rev['comment'], ENT_QUOTES, 'UTF-8')) ?></p>
                            <div class="muted" style="font-size:12px"><?= FormatHelper::formatDate($rev['created_at']) ?> · Đã xác thực mua hàng</div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>

                <div class="card" style="padding:20px">
                    <h3 style="margin-top:0">Viết đánh giá sản phẩm</h3>
                    <?php if (!AuthHelper::isLoggedIn()): ?>
                        <p class="muted">Vui lòng <a href="<?= BASE_URL ?>/auth/login" style="color:#0052cc;font-weight:700">đăng nhập</a> bằng tài khoản đã mua mẫu xe này để gửi đánh giá.</p>
                    <?php elseif ($alreadyReviewed): ?>
                        <p class="muted">Bạn đã gửi đánh giá cho mẫu xe này. Bạn có thể xem trạng thái duyệt tại <a href="<?= BASE_URL ?>/review" style="color:#0052cc;font-weight:700">Đánh giá của tôi</a>.</p>
                    <?php elseif (!$canReview): ?>
                        <p class="muted">Chỉ khách hàng đã đặt mua mẫu xe <strong><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></strong> mới có thể gửi đánh giá.</p>
                    <?php else: ?>
                        <form action="<?= BASE_URL ?>/review/store" method="post">
                            <?= CsrfHelper::field() ?>
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                            <div class="field">
                                <label>Số sao đánh giá</label>
                                <select name="rating" required>
                                    <option value="5">★★★★★ — 5 sao (Rất hài lòng)</option>
                                    <option value="4">★★★★☆ — 4 sao (Hài lòng)</option>
                                    <option value="3">★★★☆☆ — 3 sao (Bình thường)</option>
                                    <option value="2">★★☆☆☆ — 2 sao (Chưa tốt)</option>
                                    <option value="1">★☆☆☆☆ — 1 sao (Không hài lòng)</option>
                                </select>
                            </div>
                            <div class="field" style="margin-top:10px">
                                <label>Nhận xét của bạn *</label>
                                <textarea name="comment" required minlength="8" placeholder="Chia sẻ trải nghiệm vận hành, pin, thiết kế..."></textarea>
                            </div>
                            <button class="btn btn-primary btn-sm" style="margin-top:12px" type="submit">Gửi đánh giá</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="es-container" style="padding-top:0">
    <h2>Sản phẩm liên quan gợi ý cho bạn</h2>
    <div class="grid products-grid">
        <?php foreach ($relatedProducts as $p): $rPrice = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div class="price"><?= FormatHelper::formatMoney($rPrice) ?></div>
                <div style="margin-top:auto;padding-top:12px">
                    <a class="btn btn-secondary btn-sm" style="width:100%" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Xem xe</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
