<?php
use App\Helpers\AuthHelper;
use App\Helpers\CsrfHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$user = AuthHelper::getCurrentUser();
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Đăng ký lái thử</span></nav>

    <div class="es-testride-grid">
        <section class="es-testride-hero">
            <span class="auth-pro-eyebrow">⚡ ESFAST TEST RIDE EXPERIENCE</span>
            <h1>Trải nghiệm thực tế xe máy điện <span>ESFAST</span></h1>
            <p>Đăng ký lịch hẹn lái thử miễn phí tại Showroom gần nhất. Đội ngũ kỹ thuật viên ESFAST sẽ chuẩn bị sẵn mẫu xe và pin đầy 100% đón bạn.</p>

            <img src="<?= ASSETS_URL ?>/images/ai_auth_showcase.jpg"
                 alt="Trải nghiệm lái thử xe máy điện ESFAST"
                 onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>/images/products/bike_theon_s.jpg';">

            <div class="es-testride-steps">
                <div>
                    <b>01</b>
                    <div>
                        <strong>Chọn mẫu xe yêu thích</strong>
                        <small>Đầy đủ các dòng Theon S, Vento S, Klara S2, Feliz S, Evo 200.</small>
                    </div>
                </div>
                <div>
                    <b>02</b>
                    <div>
                        <strong>Xác nhận lịch hẹn trong 15 phút</strong>
                        <small>Chuyên viên Showroom chủ động gọi xác nhận khung giờ thuận tiện nhất.</small>
                    </div>
                </div>
                <div>
                    <b>03</b>
                    <div>
                        <strong>Trải nghiệm &amp; nhận ưu đãi riêng</strong>
                        <small>Tư vấn chi tiết phương án thuê/mua pin và tặng voucher khi đặt cọc tại chỗ.</small>
                    </div>
                </div>
            </div>
        </section>

        <section class="card" style="padding:28px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px">
                <span class="status-badge badge-blue">ĐẶT LỊCH MIỄN PHÍ</span>
                <span class="muted" style="font-size:12.5px">Hotline: <strong style="color:#0052cc"><?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></strong></span>
            </div>
            <h2 style="margin:0 0 6px">Đăng ký lịch lái thử xe điện</h2>
            <p class="muted" style="margin:0 0 20px">Điền thông tin bên dưới để giữ lịch trải nghiệm tại Showroom ESFAST.</p>

            <form action="<?= BASE_URL ?>/page/submit-test-ride" method="post">
                <?= CsrfHelper::field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label>Họ và tên *</label>
                        <input required name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Nguyễn Văn A">
                    </div>
                    <div class="field">
                        <label>Số điện thoại *</label>
                        <input required name="phone" value="<?= htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="09xxxxxxxx">
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="email@example.com">
                    </div>
                    <div class="field">
                        <label>Mẫu xe muốn lái thử *</label>
                        <select name="bike_model" required>
                            <option value="">-- Chọn mẫu xe ESFAST --</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Showroom trải nghiệm *</label>
                        <?php if (!empty($showrooms)): ?>
                            <select name="location" required>
                                <?php foreach ($showrooms as $sr):
                                    $locText = $sr['name'] . (!empty($sr['address']) ? ' — ' . $sr['address'] : '');
                                ?>
                                    <option value="<?= htmlspecialchars($sr['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($locText, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input required name="location" value="Showroom ESFAST Cầu Giấy">
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label>Ngày mong muốn *</label>
                        <input required type="date" name="preferred_date" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                </div>

                <div class="field" style="margin-top:14px">
                    <label>Ghi chú thêm (khung giờ, nhu cầu tư vấn pin...)</label>
                    <textarea name="message" placeholder="VD: Tôi muốn lái thử khung giờ 9h–11h sáng và tìm hiểu thêm gói đổi pin Smart..."></textarea>
                </div>

                <button class="btn btn-primary" style="width:100%;min-height:46px;margin-top:16px;font-size:15px" type="submit">✓ Gửi đăng ký lái thử ngay</button>
            </form>

            <?php if (!empty($showrooms)): ?>
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0">
                <div class="muted" style="font-size:12px;font-weight:700;margin-bottom:8px">SHOWROOM ĐANG MỞ LỊCH LÁI THỬ:</div>
                <div style="display:flex;flex-wrap:wrap;gap:8px">
                    <?php foreach ($showrooms as $sr): ?>
                        <span class="status-badge badge-gray">📍 <?= htmlspecialchars($sr['name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
