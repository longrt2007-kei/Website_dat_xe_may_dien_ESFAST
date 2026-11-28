<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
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

        if ($order && ($user['role'] === 'admin' || (int)$order['user_id'] === (int)$user['id']) && $order['payment_status'] === 'paid_deposit') {
            $orderModel->completeFullPayment($id);
            Session::setFlash('success', "Chúc mừng Quý khách! Đơn hàng #{$order['order_code']} đã hoàn tất thanh toán 100%.");
        } else {
            Session::setFlash('error', 'Đơn hàng chưa đủ điều kiện tất toán.');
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
        ]);
    }
}
