<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\MailHelper;
use App\Helpers\ValidationHelper;
use App\Services\InvoiceService;

class OrderController extends Controller {
    public function index(): void {
        AuthHelper::requireLogin();
        $currentUser = AuthHelper::getCurrentUser();
        $orders = $this->model('Order')->getByUserId((int)$currentUser['id']);

        $this->view('client/orders/index', [
            'pageTitle' => 'Tra Cứu Lịch Sử Đơn Đặt Mua Xe – ESFAST',
            'orders'    => $orders,
        ]);
    }

    public function detail($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getQuery('id');
        $order = $this->model('Order')->findById($id);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng yêu cầu!');
            $this->redirect('orders');
        }

        $payments = $this->model('Payment')->getByOrderId($id);

        $this->view('client/orders/detail', [
            'pageTitle' => 'Chi Tiết Đơn Hàng #' . $order['order_code'],
            'order'     => $order,
            'payments'  => $payments,
        ]);
    }

    public function payment($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getQuery('id');
        $order = $this->model('Order')->findById($id);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            $this->redirect('orders');
        }
        if (($order['order_status'] ?? '') === 'cancelled') {
            Session::setFlash('error', 'Đơn hàng đã bị hủy, không thể tất toán.');
            $this->redirect('orders/detail/' . $id);
        }

        $this->view('client/checkout/payment', [
            'pageTitle' => 'Tất Toán Nhận Xe – Đơn #' . $order['order_code'],
            'order'     => $order,
        ]);
    }

    public function settle($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('orders/payment/' . $id);

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);
        $user = AuthHelper::getCurrentUser();

        if (
            $order
            && ($user['role'] === 'admin' || (int)$order['user_id'] === (int)$user['id'])
            && ($order['order_status'] ?? '') !== 'cancelled'
            && ($order['payment_status'] ?? '') === 'paid_deposit'
        ) {
            $rawMethod = (string)$this->getPost('payment_method', $order['payment_method'] ?? 'vnpay_qr');
            $payMethod = in_array($rawMethod, ['vnpay_qr', 'bank_transfer'], true) ? $rawMethod : 'vnpay_qr';
            if ($orderModel->completeFullPayment($id, $payMethod)) {
                if (!empty($order['user_id'])) {
                    try {
                        $remFmt = number_format((float)($order['remaining_amount'] ?? 0), 0, ',', '.');
                        $this->model('Chat')->sendNotification(
                            (int)$order['user_id'],
                            "🎉 Đơn #{$order['order_code']} đã hoàn tất tất toán phần còn lại ({$remFmt}₫) — Thanh toán 100%! Cảm ơn Quý khách đã chọn ESFAST.",
                            (int)$id
                        );
                    } catch (\Throwable $e) {}
                }
                $settledOrder = $orderModel->findById($id) ?: $order;
                if (MailHelper::isRegisteredCustomerOrder($settledOrder)) {
                    $remFmt = number_format((float)($order['remaining_amount'] ?? 0), 0, ',', '.');
                    MailHelper::sendOrderNotificationEmail(
                        $settledOrder,
                        "ESFAST - Hoàn tất tất toán 100% đơn #{$settledOrder['order_code']}",
                        "Chúc mừng Quý khách đã tất toán 100% đơn hàng",
                        "<p>Đơn hàng <strong>#{$settledOrder['order_code']}</strong> đã hoàn tất thanh toán phần còn lại (<strong>{$remFmt} ₫</strong>).</p><p>Hóa đơn đỏ (VAT) điện tử đã sẵn sàng trong mục Chi tiết đơn hàng.</p>"
                    );
                    MailHelper::sendInvoiceEmail($settledOrder, [
                        'invoice_code' => 'HD-' . str_pad((string)$settledOrder['id'], 6, '0', STR_PAD_LEFT),
                        'buyer_email'  => $settledOrder['customer_email'] ?? null,
                    ]);
                }
                Session::setFlash('success', "Chúc mừng Quý khách! Đơn hàng #{$order['order_code']} đã hoàn tất thanh toán 100%.");
            } else {
                Session::setFlash('error', 'Có lỗi xảy ra khi ghi nhận tất toán. Vui lòng thử lại.');
            }
        } else {
            Session::setFlash('error', 'Đơn hàng chưa đủ điều kiện tất toán hoặc đã bị hủy.');
        }
        $this->redirect('orders/detail/' . $id);
    }

    public function cancel($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('orders/detail/' . $id);

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            Session::setFlash('error', 'Không có quyền hủy đơn hàng này.');
            $this->redirect('orders');
        }

        if ($order['order_status'] !== 'processing' || $order['payment_status'] === 'paid') {
            Session::setFlash('error', 'Chỉ có thể hủy đơn khi đơn đang xử lý và chưa tất toán 100%.');
            $this->redirect('orders/detail/' . $id);
        }

        if ($orderModel->cancelOrder($id)) {
            Session::setFlash('info', "Đã hủy đơn hàng #{$order['order_code']} và hoàn trả tồn kho.");
        } else {
            Session::setFlash('error', 'Không thể hủy đơn hàng lúc này.');
        }
        $this->redirect('orders/detail/' . $id);
    }

    public function invoice($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getQuery('id');
        $order = $this->model('Order')->findById($id);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            Session::setFlash('error', 'Không tìm thấy hóa đơn yêu cầu.');
            $this->redirect('orders');
        }

        $invoice = (new InvoiceService())->buildInvoice($order);
        $this->view('client/orders/invoice', [
            'pageTitle' => 'Hóa Đơn Điện Tử ' . $invoice['invoice_code'] . ' – ESFAST',
            'invoice'   => $invoice,
            'order'     => $order,
            'currentUser' => $user,
        ]);
    }

    public function sendVatEmail($id = null): void {
        AuthHelper::requireLogin();
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('orders/invoice/' . $id);

        $order = $this->model('Order')->findById($id);
        $user = AuthHelper::getCurrentUser();
        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            Session::setFlash('error', 'Không có quyền xuất hóa đơn cho đơn hàng này.');
            $this->redirect('orders');
        }

        if (!MailHelper::isRegisteredCustomerOrder($order)) {
            Session::setFlash('error', 'Tài khoản khách vãng lai chưa đăng ký & đăng nhập không thể xuất hóa đơn đỏ qua email. Vui lòng đăng ký tài khoản rồi đăng nhập.');
            $this->redirect('orders/invoice/' . $id);
        }

        $email = ValidationHelper::cleanString((string)$this->getPost('buyer_email', ''), 100);
        if ($email === '') {
            $email = (string)(MailHelper::resolveRecipientEmail($order, $user['email'] ?? null) ?? '');
        }
        if (!ValidationHelper::isValidEmail($email)) {
            Session::setFlash('error', 'Vui lòng nhập địa chỉ Gmail / email hợp lệ để nhận hóa đơn đỏ.');
            $this->redirect('orders/invoice/' . $id);
        }

        $companyName = ValidationHelper::cleanString((string)$this->getPost('company_name', ''), 150) ?: ($order['customer_name'] ?? '');
        $taxCode = ValidationHelper::cleanString((string)$this->getPost('tax_code', ''), 30);
        $invoiceCode = 'HD-' . str_pad((string)$order['id'], 6, '0', STR_PAD_LEFT);

        $sent = MailHelper::sendInvoiceEmail($order, [
            'invoice_code' => $invoiceCode,
            'buyer_email'  => $email,
            'company_name' => $companyName,
            'tax_code'     => $taxCode,
        ]);

        if ($sent) {
            if (!empty($order['user_id'])) {
                try {
                    $this->model('Chat')->sendNotification(
                        (int)$order['user_id'],
                        "🧾 Hóa đơn đỏ điện tử (VAT) {$invoiceCode} của đơn #{$order['order_code']} đã được xuất và gửi tới email {$email}.",
                        $id
                    );
                } catch (\Throwable $e) {}
            }
            if (MailHelper::wasSimulated()) {
                Session::setFlash('info', "Đã xuất Hóa Đơn Đỏ (VAT) {$invoiceCode} cho {$email} và ghi log (storage_mail.log). Để gửi thẳng vào hộp thư Gmail thật, hãy cấu hình MAIL_USERNAME và MAIL_PASSWORD (App Password) trong .env hoặc Cài đặt Admin.");
            } else {
                Session::setFlash('success', "Đã xuất & gửi Hóa Đơn Đỏ (VAT) {$invoiceCode} tới Gmail {$email} thành công!");
            }
        } else {
            Session::setFlash('error', 'Không thể gửi email hóa đơn đỏ: ' . (MailHelper::getLastError() ?: 'Lỗi SMTP'));
        }
        $this->redirect('orders/invoice/' . $id);
    }
}
