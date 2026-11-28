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

        $this->view('admin/orders/detail', [
            'pageTitle' => 'Chi Tiết Đơn Hàng #' . $order['order_code'],
            'order'     => $order
        ]);
    }

    /**
     * Admin Approve Deposit (Duyệt cọc đơn hàng)
     */
    public function approveDeposit($id = null) {
        $id = (int)$id ?: (int)$this->getQuery('id');
        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);

        if ($order) {
            $success = $orderModel->approveDeposit($id);
            if ($success) {
                // Send automated email confirmation
                MailHelper::sendInvoiceEmail($order, [
                    'invoice_code' => 'HD-' . str_pad($order['id'], 6, '0', STR_PAD_LEFT),
                    'buyer_email'  => $order['customer_email']
                ]);

                // Gửi thông báo chat cho khách hàng
                if (!empty($order['user_id'])) {
                    $depositFmt = number_format((float)($order['deposit_amount'] ?? 0), 0, ',', '.');
                    $remainFmt  = number_format((float)($order['remaining_amount'] ?? 0), 0, ',', '.');
                    $isHome = ($order['delivery_method'] ?? '') === 'home';

                    if ($isHome) {
                        $notifMsg = "✅ Đơn #{$order['order_code']} đã được duyệt cọc! Chúng tôi đang chuẩn bị giao xe tận nhà cho bạn. Vui lòng chuẩn bị {$remainFmt}đ để tất toán khi nhận xe.";
                    } else {
                        $pickupDeadline = date('d/m/Y', strtotime('+5 days'));
                        $notifMsg = "✅ Đơn #{$order['order_code']} đã được duyệt! Showroom ESFAST đang chuẩn bị xe. Vui lòng đến nhận xe trước ngày {$pickupDeadline} và chuẩn bị {$remainFmt}đ để tất toán.";
                    }

                    try {
                        $this->model('Chat')->sendNotification((int)$order['user_id'], $notifMsg, $id);
                    } catch (\Exception $e) {
                        // Chat notification failure không block flow chính
                    }
                }

                Session::setFlash('success', "ĐÃ PHÊ DUYỆT CỌC THÀNH CÔNG cho đơn #{$order['order_code']} ({$order['customer_name']})! Khách hàng đã được thông báo qua chat.");
            } else {
                Session::setFlash('error', 'Không thể duyệt cọc do lỗi cơ sở dữ liệu.');
            }
        }

        $redirect = $this->getQuery('redirect', 'admin/orders');
        $this->redirect($redirect);
    }

    public function updateStatus($id = null) {
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $newStatus = (string)$this->getPost('order_status');

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);
        $orderModel->updateStatus($id, $newStatus);

        // Gửi thông báo chat khi admin cập nhật trạng thái
        if ($order && !empty($order['user_id'])) {
            $remainFmt = number_format((float)($order['remaining_amount'] ?? 0), 0, ',', '.');
            $isHome = ($order['delivery_method'] ?? '') === 'home';
            $notifMsg = '';

            if ($newStatus === 'shipping') {
                if ($isHome) {
                    $notifMsg = "🚚 Đơn #{$order['order_code']} — Xe đang được giao đến địa chỉ của bạn! Vui lòng chuẩn bị {$remainFmt}đ để tất toán khi nhận hàng.";
                } else {
                    $pickupDeadline = date('d/m/Y', strtotime('+5 days'));
                    $notifMsg = "✅ Đơn #{$order['order_code']} — Showroom đã chuẩn bị xong xe! Vui lòng đến nhận trước ngày {$pickupDeadline} và chuẩn bị {$remainFmt}đ.";
                }
            } elseif ($newStatus === 'completed') {
                $notifMsg = "🎉 Đơn #{$order['order_code']} đã hoàn tất bàn giao! Cảm ơn bạn đã tin tưởng ESFAST. Chúc bạn lái xe vui vẻ!";
            }

            if ($notifMsg && !empty($order['user_id'])) {
                try {
                    $this->model('Chat')->sendNotification((int)$order['user_id'], $notifMsg, $id);
                } catch (\Exception $e) {}
            }
        }

        Session::setFlash('success', "Đã cập nhật trạng thái đơn #{$id} sang: {$newStatus}");
        $this->redirect('admin/orders');
    }

    /**
     * Send Official Red VAT Invoice Email
     */
    public function sendVatEmail($id = null) {
        $id = (int)$id ?: (int)$this->getPost('order_id');
        $orderModel = $this->model('Order');
        $order = $orderModel->findById($id);

        if ($order) {
            $taxCode = $this->getPost('tax_code', '0109886868');
            $companyName = $this->getPost('company_name', $order['customer_name']);
            $email = $this->getPost('buyer_email', $order['customer_email']);

            $sent = MailHelper::sendInvoiceEmail($order, [
                'invoice_code' => 'HD-' . str_pad($order['id'], 6, '0', STR_PAD_LEFT),
                'buyer_email'  => $email,
                'company_name' => $companyName,
                'tax_code'     => $taxCode
            ]);

            if ($sent) {
                Session::setFlash('success', "Đã gửi Hóa Đơn Đỏ (VAT) điện tử mẫu 01GTKT0/001 tới email: {$email} thành công!");
            } else {
                Session::setFlash('error', 'Có lỗi xảy ra khi gửi hóa đơn đỏ.');
            }
        }

        $this->redirect('admin/orders');
    }
}
