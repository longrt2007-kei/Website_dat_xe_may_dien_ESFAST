<?php
use App\Helpers\CsrfHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/auth.css?v=9">
<div class="auth-pro-page">
  <div class="auth-pro-backdrop"></div>
  <div class="auth-pro-container">
    <div class="auth-pro-topbar">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a>
        <span>›</span>
        <strong>Tạo tài khoản ESFAST ID</strong>
      </nav>
      <div class="auth-support-pill">
        <span class="pulse-dot"></span>
        <span>Hỗ trợ đăng ký: <strong><?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></strong></span>
      </div>
    </div>

    <div class="auth-reg-shell">
      <div class="auth-reg-left">
        <section class="auth-reg-hero">
          <span class="auth-pro-eyebrow">⚡ ESFAST ID · THÀNH VIÊN MỚI</span>
          <h1>Gia nhập cộng đồng xe điện thông minh <span>ESFAST</span></h1>
          <p>Mở khóa toàn bộ đặc quyền quản lý phương tiện kết nối thông minh, giải pháp sạc &amp; đổi pin mượt mà và kết nối cộng đồng sống xanh.</p>

          <div class="auth-reg-visual">
            <img src="<?= ASSETS_URL ?>/images/ai_auth_showcase.jpg" alt="ESFAST Smart Electric Scooter">
          </div>

          <div class="auth-reg-metrics">
            <div>
              <small>QUÃNG ĐƯỜNG DI CHUYỂN</small>
              <strong>160+ km / lần sạc</strong>
            </div>
            <div>
              <small>MẠNG LƯỚI ĐỔI PIN</small>
              <strong>500+ Trạm toàn quốc</strong>
            </div>
          </div>
        </section>

        <section class="auth-perks-card">
          <h3>✨ Đặc quyền thành viên ESFAST ID</h3>
          <div class="auth-perk-list">
            <div class="auth-perk-item">
              <span class="perk-ico">🛵</span>
              <div>
                <strong>Đặt xe trực tuyến &amp; giữ suất ưu đãi</strong>
                <small>Đặt cọc online nhanh chóng, theo dõi tiến độ xử lý đơn hàng và lịch giao xe minh bạch.</small>
              </div>
            </div>
            <div class="auth-perk-item">
              <span class="perk-ico">🎟️</span>
              <div>
                <strong>Kho Voucher &amp; quà tặng thành viên</strong>
                <small>Nhận mã giảm giá độc quyền khi mua xe điện, phụ kiện và các gói dịch vụ chính hãng.</small>
              </div>
            </div>
            <div class="auth-perk-item">
              <span class="perk-ico">🔋</span>
              <div>
                <strong>Quản lý gói thuê &amp; đổi pin linh hoạt</strong>
                <small>Đăng ký, nâng cấp gói đổi pin theo tháng và tra cứu trạm đổi pin gần nhất mọi lúc.</small>
              </div>
            </div>
            <div class="auth-perk-item">
              <span class="perk-ico">🛡️</span>
              <div>
                <strong>Bảo hành điện tử &amp; hỗ trợ 24/7</strong>
                <small>Lưu trữ hồ sơ xe chính chủ, lịch bảo dưỡng định kỳ và kết nối tổng đài kỹ thuật tức thì.</small>
              </div>
            </div>
          </div>
        </section>
      </div>

      <section class="auth-pro-card auth-reg-card">
        <div class="auth-pro-card-head">
          <div class="auth-card-badges">
            <span class="status-badge badge-blue">ĐĂNG KÝ TÀI KHOẢN MỚI</span>
            <span class="auth-ssl-badge">✓ Miễn phí 100%</span>
          </div>
          <h2>Tạo tài khoản ESFAST ID</h2>
          <p>Chỉ mất 1 phút để bắt đầu trải nghiệm hệ sinh thái xe điện thông minh.</p>
        </div>

        <form action="<?= BASE_URL ?>/auth/handle-register" method="post" class="auth-pro-form">
          <?= CsrfHelper::field() ?>

          <div class="auth-pro-field">
            <label for="reg-fullname">Họ và tên *</label>
            <div class="auth-input-box">
              <span class="auth-input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <input id="reg-fullname" required name="full_name" autocomplete="name" placeholder="Ví dụ: Nguyễn Văn An">
            </div>
          </div>

          <div class="auth-form-2col">
            <div class="auth-pro-field">
              <label for="reg-phone">Số điện thoại</label>
              <div class="auth-input-box">
                <span class="auth-input-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
                <input id="reg-phone" name="phone" autocomplete="tel" placeholder="09xx xxx xxx">
              </div>
            </div>

            <div class="auth-pro-field">
              <label for="reg-email">Email *</label>
              <div class="auth-input-box">
                <span class="auth-input-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </span>
                <input id="reg-email" required type="email" name="email" autocomplete="email" placeholder="ten@example.com">
              </div>
            </div>
          </div>

          <div class="auth-pro-field">
            <label for="reg-password">Mật khẩu * (tối thiểu 6 ký tự)</label>
            <div class="auth-input-box">
              <span class="auth-input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <input id="reg-password" required type="password" name="password" minlength="6" autocomplete="new-password" placeholder="Nhập mật khẩu tối thiểu 6 ký tự">
            </div>
          </div>

          <label class="auth-check-row">
            <input type="checkbox" required checked>
            <span>Tôi đồng ý với Điều khoản dịch vụ và Chính sách bảo mật dữ liệu cá nhân của ESFAST. Tài khoản sẽ được kích hoạt ngay sau khi đăng ký.</span>
          </label>

          <button class="auth-pro-submit" type="submit">Đăng ký tài khoản ngay →</button>
        </form>

        <div class="auth-pro-note">
          <strong>Tài khoản trải nghiệm có sẵn:</strong> Khách hàng <code>customer / 123456</code> · Quản trị <code>admin / admin123</code>
        </div>

        <div class="auth-pro-register">
          Đã có tài khoản ESFAST? <a href="<?= BASE_URL ?>/auth/login">Đăng nhập tại đây</a>
        </div>
      </section>
    </div>

    <div class="auth-trust-strip">
      <div>
        <span>🔒</span>
        <div>
          <strong>Bảo mật đa tầng</strong>
          <small>Mã hóa chuẩn SSL 256-bit</small>
        </div>
      </div>
      <div>
        <span>⚡</span>
        <div>
          <strong>Đồng bộ hệ sinh thái</strong>
          <small>1 tài khoản cho mọi dịch vụ</small>
        </div>
      </div>
      <div>
        <span>🎧</span>
        <div>
          <strong>Hỗ trợ 24/7</strong>
          <small>Tổng đài <?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></small>
        </div>
      </div>
      <div>
        <span>🌱</span>
        <div>
          <strong>Mạng lưới xanh</strong>
          <small>Phủ sóng trạm đổi pin toàn quốc</small>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
