<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$payStatusText = [
    'unpaid'                   => 'Chưa thanh toán',
    'pending_deposit_approval' => 'Chờ duyệt cọc 30%',
    'paid_deposit'             => 'Đã duyệt cọc 30%',
    'paid'                     => 'Đã thanh toán đủ 100%',
][$invoice['payment_status']] ?? $invoice['payment_status'];
$defaultBuyerEmail = ($invoice['customer_email'] !== '' ? $invoice['customer_email'] : ($currentUser['email'] ?? ''));
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span>Hóa đơn <?= htmlspecialchars($invoice['invoice_code'], ENT_QUOTES, 'UTF-8') ?></span></nav>

    <div class="card" style="padding:32px;max-width:920px;margin:auto">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;border-bottom:2px solid #0052cc;padding-bottom:18px">
            <div>
                <span class="status-badge badge-blue">HÓA ĐƠN GIÁ TRỊ GIA TĂNG ĐIỆN TỬ (VAT)</span>
                <h2 style="margin:8px 0 4px"><?= htmlspecialchars($invoice['seller_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <div class="muted" style="font-size:13px">Mã số thuế: <?= htmlspecialchars($invoice['seller_tax_code'], ENT_QUOTES, 'UTF-8') ?> · Hotline: <?= htmlspecialchars($invoice['seller_hotline'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div style="text-align:right">
                <div style="font-size:20px;font-weight:800;color:#dc2626"><?= htmlspecialchars($invoice['invoice_code'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="muted" style="font-size:13px">Đơn hàng: #<?= htmlspecialchars($invoice['order_code'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="muted" style="font-size:13px">Ngày tạo: <?= FormatHelper::formatDate($invoice['created_at']) ?></div>
            </div>
        </div>

        <div class="form-grid" style="margin:20px 0">
            <div class="card" style="padding:16px;background:#f8fafc">
                <div class="muted" style="font-size:12px;font-weight:700">KHÁCH HÀNG</div>
                <p style="margin:6px 0 0">
                    <strong><?= htmlspecialchars($invoice['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                    SĐT: <?= htmlspecialchars($invoice['customer_phone'], ENT_QUOTES, 'UTF-8') ?><br>
                    Email: <?= htmlspecialchars($invoice['customer_email'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
            <div class="card" style="padding:16px;background:#f8fafc">
                <div class="muted" style="font-size:12px;font-weight:700">THANH TOÁN & GIAO NHẬN</div>
                <p style="margin:6px 0 0">
                    Phương thức: <strong><?= htmlspecialchars(strtoupper((string)$invoice['payment_method']), ENT_QUOTES, 'UTF-8') ?></strong><br>
                    Địa chỉ: <?= htmlspecialchars($invoice['shipping_address'], ENT_QUOTES, 'UTF-8') ?><br>
                    Trạng thái TT: <span class="status-badge badge-green"><?= htmlspecialchars($payStatusText, ENT_QUOTES, 'UTF-8') ?></span>
                </p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Sản phẩm / Biến thể</th>
                        <th>SL</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoice['items'] as $idx => $item): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="muted" style="font-size:12px"><?= htmlspecialchars($item['variant_name'] ?? 'Tiêu chuẩn', ENT_QUOTES, 'UTF-8') ?></div>
                        </td>
                        <td><?= (int)$item['quantity'] ?></td>
                        <td><?= FormatHelper::formatMoney($item['price']) ?></td>
                        <td><strong><?= FormatHelper::formatMoney((float)$item['price'] * (int)$item['quantity']) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="max-width:400px;margin:20px 0 0 auto;display:flex;flex-direction:column;gap:8px;font-size:14px">
            <div style="display:flex;justify-content:space-between"><span>Tạm tính</span><b><?= FormatHelper::formatMoney($invoice['subtotal']) ?></b></div>
            <div style="display:flex;justify-content:space-between"><span>Giảm giá<?= $invoice['voucher_code'] ? ' (' . htmlspecialchars($invoice['voucher_code'], ENT_QUOTES, 'UTF-8') . ')' : '' ?></span><b style="color:#059669">-<?= FormatHelper::formatMoney($invoice['discount_amount']) ?></b></div>
            <?php if (!empty($invoice['ship_fee']) && (float)$invoice['ship_fee'] > 0): ?>
            <div style="display:flex;justify-content:space-between"><span>Phí giao tận nhà (<?= (float)($invoice['ship_km'] ?? 0) ?> km)</span><b style="color:#dc2626">+<?= FormatHelper::formatMoney($invoice['ship_fee']) ?></b></div>
            <?php endif; ?>
            <div style="display:flex;justify-content:space-between" class="muted"><span>Giá trước thuế (VAT <?= (int)$invoice['tax_rate'] ?>%)</span><span><?= FormatHelper::formatMoney($invoice['pre_tax_amount']) ?></span></div>
            <div style="display:flex;justify-content:space-between" class="muted"><span>Thuế GTGT (10%)</span><span><?= FormatHelper::formatMoney($invoice['tax_amount']) ?></span></div>
            <hr style="border:0;border-top:1px solid #e2e8f0;width:100%">
            <div style="display:flex;justify-content:space-between;font-size:17px"><span>Tổng cộng thanh toán</span><b style="color:#0052cc"><?= FormatHelper::formatMoney($invoice['total_amount']) ?></b></div>
            <div style="display:flex;justify-content:space-between"><span>Đã cọc</span><b><?= FormatHelper::formatMoney($invoice['deposit_amount']) ?></b></div>
            <div style="display:flex;justify-content:space-between"><span>Còn lại</span><b><?= FormatHelper::formatMoney($invoice['remaining_amount']) ?></b></div>
        </div>

        <div style="margin-top:26px;padding:18px;background:#fef2f2;border:1.5px solid #fecaca;border-radius:12px">
            <h3 style="margin:0 0 6px;color:#991b1b">📧 Xuất &amp; Gửi Hóa Đơn Đỏ (VAT) về Gmail</h3>
            <p class="muted" style="margin:0 0 12px;font-size:13px">Khách hàng đã đăng ký &amp; đăng nhập tài khoản ESFAST có thể xuất bản Hóa đơn đỏ điện tử (Mẫu 01GTKT0/001) trực tiếp về Gmail.</p>
            <?php if (empty($order['user_id'])): ?>
                <p style="margin:0;color:#b91c1c;font-size:13px">Đơn hàng khách vãng lai chưa gắn tài khoản đăng nhập. Vui lòng đăng ký tài khoản rồi đăng nhập để sử dụng tính năng gửi hóa đơn về email.</p>
            <?php else: ?>
                <form action="<?= BASE_URL ?>/orders/send-vat-email/<?= (int)$order['id'] ?>" method="post" class="form-grid" style="align-items:end">
                    <?= CsrfHelper::field() ?>
                    <div class="field">
                        <label>Gmail nhận hóa đơn *</label>
                        <input type="email" required name="buyer_email" value="<?= htmlspecialchars($defaultBuyerEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="tenban@gmail.com">
                    </div>
                    <div class="field">
                        <label>Tên cá nhân / Công ty</label>
                        <input name="company_name" value="<?= htmlspecialchars($invoice['customer_name'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="field">
                        <label>Mã số thuế (tùy chọn)</label>
                        <input name="tax_code" placeholder="Nhập MST nếu xuất công ty">
                    </div>
                    <div>
                        <button class="btn btn-primary" style="background:#dc2626;border-color:#dc2626" type="submit">🧾 Gửi Hóa Đơn Đỏ về Gmail</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <div style="margin-top:24px;display:flex;gap:10px;justify-content:flex-end">
            <a class="btn btn-outline" href="<?= BASE_URL ?>/orders/detail/<?= (int)$order['id'] ?>">← Quay lại đơn hàng</a>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/orders">Danh sách đơn hàng</a>
        </div>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
