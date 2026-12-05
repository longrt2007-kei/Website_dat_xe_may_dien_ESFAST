<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\ValidationHelper;

class AuthController extends Controller {
    public function login(): void {
        if (AuthHelper::isLoggedIn()) {
            $user = AuthHelper::getCurrentUser();
            $this->redirect(($user['role'] ?? '') === 'admin' ? 'admin' : 'account');
        }
        $this->view('client/auth/login', ['pageTitle' => 'Đăng Nhập Tài Khoản – ESFAST']);
    }

    public function handleLogin(): void {
        $this->verifyCsrfOrRedirect('auth/login');

        $username = ValidationHelper::cleanString((string)$this->getPost('username'), 100);
        $password = (string)$this->getPost('password');
        if ($username === '' || $password === '') {
            Session::setFlash('error', 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!');
            $this->redirect('auth/login');
        }

        $user = $this->model('User')->authenticate($username, $password);
        if ($user) {
            AuthHelper::loginUser($user);
            Session::setFlash('success', "Chào mừng {$user['full_name']} đã đăng nhập thành công!");
            $intended = Session::get('_intended_url');
            Session::remove('_intended_url');
            if (is_string($intended) && $intended !== '' && !preg_match('#^https?://#i', $intended)) {
                if (($user['role'] ?? '') === 'admin' || !str_starts_with($intended, 'admin')) {
                    $this->redirect($intended);
                }
            }
            $this->redirect(($user['role'] ?? '') === 'admin' ? 'admin' : 'account');
        }

        Session::setFlash('error', 'Tên đăng nhập, mật khẩu không đúng hoặc tài khoản đang bị khóa!');
        $this->redirect('auth/login');
    }

    public function register(): void {
        if (AuthHelper::isLoggedIn()) {
            $this->redirect('account');
        }
        $this->view('client/auth/register', ['pageTitle' => 'Đăng Ký Tài Khoản Mới – ESFAST']);
    }

    public function handleRegister(): void {
        $this->verifyCsrfOrRedirect('auth/register');

        $fullName = ValidationHelper::cleanString((string)$this->getPost('full_name'), 100);
        $email = ValidationHelper::cleanString((string)$this->getPost('email'), 100);
        $phone = ValidationHelper::cleanString((string)$this->getPost('phone'), 20);
        $password = (string)$this->getPost('password');

        if ($fullName === '' || !ValidationHelper::isValidEmail($email) || strlen($password) < 6) {
            Session::setFlash('error', 'Vui lòng nhập họ tên, email hợp lệ và mật khẩu từ 6 ký tự!');
            $this->redirect('auth/register');
        }

        $userModel = $this->model('User');
        if ($userModel->findByEmail($email)) {
            Session::setFlash('error', 'Email này đã được sử dụng! Vui lòng chọn email khác hoặc đăng nhập.');
            $this->redirect('auth/register');
        }

        $newId = $userModel->register([
            'username'  => explode('@', $email)[0],
            'email'     => $email,
            'password'  => $password,
            'full_name' => $fullName,
            'phone'     => $phone,
            'address'   => 'Hà Nội',
        ]);

        if ($newId) {
            Session::setFlash('reg_login_hint', $email);
            Session::setFlash('success', "Đăng ký tài khoản thành công! Vui lòng đăng nhập bằng email {$email} để đặt xe, nhận thông báo đơn hàng và xuất hóa đơn đỏ (VAT) về email.");
            $this->redirect('auth/login');
        }

        Session::setFlash('error', 'Đăng ký không thành công. Vui lòng thử lại!');
        $this->redirect('auth/register');
    }

    public function logout(): void {
        AuthHelper::logoutUser();
        Session::setFlash('info', 'Bạn đã đăng xuất an toàn khỏi hệ thống.');
        $this->redirect('auth/login');
    }

    public function account(): void {
        $this->redirect('account');
    }

    public function updateProfile(): void {
        (new AccountController())->updateProfile();
    }

    public function changePassword(): void {
        (new AccountController())->changePassword();
    }
}
