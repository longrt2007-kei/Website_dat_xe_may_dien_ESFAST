<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\CartHelper;

class VoucherController extends Controller {
    public function index(): void {
        $voucherModel = $this->model('Voucher');
        $productModel = $this->model('Product');

        $this->view('client/vouchers/index', [
            'pageTitle'      => 'Kho Voucher & Ưu Đãi – ESFAST',
            'vouchers'       => $voucherModel->getActivePublic(),
            'saleProducts'   => $productModel->getOnSale(4),
            'appliedVoucher' => CartHelper::getVoucher(),
            'cartCount'      => CartHelper::count(),
        ]);
    }

    public function apply(): void {
        $this->verifyCsrfOrRedirect('voucher');
        $code = strtoupper(trim((string)$this->getPost('voucher_code')));
        if ($code === '') {
            Session::setFlash('error', 'Vui lòng chọn hoặc nhập mã voucher.');
            $this->redirect('voucher');
        }

        if (CartHelper::count() === 0) {
            $voucher = $this->model('Voucher')->findByCode($code);
            if ($voucher) {
                CartHelper::applyVoucher($voucher);
                Session::setFlash('info', "Đã lưu mã '{$code}'. Hãy chọn mẫu xe và thêm vào giỏ để được giảm giá!");
                $this->redirect('products');
            }
            Session::setFlash('error', 'Mã giảm giá không tồn tại hoặc đã hết hạn.');
            $this->redirect('voucher');
        }

        $res = $this->model('Voucher')->validateVoucher($code, CartHelper::subtotal());
        if ($res['valid']) {
            CartHelper::applyVoucher($res['voucher']);
            Session::setFlash('success', "Đã áp dụng mã '{$code}' vào giỏ hàng!");
            $this->redirect('cart');
        }

        Session::setFlash('error', $res['message']);
        $this->redirect('voucher');
    }
}
