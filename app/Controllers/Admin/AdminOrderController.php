<?php
// ==============================================================================
// ESFAST E-COMMERCE - ADMIN ORDER CONTROLLER (DEPOSIT APPROVAL & VAT INVOICE)
// ==============================================================================

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\MailHelper;

class AdminOrderController extends Controller {
    
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $orderModel = $this->model('Order');

        $status = $this->getQuery('status', 'all');
        $paymentStatus = $this->getQuery('payment_status', 'all');
        $search = $this->getQuery('search');

        $orders = $orderModel->getAllOrders($status, $paymentStatus, $search);
        $pendingCount = $orderModel->countPendingDeposits();

        $this->view('admin/orders/index', [
            'pageTitle'     => 'Quản Lý Đơn Đặt Mua Xe – ESFAST Admin',
            'orders'        => $orders,
            'currentStatus' => $status,
            'currentPayment'=> $paymentStatus,
            'searchKeyword' => $search,
            'pendingCount'  => $pendingCount
        ]);
    }

    public function detail($id = null) {
        $id = (int)$id ?: (int)$this->getQuery('id');
        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);

        if (!$order) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng!');
            $this->redirect('admin/orders');
        }

        $payments = $this->model('Payment')->getByOrderId($id);

        $this->view('admin/orders/detail', [
            'pageTitle' => 'Chi Tiết Đơn Hàng #' . $order['order_code'],
            'order'     => $order,
            'payments'  => $payments,
        ]);
    }

    /**
     * Admin Approve Deposit (Duyệt cọc đơn hàng)
     */
    public function approveDeposit($id = null) {
        $id = (int)$id ?: (int)$this->getQuery('id');
        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);

        if (!$order) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng!');
            $this->redirect('admin/orders');
        }

        if (($order['order_status'] ?? '') === 'cancelled') {
            Session::setFlash('error', "Đơn #{$order['order_code']} đã hủy, không thể duyệt cọc.");
        } elseif (in_array($order['payment_status'] ?? '', ['paid_deposit', 'paid'], true)) {
            Session::setFlash('info', "Đơn #{$order['order_code']} đã được duyệt cọc trước đó.");
        } else {
            $success = $orderModel->approveDeposit($id);
            if ($success) {
                $freshOrder = $orderModel->findById($id) ?: $order;
                $remainFmt = number_format((float)($freshOrder['remaining_amount'] ?? 0), 0, ',', '.');
                $isHome = ($freshOrder['delivery_method'] ?? '') === 'home';

                if (MailHelper::isRegisteredCustomerOrder($freshOrder)) {
                    MailHelper::sendInvoiceEmail($freshOrder, [
                        'invoice_code' => 'HD-' . str_pad((string)$freshOrder['id'], 6, '0', STR_PAD_LEFT),
                        'buyer_email'  => $freshOrder['customer_email'],
                    ]);
                    $mailBody = $isHome
                        ? "<p>Tiền đặt cọc 30% cho đơn <strong>#{$freshOrder['order_code']}</strong> đã được Admin phê duyệt.</p><p>Showroom ESFAST đang chuẩn bị xe để giao tận nhà tới địa chỉ: <strong>" . htmlspecialchars((string)$freshOrder['shipping_address'], ENT_QUOTES, 'UTF-8') . "</strong>. Số tiền còn lại cần tất toán: <strong>{$remainFmt} ₫</strong>.</p>"
                        : "<p>Tiền đặt cọc 30% cho đơn <strong>#{$freshOrder['order_code']}</strong> đã được Admin phê duyệt.</p><p>Showroom ESFAST đang kiểm định &amp; chuẩn bị xe cho Quý khách. Ngay khi xe sẵn sàng, chúng tôi sẽ gửi thông báo mời đến Showroom nhận xe (hạn nhận 5 ngày kể từ khi có thông báo).</p>";
                    MailHelper::sendOrderNotificationEmail(
                        $freshOrder,
                        "ESFAST - Đã duyệt cọc 30% đơn #{$freshOrder['order_code']}",
                        "Đã phê duyệt tiền đặt cọc 30%",
                        $mailBody
                    );
                }

                // Gửi thông báo chat cho khách hàng
                if (!empty($freshOrder['user_id'])) {
                    if ($isHome) {
                        $notifMsg = "✅ Đơn #{$freshOrder['order_code']} đã được duyệt cọc! Chúng tôi đang chuẩn bị giao xe tận nhà cho bạn. Vui lòng chuẩn bị {$remainFmt}đ để tất toán khi nhận xe.";
                    } else {
                        $notifMsg = "✅ Đơn #{$freshOrder['order_code']} đã được duyệt cọc! Showroom ESFAST đang tiến hành chuẩn bị xe và sẽ gửi thông báo ngay khi xe sẵn sàng bàn giao.";
                    }

                    try {
                        $this->model('Chat')->sendNotification((int)$freshOrder['user_id'], $notifMsg, $id);
                    } catch (\Exception $e) {
                        // Chat notification failure không block flow chính
                    }
                }

                Session::setFlash('success', "ĐÃ PHÊ DUYỆT CỌC THÀNH CÔNG cho đơn #{$freshOrder['order_code']} ({$freshOrder['customer_name']})! Khách hàng đã được thông báo qua chat & email.");
            } else {
                Session::setFlash('error', 'Không thể duyệt cọc do lỗi cơ sở dữ liệu.');
            }
        }

        $redirect = $this->getQuery('redirect', 'admin/orders');
        $this->redirect($redirect);
    }

    /**
     * Admin Confirm Remaining 70% Settlement (Xác nhận đã thu đủ 100%)
     */
    public function confirmSettlement($id = null) {
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('admin/orders/detail/' . $id);

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);
        if (!$order) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng!');
            $this->redirect('admin/orders');
        }
        if (($order['order_status'] ?? '') === 'cancelled' || ($order['payment_status'] ?? '') !== 'paid_deposit') {
            Session::setFlash('error', 'Chỉ có thể xác nhận tất toán 100% cho đơn đã duyệt cọc và chưa bị hủy.');
            $this->redirect('admin/orders/detail/' . $id);
        }

        if ($orderModel->completeFullPayment($id)) {
            if (!empty($order['user_id'])) {
                try {
                    $this->model('Chat')->sendNotification(
                        (int)$order['user_id'],
                        "🎉 Admin đã xác nhận tất toán 100% cho đơn #{$order['order_code']}! Hóa đơn VAT điện tử đã sẵn sàng.",
                        $id
                    );
                } catch (\Throwable $e) {}
            }
            Session::setFlash('success', "Đã xác nhận tất toán 100% cho đơn #{$order['order_code']}!");
        } else {
            Session::setFlash('error', 'Không thể xác nhận tất toán lúc này.');
        }
        $this->redirect('admin/orders/detail/' . $id);
    }

    public function updateStatus($id = null) {
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('admin/orders/detail/' . $id);
        $newStatus = (string)$this->getPost('order_status');

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);
        if (!$order) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng!');
            $this->redirect('admin/orders');
        }

        $updated = $orderModel->updateStatus($id, $newStatus);
        if (!$updated) {
            if (in_array($newStatus, ['ready_pickup', 'shipping', 'completed'], true) && !in_array($order['payment_status'] ?? '', ['paid_deposit', 'paid'], true)) {
                Session::setFlash('error', "Vui lòng duyệt tiền cọc 30% cho đơn #{$order['order_code']} trước khi chuyển trạng thái chuẩn bị xe / giao xe / hoàn tất!");
            } elseif ($newStatus === 'ready_pickup' && ($order['delivery_method'] ?? 'showroom') !== 'showroom') {
                Session::setFlash('error', "Trạng thái 'Đã chuẩn bị xe' chỉ áp dụng cho đơn nhận tại Showroom.");
            } elseif ($newStatus === 'shipping' && ($order['delivery_method'] ?? 'showroom') !== 'home') {
                Session::setFlash('error', "Đơn nhận tại Showroom vui lòng chọn trạng thái 'Đã chuẩn bị xe' để thông báo khách đến nhận.");
            } else {
                Session::setFlash('error', "Không thể chuyển trạng thái đơn #{$order['order_code']} từ '{$order['order_status']}' sang '{$newStatus}'.");
            }
            $this->redirect('admin/orders/detail/' . $id);
        }

        $freshOrder = $orderModel->findById($id) ?: $order;
        $remainFmt = number_format((float)($freshOrder['remaining_amount'] ?? 0), 0, ',', '.');
        $isHome = ($freshOrder['delivery_method'] ?? 'showroom') === 'home';
        $notifMsg = '';
        $emailSubject = '';
        $emailHeadline = '';
        $emailBody = '';

        if ($newStatus === 'ready_pickup') {
            $deadlineTs = !empty($freshOrder['pickup_deadline']) ? strtotime((string)$freshOrder['pickup_deadline']) : strtotime('+5 days');
            $deadlineFmt = date('d/m/Y H:i', $deadlineTs);
            $notifMsg = "🚗 Đơn #{$freshOrder['order_code']} — Showroom ESFAST đã chuẩn bị xong xe! Kính mời Quý khách đến nhận xe tại {$freshOrder['shipping_address']} trước {$deadlineFmt} (hạn 5 ngày kể từ thông báo này) và chuẩn bị {$remainFmt}đ để tất toán.";
            $emailSubject = "ESFAST - Xe đã chuẩn bị xong, mời Quý khách đến Showroom nhận xe (Đơn #{$freshOrder['order_code']})";
            $emailHeadline = "Showroom đã chuẩn bị xong xe — Mời Quý khách đến nhận";
            $emailBody = "<p>Xe thuộc đơn <strong>#{$freshOrder['order_code']}</strong> đã hoàn tất kiểm định kỹ thuật và sẵn sàng bàn giao tại:</p>"
                . "<p><strong>Showroom:</strong> " . htmlspecialchars((string)$freshOrder['shipping_address'], ENT_QUOTES, 'UTF-8') . "</p>"
                . "<p><strong>Thời hạn nhận xe (5 ngày kể từ thông báo này):</strong> <span style='color:#dc2626;font-weight:bold'>Trước {$deadlineFmt}</span></p>"
                . "<p><strong>Số tiền còn lại khi nhận xe:</strong> <strong>{$remainFmt} ₫</strong></p>";
        } elseif ($newStatus === 'shipping' && $isHome) {
            $notifMsg = "🚚 Đơn #{$freshOrder['order_code']} — Xe đang được giao đến địa chỉ của bạn! Vui lòng chuẩn bị {$remainFmt}đ để tất toán khi nhận hàng.";
            $emailSubject = "ESFAST - Xe đang được giao tận nhà (Đơn #{$freshOrder['order_code']})";
            $emailHeadline = "Xe đang trên đường giao đến Quý khách";
            $emailBody = "<p>Đội ngũ vận chuyển ESFAST đang giao xe tới địa chỉ: <strong>" . htmlspecialchars((string)$freshOrder['shipping_address'], ENT_QUOTES, 'UTF-8') . "</strong>.</p><p>Số tiền cần tất toán khi nhận xe: <strong>{$remainFmt} ₫</strong>.</p>";
        } elseif ($newStatus === 'completed') {
            $notifMsg = "🎉 Đơn #{$freshOrder['order_code']} đã hoàn tất bàn giao! Cảm ơn bạn đã tin tưởng ESFAST. Chúc bạn lái xe vui vẻ!";
            $emailSubject = "ESFAST - Hoàn tất bàn giao xe đơn #{$freshOrder['order_code']}";
            $emailHeadline = "Bàn giao xe thành công";
            $emailBody = "<p>Đơn hàng <strong>#{$freshOrder['order_code']}</strong> đã hoàn tất bàn giao. Cảm ơn Quý khách đã đồng hành cùng ESFAST!</p>";
        } elseif ($newStatus === 'cancelled') {
            $notifMsg = "❌ Đơn #{$freshOrder['order_code']} đã được hủy và hoàn trả tồn kho.";
            $emailSubject = "ESFAST - Thông báo hủy đơn hàng #{$freshOrder['order_code']}";
            $emailHeadline = "Đơn hàng đã được hủy";
            $emailBody = "<p>Đơn hàng <strong>#{$freshOrder['order_code']}</strong> đã được hủy theo yêu cầu / xử lý từ hệ thống và hoàn trả tồn kho.</p>";
        }

        if ($notifMsg && !empty($freshOrder['user_id'])) {
            try {
                $this->model('Chat')->sendNotification((int)$freshOrder['user_id'], $notifMsg, $id);
            } catch (\Exception $e) {}
        }

        $mailFeedback = '';
        if ($emailSubject !== '' && MailHelper::isRegisteredCustomerOrder($freshOrder)) {
            $mailSent = MailHelper::sendOrderNotificationEmail($freshOrder, $emailSubject, $emailHeadline, $emailBody);
            if ($mailSent) {
                $mailFeedback = MailHelper::wasSimulated()
                    ? ' (đã ghi log thông báo email)'
                    : ' và đã gửi thông báo về Gmail khách hàng';
            }
        }

        $statusLabelVi = match ($newStatus) {
            'ready_pickup' => 'Đã chuẩn bị xe (hạn nhận 5 ngày)',
            'shipping'     => 'Đang giao xe',
            'completed'    => 'Hoàn tất bàn giao',
            'cancelled'    => 'Đã hủy',
            default        => 'Đang xử lý',
        };
        Session::setFlash('success', "Đã cập nhật trạng thái đơn #{$freshOrder['order_code']} sang: {$statusLabelVi}{$mailFeedback}.");
        $this->redirect('admin/orders/detail/' . $id);
    }

    /**
     * Send Official Red VAT Invoice Email
     */
    public function sendVatEmail($id = null) {
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $this->verifyCsrfOrRedirect('admin/orders/detail/' . $id);
        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);

        if (!$order) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng!');
            $this->redirect('admin/orders');
        }

        if (!MailHelper::isRegisteredCustomerOrder($order)) {
            Session::setFlash('error', 'Chỉ khách hàng đã đăng ký tài khoản & đăng nhập mới được xuất hóa đơn đỏ qua email.');
            $this->redirect('admin/orders/detail/' . $id);
        }

        $taxCode = trim((string)$this->getPost('tax_code', ''));
        $companyName = trim((string)$this->getPost('company_name', '')) ?: (string)$order['customer_name'];
        $email = trim((string)$this->getPost('buyer_email', ''));
        if ($email === '') {
            $email = (string)(MailHelper::resolveRecipientEmail($order) ?? '');
        }
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            Session::setFlash('error', 'Vui lòng nhập địa chỉ Gmail / email hợp lệ cho khách hàng.');
            $this->redirect('admin/orders/detail/' . $id);
        }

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
                        "🧾 Admin đã xuất & gửi Hóa Đơn Đỏ (VAT) điện tử {$invoiceCode} cho đơn #{$order['order_code']} tới email {$email}.",
                        $id
                    );
                } catch (\Throwable $e) {}
            }
            if (MailHelper::wasSimulated()) {
                Session::setFlash('info', "Đã xuất Hóa Đơn Đỏ (VAT) {$invoiceCode} tới {$email} (chế độ local log tại storage_mail.log do chưa cấu hình Gmail App Password trong .env / Cài đặt).");
            } else {
                Session::setFlash('success', "Đã xuất & gửi Hóa Đơn Đỏ (VAT) điện tử mẫu 01GTKT0/001 tới Gmail: {$email} thành công!");
            }
        } else {
            Session::setFlash('error', 'Có lỗi xảy ra khi gửi hóa đơn đỏ: ' . (MailHelper::getLastError() ?: 'Lỗi SMTP'));
        }

        $this->redirect('admin/orders/detail/' . $id);
    }
}
