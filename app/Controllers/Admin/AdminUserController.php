<?php
// ==============================================================================
// ESFAST E-COMMERCE - ADMIN USER CONTROLLER
// ==============================================================================

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;

class AdminUserController extends Controller {
    
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $userModel = $this->model('User');
        $users = $userModel->getAllUsers();

        $this->view('admin/customers/index', [
            'pageTitle' => 'Quản Lý Khách Hàng & Phân Quyền – ESFAST Admin',
            'users'     => $users
        ]);
    }

    public function toggle($id = null) {
        $id = (int)$id ?: (int)$this->getQuery('id');
        $userModel = $this->model('User');
        $userModel->toggleStatus($id);

        Session::setFlash('success', 'Đã thay đổi trạng thái kích hoạt tài khoản!');
        $this->redirect('admin/customers');
    }
}
