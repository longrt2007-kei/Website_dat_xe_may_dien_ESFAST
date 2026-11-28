<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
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
                    Phương thức: <strong><?= htmlspecialchars($invoice['payment_method'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                    Địa chỉ: <?= htmlspecialchars($invoice['shipping_address'], ENT_QUOTES, 'UTF-8') ?><br>
                    Trạng thái TT: <span class="status-badge badge-green"><?= htmlspecialchars($invoice['payment_status'], ENT_QUOTES, 'UTF-8') ?></span>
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
            <div style="display:flex;justify-content:space-between" class="muted"><span>Giá trước thuế (VAT <?= (int)$invoice['tax_rate'] ?>%)</span><span><?= FormatHelper::formatMoney($invoice['pre_tax_amount']) ?></span></div>
            <div style="display:flex;justify-content:space-between" class="muted"><span>Thuế GTGT (10%)</span><span><?= FormatHelper::formatMoney($invoice['tax_amount']) ?></span></div>
            <hr style="border:0;border-top:1px solid #e2e8f0;width:100%">
            <div style="display:flex;justify-content:space-between;font-size:17px"><span>Tổng cộng thanh toán</span><b style="color:#0052cc"><?= FormatHelper::formatMoney($invoice['total_amount']) ?></b></div>
            <div style="display:flex;justify-content:space-between"><span>Đã cọc</span><b><?= FormatHelper::formatMoney($invoice['deposit_amount']) ?></b></div>
            <div style="display:flex;justify-content:space-between"><span>Còn lại</span><b><?= FormatHelper::formatMoney($invoice['remaining_amount']) ?></b></div>
        </div>

        <div style="margin-top:24px;display:flex;gap:10px;justify-content:flex-end">
            <a class="btn btn-outline" href="<?= BASE_URL ?>/orders/detail/<?= (int)$order['id'] ?>">← Quay lại đơn hàng</a>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/orders">Danh sách đơn hàng</a>
        </div>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
