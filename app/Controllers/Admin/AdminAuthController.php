<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\AuthHelper;

class AdminAuthController extends Controller {
    public function index(): void {
        if (AuthHelper::isAdmin()) {
            $this->redirect('admin');
        }
        $this->redirect('auth/login');
    }
}
