<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class CategoryController extends Controller {
    public function index($id = null): void {
        if ($id !== null && is_numeric($id)) {
            $this->detail((int)$id);
            return;
        }
        $categoryModel = $this->model('Category');
        $categories = $categoryModel->getActive();

        $this->view('client/categories/index', [
            'pageTitle'  => 'Danh Mục Xe Máy Điện – ESFAST',
            'categories' => $categories,
        ]);
    }

    public function detail($id = null): void {
        $categoryModel = $this->model('Category');
        $productModel = $this->model('Product');

        $category = is_numeric($id)
            ? $categoryModel->findById((int)$id)
            : $categoryModel->findBySlug((string)$id);

        if (!$category) {
            http_response_code(404);
            $this->view('client/errors/404', ['pageTitle' => 'Không tìm thấy danh mục – ESFAST']);
            return;
        }

        $sort = (string)$this->getQuery('sort', 'newest');
        $products = $productModel->filterProducts((int)$category['id'], null, null, null, $sort);

        $this->view('client/categories/show', [
            'pageTitle'   => $category['name'] . ' – Danh mục ESFAST',
            'category'    => $category,
            'categories'  => $categoryModel->getActive(),
            'products'    => $products,
            'currentSort' => $sort,
        ]);
    }
}
