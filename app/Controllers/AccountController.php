<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\ValidationHelper;

class AccountController extends Controller {
    public function index(): void {
        $this->profile();
    }

    public function profile(): void {
        AuthHelper::requireLogin();
        $user = AuthHelper::getCurrentUser();
        $fullUserData = $this->model('User')->findById((int)$user['id']);
        $userOrders = $this->model('Order')->getByUserId((int)$user['id']);
        $userReviews = $this->model('Review')->getByUserId((int)$user['id']);

        $this->view('client/account/index', [
            'pageTitle'   => 'Hồ Sơ Cá Nhân & Quản Lý Đơn – ESFAST',
            'user'        => $fullUserData,
            'userOrders'  => $userOrders,
            'userReviews' => $userReviews,
        ]);
    }

    public function updateProfile(): void {
        AuthHelper::requireLogin();
        $this->verifyCsrfOrRedirect('account/profile');

        $user = AuthHelper::getCurrentUser();
        $fullName = ValidationHelper::cleanString((string)$this->getPost('full_name'), 100);
        $phone = ValidationHelper::cleanString((string)$this->getPost('phone'), 20);
        $address = ValidationHelper::cleanString((string)$this->getPost('address'), 400);

        if ($fullName === '') {
            Session::setFlash('error', 'Họ tên không được để trống.');
            $this->redirect('account/profile');
        }

        $userModel = $this->model('User');
        $userModel->updateProfile((int)$user['id'], [
            'full_name' => $fullName,
            'phone'     => $phone,
            'address'   => $address,
        ]);

        $updated = $userModel->findById((int)$user['id']);
        if ($updated) {
            AuthHelper::loginUser($updated);
        }
        Session::setFlash('success', 'Cập nhật thông tin cá nhân thành công!');
        $this->redirect('account/profile');
    }

    public function changePassword(): void {
        AuthHelper::requireLogin();
        $this->verifyCsrfOrRedirect('account/profile');

        $user = AuthHelper::getCurrentUser();
        $oldPass = (string)$this->getPost('old_password');
        $newPass = (string)$this->getPost('new_password');
        $confirmPass = (string)$this->getPost('confirm_password');

        if (strlen($newPass) < 6) {
            Session::setFlash('error', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
            $this->redirect('account/profile');
        }
        if ($confirmPass !== '' && $newPass !== $confirmPass) {
            Session::setFlash('error', 'Xác nhận mật khẩu mới không khớp.');
            $this->redirect('account/profile');
        }

        $userModel = $this->model('User');
        if ($userModel->authenticate($user['username'], $oldPass)) {
            $userModel->changePassword((int)$user['id'], $newPass);
            Session::setFlash('success', 'Đổi mật khẩu thành công!');
        } else {
            Session::setFlash('error', 'Mật khẩu hiện tại không chính xác!');
        }
        $this->redirect('account/profile');
    }
}
