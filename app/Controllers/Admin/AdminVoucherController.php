<?php
// ==============================================================================
// ESFAST E-COMMERCE - ADMIN VOUCHER CONTROLLER
// ==============================================================================

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;

class AdminVoucherController extends Controller {
    
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $voucherModel = $this->model('Voucher');
        $vouchers = $voucherModel->getAll();

        $this->view('admin/vouchers/index', [
            'pageTitle' => 'Quản Lý Mã Giảm Giá & Voucher – ESFAST Admin',
            'vouchers'  => $vouchers
        ]);
    }

    public function store() {
        if ($this->isPost()) {
            $code = (string)$this->getPost('code');
            $name = (string)$this->getPost('name');
            $type = (string)$this->getPost('type', 'fixed');
            $val  = (float)$this->getPost('value');
            $minO = (float)$this->getPost('min_order', 0);
            $limit= (int)$this->getPost('usage_limit', 100);

            $voucherModel = $this->model('Voucher');
            $voucherModel->create([
                'code'        => $code,
                'name'        => $name,
                'type'        => $type,
                'value'       => $val,
                'min_order'   => $minO,
                'usage_limit' => $limit
            ]);

            Session::setFlash('success', "Đã thêm mới mã voucher '{$code}' thành công!");
        }
        $this->redirect('admin/vouchers');
    }
}
