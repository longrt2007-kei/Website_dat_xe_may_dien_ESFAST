<?php
// ==============================================================================
// ESFAST E-COMMERCE - ADMIN CATEGORY CONTROLLER
// ==============================================================================

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\FormatHelper;

class AdminCategoryController extends Controller {
    
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $categoryModel = $this->model('Category');
        $categories = $categoryModel->getAll();

        $this->view('admin/categories/index', [
            'pageTitle'  => 'Quản Lý Danh Mục Phân Khúc Xe – ESFAST Admin',
            'categories' => $categories
        ]);
    }

    public function store() {
        if ($this->isPost()) {
            $name = (string)$this->getPost('name');
            $desc = (string)$this->getPost('description');
            $icon = (string)$this->getPost('icon', 'fa-bolt');

            $categoryModel = $this->model('Category');
            $slug = FormatHelper::slugify($name);

            $categoryModel->create([
                'name'        => $name,
                'slug'        => $slug,
                'description' => $desc,
                'icon'        => $icon,
                'is_active'   => 1
            ]);

            Session::setFlash('success', "Đã tạo mới phân khúc '{$name}'!");
        }
        $this->redirect('admin/categories');
    }

    public function delete($id = null) {
        $id = (int)$id ?: (int)$this->getQuery('id');
        $categoryModel = $this->model('Category');
        $categoryModel->delete($id);

        Session::setFlash('info', 'Đã xóa phân khúc danh mục.');
        $this->redirect('admin/categories');
    }
}
