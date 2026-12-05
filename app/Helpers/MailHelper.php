<?php
// ==============================================================================
// ESFAST E-COMMERCE - AUTOMATED GMAIL & INVOICE EMAIL SERVICE
// ==============================================================================

namespace App\Helpers;

use App\Services\InvoiceService;
use Database;
use PDO;

class MailHelper {
    private static ?string $lastError = null;
    private static bool $lastSimulated = false;

    public static function getLastError(): ?string {
        return self::$lastError;
    }

    public static function wasSimulated(): bool {
        return self::$lastSimulated;
    }

    /**
     * Load SMTP config from .env/constants with optional fallback from site_settings.
     */
    private static function getMailConfig(): array {
        $host = defined('MAIL_HOST') ? MAIL_HOST : 'smtp.gmail.com';
        $port = defined('MAIL_PORT') ? (int)MAIL_PORT : 587;
        $user = defined('MAIL_USERNAME') ? trim((string)MAIL_USERNAME) : '';
        $pass = defined('MAIL_PASSWORD') ? trim((string)MAIL_PASSWORD) : '';
        $fromAddr = defined('MAIL_FROM_ADDRESS') ? trim((string)MAIL_FROM_ADDRESS) : 'cskh@esfast.vn';
        $fromName = defined('MAIL_FROM_NAME') ? trim((string)MAIL_FROM_NAME) : 'ESFAST Việt Nam';

        if (($user === '' || $pass === '') && class_exists('Database')) {
            try {
                $db = Database::getInstance();
                if ($db->isConnected()) {
                    $pdo = $db->getConnection();
                    $rows = $pdo->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('mail_username','mail_app_password','mail_from_name')")->fetchAll(PDO::FETCH_KEY_PAIR);
                    if ($user === '' && !empty($rows['mail_username'])) {
                        $user = trim((string)$rows['mail_username']);
                    }
                    if ($pass === '' && !empty($rows['mail_app_password'])) {
                        $pass = trim((string)$rows['mail_app_password']);
                    }
                    if (!empty($rows['mail_from_name'])) {
                        $fromName = trim((string)$rows['mail_from_name']);
                    }
                }
            } catch (\Throwable $e) {
                // Ignore if site_settings table is not ready yet
            }
        }

        if ($user !== '' && ($fromAddr === '' || $fromAddr === 'cskh@esfast.vn')) {
            $fromAddr = $user;
        }

        return [
            'host'      => $host ?: 'smtp.gmail.com',
            'port'      => $port ?: 587,
            'username'  => $user,
            'password'  => $pass,
            'from_addr' => $fromAddr ?: 'cskh@esfast.vn',
            'from_name' => $fromName ?: 'ESFAST Việt Nam',
        ];
    }

    /**
     * Resolve customer email from order or registered user record.
     */
    public static function resolveRecipientEmail(array $order, ?string $preferredEmail = null): ?string {
        $candidates = [
            trim((string)$preferredEmail),
            trim((string)($order['customer_email'] ?? '')),
        ];

        if (!empty($order['user_id']) && class_exists('Database')) {
            try {
                $db = Database::getInstance();
                if ($db->isConnected()) {
                    $stmt = $db->getConnection()->prepare("SELECT email FROM users WHERE id = :id AND status = 'active' LIMIT 1");
                    $stmt->execute(['id' => (int)$order['user_id']]);
                    $uEmail = trim((string)$stmt->fetchColumn());
                    if ($uEmail !== '') {
                        $candidates[] = $uEmail;
                    }
                }
            } catch (\Throwable $e) {
                // Ignore DB lookup fallback failure
            }
        }

        foreach ($candidates as $email) {
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
                return $email;
            }
        }
        return null;
    }

    /**
     * Check whether order belongs to a registered & active customer account (required for automated notifications/VAT email).
     */
    public static function isRegisteredCustomerOrder(array $order): bool {
        if (empty($order['user_id'])) {
            return false;
        }
        if (!class_exists('Database')) {
            return true;
        }
        try {
            $db = Database::getInstance();
            if ($db->isConnected()) {
                $stmt = $db->getConnection()->prepare("SELECT id FROM users WHERE id = :id AND status = 'active' LIMIT 1");
                $stmt->execute(['id' => (int)$order['user_id']]);
                return (bool)$stmt->fetchColumn();
            }
        } catch (\Throwable $e) {
            return true;
        }
        return true;
    }

    /**
     * Send Official Red VAT Invoice to Customer Email (Gmail)
     */
    public static function sendInvoiceEmail(array $order, array $invoiceData = []): bool {
        $toEmail = self::resolveRecipientEmail($order, $invoiceData['buyer_email'] ?? null);
        if (!$toEmail) {
            self::$lastError = 'Không có địa chỉ email hợp lệ để gửi hóa đơn.';
            return false;
        }

        $invoice = (new InvoiceService())->buildInvoice($order);
        $orderCode = $invoice['order_code'] ?: 'ESF-2026';
        $companyOrCustomer = trim((string)($invoiceData['company_name'] ?? '')) ?: (string)($order['customer_name'] ?? 'Quý khách');
        $customerName = htmlspecialchars($companyOrCustomer, ENT_QUOTES, 'UTF-8');
        $buyerTax = trim((string)($invoiceData['tax_code'] ?? ''));
        $invoiceCode = htmlspecialchars((string)($invoiceData['invoice_code'] ?? $invoice['invoice_code']), ENT_QUOTES, 'UTF-8');

        $fmt = static fn(float $n): string => number_format($n, 0, ',', '.') . ' ₫';
        $subtotalFmt = $fmt($invoice['subtotal']);
        $discountFmt = $fmt($invoice['discount_amount']);
        $shipFmt = $fmt((float)($invoice['ship_fee'] ?? 0));
        $preTaxFmt = $fmt($invoice['pre_tax_amount']);
        $vatFmt = $fmt($invoice['tax_amount']);
        $totalFmt = $fmt($invoice['total_amount']);
        $depositFmt = $fmt($invoice['deposit_amount']);
        $remainFmt = $fmt($invoice['remaining_amount']);

        $itemsRowsHtml = '';
        foreach ($invoice['items'] as $idx => $item) {
            $pName = htmlspecialchars((string)($item['product_name'] ?? 'Xe điện ESFAST'), ENT_QUOTES, 'UTF-8');
            $vName = htmlspecialchars((string)($item['variant_name'] ?? 'Tiêu chuẩn'), ENT_QUOTES, 'UTF-8');
            $qty = (int)($item['quantity'] ?? 1);
            $unit = $fmt((float)($item['price'] ?? 0));
            $line = $fmt((float)($item['price'] ?? 0) * $qty);
            $itemsRowsHtml .= "<tr style='border-bottom:1px solid #e2e8f0;'>
                <td style='padding:8px;'>" . ($idx + 1) . "</td>
                <td style='padding:8px;'><strong>{$pName}</strong><br><small style='color:#64748b'>{$vName}</small></td>
                <td style='padding:8px;text-align:center'>{$qty}</td>
                <td style='padding:8px;text-align:right'>{$unit}</td>
                <td style='padding:8px;text-align:right'><strong>{$line}</strong></td>
            </tr>";
        }

        $buyerTaxRow = $buyerTax !== ''
            ? "<tr style='border-bottom:1px solid #e2e8f0;'><td style='padding:8px;'>MST người mua:</td><td style='padding:8px;font-weight:bold;'>" . htmlspecialchars($buyerTax, ENT_QUOTES, 'UTF-8') . "</td></tr>"
            : '';
        $shipRow = (!empty($invoice['ship_fee']) && (float)$invoice['ship_fee'] > 0)
            ? "<tr style='border-bottom:1px solid #e2e8f0;'><td style='padding:8px;'>Phí giao tận nhà (" . (float)($invoice['ship_km'] ?? 0) . " km):</td><td style='padding:8px;text-align:right;color:#dc2626;'>+{$shipFmt}</td></tr>"
            : '';

        $subject = "HÓA ĐƠN ĐỎ ĐIỆN TỬ GTGT (VAT) #{$orderCode} - {$invoiceCode} | ESFAST VIỆT NAM";

        $htmlBody = "
        <div style='font-family:Arial,sans-serif;max-width:680px;margin:0 auto;background:#ffffff;border:2px solid #dc2626;border-radius:12px;overflow:hidden;'>
            <div style='background:linear-gradient(135deg,#991b1b,#dc2626);color:#ffffff;padding:24px;text-align:center;'>
                <h1 style='margin:0;font-size:21px;letter-spacing:0.3px;'>CÔNG TY CỔ PHẦN XE ĐIỆN THÔNG MINH ESFAST</h1>
                <p style='margin:6px 0 0;font-size:13px;opacity:0.95;'>HÓA ĐƠN GIÁ TRỊ GIA TĂNG ĐIỆN TỬ (HÓA ĐƠN ĐỎ VAT · Mẫu số: 01GTKT0/001)</p>
            </div>
            <div style='padding:24px;color:#0f172a;'>
                <p>Kính gửi: <strong>{$customerName}</strong>,</p>
                <p>Hệ thống ESFAST trân trọng gửi tới Quý khách bản thể hiện Hóa đơn GTGT điện tử (VAT 10%) cho đơn hàng <strong>#{$orderCode}</strong>:</p>

                <table style='width:100%;border-collapse:collapse;margin:16px 0;font-size:13.5px;border:1px solid #e2e8f0;'>
                    <tr style='background:#fef2f2;border-bottom:1px solid #e2e8f0;'>
                        <td style='padding:8px;'>Số hóa đơn điện tử:</td>
                        <td style='padding:8px;font-weight:bold;color:#dc2626;'>{$invoiceCode}</td>
                    </tr>
                    <tr style='border-bottom:1px solid #e2e8f0;'>
                        <td style='padding:8px;'>Đơn vị bán hàng / MST:</td>
                        <td style='padding:8px;font-weight:bold;'>" . htmlspecialchars(COMPANY_NAME, ENT_QUOTES, 'UTF-8') . " · MST: " . htmlspecialchars(COMPANY_TAX_CODE, ENT_QUOTES, 'UTF-8') . "</td>
                    </tr>
                    <tr style='background:#f8fafc;border-bottom:1px solid #e2e8f0;'>
                        <td style='padding:8px;'>Đơn vị / Cá nhân mua:</td>
                        <td style='padding:8px;font-weight:bold;'>{$customerName}</td>
                    </tr>
                    {$buyerTaxRow}
                    <tr style='border-bottom:1px solid #e2e8f0;'>
                        <td style='padding:8px;'>Địa chỉ nhận xe:</td>
                        <td style='padding:8px;'>" . htmlspecialchars((string)($order['shipping_address'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>
                    </tr>
                </table>

                " . ($itemsRowsHtml !== '' ? "
                <table style='width:100%;border-collapse:collapse;margin:16px 0;font-size:13px;border:1px solid #e2e8f0;'>
                    <thead>
                        <tr style='background:#f1f5f9;border-bottom:1px solid #cbd5e1;'>
                            <th style='padding:8px;text-align:left'>STT</th>
                            <th style='padding:8px;text-align:left'>Mẫu xe &amp; Gói pin</th>
                            <th style='padding:8px;text-align:center'>SL</th>
                            <th style='padding:8px;text-align:right'>Đơn giá</th>
                            <th style='padding:8px;text-align:right'>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>{$itemsRowsHtml}</tbody>
                </table>" : '') . "

                <table style='width:100%;border-collapse:collapse;margin:16px 0;font-size:13.5px;'>
                    <tr style='border-bottom:1px solid #e2e8f0;'><td style='padding:8px;'>Tạm tính (đã gồm VAT):</td><td style='padding:8px;text-align:right'>{$subtotalFmt}</td></tr>
                    <tr style='border-bottom:1px solid #e2e8f0;'><td style='padding:8px;'>Giảm giá voucher:</td><td style='padding:8px;text-align:right;color:#059669;'>-{$discountFmt}</td></tr>
                    {$shipRow}
                    <tr style='border-bottom:1px solid #e2e8f0;color:#475569;'><td style='padding:8px;'>Tiền hàng trước thuế GTGT:</td><td style='padding:8px;text-align:right'>{$preTaxFmt}</td></tr>
                    <tr style='border-bottom:1px solid #e2e8f0;color:#475569;'><td style='padding:8px;'>Thuế suất GTGT (VAT 10%):</td><td style='padding:8px;text-align:right'>{$vatFmt}</td></tr>
                    <tr style='background:#eff6ff;border-bottom:1px solid #bfdbfe;font-size:15px;'><td style='padding:10px;font-weight:bold;'>Tổng cộng thanh toán (100%):</td><td style='padding:10px;text-align:right;font-weight:bold;color:#0052cc;'>{$totalFmt}</td></tr>
                    <tr style='background:#ecfdf5;border-bottom:1px solid #a7f3d0;'><td style='padding:8px;'>Tiền cọc (30%):</td><td style='padding:8px;text-align:right;font-weight:bold;color:#059669;'>{$depositFmt}</td></tr>
                    <tr><td style='padding:8px;'>Còn lại (70%):</td><td style='padding:8px;text-align:right;font-weight:bold;'>{$remainFmt}</td></tr>
                </table>

                <p style='margin-top:20px;font-size:12px;color:#64748b;text-align:center;'>
                    Hóa đơn điện tử hợp lệ theo Nghị định 123/2020/NĐ-CP và Thông tư 78/2021/TT-BTC.<br>
                    Hotline hỗ trợ: <strong>" . htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') . "</strong> | Email: cskh@esfast.vn
                </p>
            </div>
        </div>";

        return self::deliver($toEmail, (string)($order['customer_name'] ?? 'Quý khách'), $subject, $htmlBody, "Order #{$orderCode} (VAT Invoice: {$invoiceCode})");
    }

    /**
     * Send Order Status / Pickup Notification Email to Customer Gmail
     */
    public static function sendOrderNotificationEmail(array $order, string $subject, string $headline, string $bodyHtml, ?string $toEmail = null): bool {
        $recipient = self::resolveRecipientEmail($order, $toEmail);
        if (!$recipient) {
            self::$lastError = 'Không có email hợp lệ để gửi thông báo.';
            return false;
        }
        $orderCode = htmlspecialchars((string)($order['order_code'] ?? ''), ENT_QUOTES, 'UTF-8');
        $customerName = htmlspecialchars((string)($order['customer_name'] ?? 'Quý khách'), ENT_QUOTES, 'UTF-8');
        $safeHeadline = htmlspecialchars($headline, ENT_QUOTES, 'UTF-8');

        $html = "
        <div style='font-family:Arial,sans-serif;max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;'>
            <div style='background:linear-gradient(135deg,#0f172a,#0052cc);color:#ffffff;padding:22px 24px;'>
                <div style='font-size:12px;letter-spacing:1px;opacity:0.85;'>ESFAST SMART ELECTRIC · THÔNG BÁO ĐƠN HÀNG</div>
                <h2 style='margin:6px 0 0;font-size:20px;'>{$safeHeadline}</h2>
            </div>
            <div style='padding:24px;color:#0f172a;font-size:14px;line-height:1.65;'>
                <p>Kính gửi <strong>{$customerName}</strong>,</p>
                <p>Đơn đặt xe mã <strong>#{$orderCode}</strong> của Quý khách có cập nhật mới:</p>
                <div style='background:#f8fafc;border-left:4px solid #0052cc;padding:14px 16px;border-radius:6px;margin:14px 0;'>
                    {$bodyHtml}
                </div>
                <p style='margin-top:18px;font-size:12.5px;color:#64748b;'>
                    Quý khách vui lòng đăng nhập tài khoản ESFAST để theo dõi chi tiết đơn hàng, lịch hẹn nhận xe và hóa đơn VAT điện tử.<br>
                    Hotline hỗ trợ: <strong>" . htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') . "</strong>
                </p>
            </div>
        </div>";

        return self::deliver($recipient, (string)($order['customer_name'] ?? 'Quý khách'), $subject, $html, "Order #{$orderCode} Notification");
    }

    /**
     * Deliver via PHPMailer (if installed), native PHP SMTP TLS client (for Gmail), or local log fallback.
     */
    private static function deliver(string $toEmail, string $toName, string $subject, string $htmlBody, string $logTag): bool {
        self::$lastError = null;
        self::$lastSimulated = false;
        $cfg = self::getMailConfig();

        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer') && $cfg['username'] !== '' && $cfg['password'] !== '') {
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = $cfg['host'];
                $mail->SMTPAuth   = true;
                $mail->Username   = $cfg['username'];
                $mail->Password   = $cfg['password'];
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = $cfg['port'];
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom($cfg['from_addr'], $cfg['from_name']);
                $mail->addAddress($toEmail, $toName);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = $htmlBody;
                $ok = $mail->send();
                self::writeLog("SENT via PHPMailer to {$toEmail} | {$logTag}");
                return $ok;
            } catch (\Throwable $e) {
                self::$lastError = $e->getMessage();
                error_log('[PHPMailer Error] ' . $e->getMessage());
            }
        }

        if ($cfg['username'] !== '' && $cfg['password'] !== '') {
            $smtpOk = self::sendViaSmtp($toEmail, $toName, $subject, $htmlBody, $cfg);
            if ($smtpOk) {
                self::writeLog("SENT via Gmail SMTP to {$toEmail} | {$logTag}");
                return true;
            }
            self::writeLog("SMTP FAILED ({$toEmail}) | {$logTag} | Error: " . (self::$lastError ?? 'unknown'));
            return false;
        }

        // Local fallback when SMTP credentials are not configured yet
        self::$lastSimulated = true;
        self::writeLog("SIMULATED (configure MAIL_USERNAME/MAIL_PASSWORD in .env or Admin Settings to send live Gmail) -> {$toEmail} | {$logTag} | Subject: {$subject}");
        return true;
    }

    private static function sendViaSmtp(string $toEmail, string $toName, string $subject, string $htmlBody, array $cfg): bool {
        $host = $cfg['host'];
        $port = (int)$cfg['port'];
        $useImplicitSsl = ($port === 465);
        $remote = ($useImplicitSsl ? 'ssl://' : 'tcp://') . $host . ':' . $port;

        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ]);
        $sock = @stream_socket_client($remote, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $ctx);
        if (!$sock) {
            self::$lastError = "Không thể kết nối SMTP {$host}:{$port} ({$errstr})";
            return false;
        }
        stream_set_timeout($sock, 12);

        $readResp = static function () use ($sock): array {
            $lines = '';
            $code = 0;
            while (($line = fgets($sock, 515)) !== false) {
                $lines .= $line;
                if (preg_match('/^(\d{3})([\s-])/', $line, $m)) {
                    $code = (int)$m[1];
                    if ($m[2] === ' ') {
                        break;
                    }
                } else {
                    break;
                }
            }
            return [$code, trim($lines)];
        };

        $expect = static function (array $validCodes, string $cmd = '') use ($sock, $readResp): bool {
            if ($cmd !== '') {
                fwrite($sock, $cmd . "\r\n");
            }
            [$code, $msg] = $readResp();
            if (!in_array($code, $validCodes, true)) {
                self::$lastError = "SMTP error [{$code}]: {$msg}";
                return false;
            }
            return true;
        };

        try {
            if (!$expect([220])) {
                fclose($sock);
                return false;
            }
            if (!$expect([250], 'EHLO localhost')) {
                fclose($sock);
                return false;
            }
            if (!$useImplicitSsl && $port === 587) {
                if (!$expect([220], 'STARTTLS')) {
                    fclose($sock);
                    return false;
                }
                if (!@stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    self::$lastError = 'Không thể bật mã hóa TLS cho kết nối Gmail SMTP.';
                    fclose($sock);
                    return false;
                }
                if (!$expect([250], 'EHLO localhost')) {
                    fclose($sock);
                    return false;
                }
            }

            if (!$expect([334], 'AUTH LOGIN')
                || !$expect([334], base64_encode($cfg['username']))
                || !$expect([235], base64_encode($cfg['password']))
            ) {
                fclose($sock);
                return false;
            }

            $fromAddr = $cfg['from_addr'];
            if (!$expect([250], 'MAIL FROM:<' . $fromAddr . '>')
                || !$expect([250, 251], 'RCPT TO:<' . $toEmail . '>')
                || !$expect([354], 'DATA')
            ) {
                fclose($sock);
                return false;
            }

            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $encodedFromName = '=?UTF-8?B?' . base64_encode($cfg['from_name']) . '?=';
            $encodedToName = '=?UTF-8?B?' . base64_encode($toName) . '?=';
            $headers = [
                'Date: ' . date('r'),
                "From: {$encodedFromName} <{$fromAddr}>",
                "To: {$encodedToName} <{$toEmail}>",
                "Subject: {$encodedSubject}",
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $payload = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
            if (!$expect([250], $payload)) {
                fclose($sock);
                return false;
            }

            fwrite($sock, "QUIT\r\n");
            fclose($sock);
            return true;
        } catch (\Throwable $e) {
            self::$lastError = $e->getMessage();
            @fclose($sock);
            return false;
        }
    }

    private static function writeLog(string $line): void {
        $logEntry = date('[Y-m-d H:i:s] ') . $line . "\n";
        @file_put_contents(dirname(APP_PATH) . '/storage_mail.log', $logEntry, FILE_APPEND);
    }
}
