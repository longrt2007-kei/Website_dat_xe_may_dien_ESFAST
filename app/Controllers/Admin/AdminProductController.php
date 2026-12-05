<?php
// ==============================================================================
// ESFAST E-COMMERCE - ADMIN PRODUCT CONTROLLER
// ==============================================================================

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\FormatHelper;

class AdminProductController extends Controller {
    
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $productModel = $this->model('Product');
        $products = $productModel->getAllActive(100);

        $this->view('admin/products/index', [
            'pageTitle' => 'Quản Lý Xe Máy Điện & Tồn Kho – ESFAST Admin',
            'products'  => $products
        ]);
    }

    public function create() {
        $categories = $this->model('Category')->getActive();
        $this->view('admin/products/create', [
            'pageTitle' => 'Thêm Mẫu Xe – ESFAST Admin',
            'categories' => $categories
        ]);
    }

    public function edit($id = null) {
        $id = (int)$id;
        $product = $this->model('Product')->findById($id);
        if (!$product) {
            Session::setFlash('error', 'Không tìm thấy sản phẩm.');
            $this->redirect('admin/products');
        }
        $this->view('admin/products/create', [
            'pageTitle' => 'Cập Nhật Xe – ESFAST Admin',
            'categories' => $this->model('Category')->getActive(),
            'product' => $product
        ]);
    }

    public function store() {
        if ($this->isPost()) {
            $name = (string)$this->getPost('name');
            $price = (float)$this->getPost('price');
            $salePrice = $this->getPost('sale_price') ? (float)$this->getPost('sale_price') : null;
            $catId = (int)$this->getPost('category_id', 1);
            $stock = (int)$this->getPost('stock_quantity', 10);
            $desc = (string)$this->getPost('description');
            $image = (string)$this->getPost('image');

            $productModel = $this->model('Product');
            $sku = 'ESF-' . strtoupper(substr(md5(time() . $name), 0, 6));
            $slug = FormatHelper::slugify($name) . '-' . mt_rand(100, 999);

            $newId = $productModel->create([
                'sku'            => $sku,
                'name'           => $name,
                'slug'           => $slug,
                'category_id'    => $catId,
                'price'          => $price,
                'sale_price'     => $salePrice,
                'stock_quantity' => $stock,
                'description'    => $desc,
                'image'          => $image ?: (BASE_URL . '/images/placeholder_bike.png'),
                'is_active'      => 1
            ]);

            if ($newId) {
                Session::setFlash('success', "Đã thêm mới mẫu xe '{$name}' thành công!");
            }
        }
        $this->redirect('admin/products');
    }

    public function update($id = null) {
        $id = (int)$id;
        if (!$id || !$this->isPost()) $this->redirect('admin/products');
        $ok = $this->model('Product')->update($id, [
            'name' => $this->getPost('name'),
            'category_id' => (int)$this->getPost('category_id', 1),
            'price' => (float)$this->getPost('price', 0),
            'sale_price' => $this->getPost('sale_price') !== '' ? (float)$this->getPost('sale_price') : null,
            'stock_quantity' => max(0, (int)$this->getPost('stock_quantity', 0)),
            'is_active' => 1,
            'image' => $this->getPost('image')
        ]);
        Session::setFlash($ok ? 'success' : 'error', $ok ? 'Đã cập nhật sản phẩm.' : 'Không thể cập nhật sản phẩm.');
        $this->redirect('admin/products');
    }

    public function delete($id = null) {
        $id = (int)$id;
        $ok = $this->model('Product')->delete($id);
        Session::setFlash($ok ? 'info' : 'error', $ok ? 'Đã xóa mẫu xe khỏi danh sách.' : 'Không thể xóa sản phẩm đang được tham chiếu.');
        $this->redirect('admin/products');
    }
}
