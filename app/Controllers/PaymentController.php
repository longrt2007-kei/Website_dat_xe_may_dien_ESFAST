<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\AuthHelper;

class PaymentController extends Controller {
    public function index(): void {
        AuthHelper::requireLogin();
        $user = AuthHelper::getCurrentUser();
        $payments = $this->model('Payment')->getByUserId((int)$user['id']);
        $orders = $this->model('Order')->getByUserId((int)$user['id']);

        $this->view('client/payment/index', [
            'pageTitle' => 'Lịch Sử Thanh Toán & Đối Soát – ESFAST',
            'payments'  => $payments,
            'orders'    => $orders,
        ]);
    }

    public function order($id = null): void {
        $this->redirect('orders/payment/' . (int)$id);
    }
}
