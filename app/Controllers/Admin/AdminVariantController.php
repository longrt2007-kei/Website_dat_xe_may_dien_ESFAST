<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;

class AdminVariantController extends Controller {
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index(): void {
        $search = $this->getQuery('search');
        $productId = $this->getQuery('product_id') ? (int)$this->getQuery('product_id') : null;
        $variants = $this->model('ProductVariant')->getAllWithProduct($search, $productId);
        $products = $this->model('Product')->getAllActive(100);

        $this->view('admin/variants/index', [
            'pageTitle' => 'Quản Lý Biến Thể & Màu Sắc – ESFAST Admin',
            'variants'  => $variants,
            'products'  => $products,
            'search'    => $search,
            'productId' => $productId,
        ]);
    }

    public function store(): void {
        if ($this->isPost()) {
            $productId = (int)$this->getPost('product_id', 0);
            $sku = trim((string)$this->getPost('sku', ''));
            $colorName = trim((string)$this->getPost('color_name', ''));
            $colorCode = trim((string)$this->getPost('color_code', '#0052cc'));
            $versionName = trim((string)$this->getPost('version_name', 'Tiêu chuẩn'));
            $price = (float)$this->getPost('price', 0);
            $stock = max(0, (int)$this->getPost('stock', 10));

            if ($productId > 0 && $sku !== '' && $colorName !== '' && $price > 0) {
                $newId = $this->model('ProductVariant')->create([
                    'product_id'   => $productId,
                    'sku'          => $sku,
                    'color_name'   => $colorName,
                    'color_code'   => $colorCode,
                    'version_name' => $versionName,
                    'price'        => $price,
                    'stock'        => $stock,
                ]);
                Session::setFlash($newId ? 'success' : 'error', $newId ? "Đã thêm biến thể {$sku} thành công!" : 'Không thể thêm biến thể (trùng SKU?).');
            } else {
                Session::setFlash('error', 'Vui lòng nhập đầy đủ sản phẩm, SKU, màu sắc và giá hợp lệ.');
            }
        }
        $this->redirect('admin/variants');
    }

    public function delete($id = null): void {
        $id = (int)$id;
        if ($id > 0) {
            $this->model('ProductVariant')->delete($id);
            Session::setFlash('info', 'Đã xóa biến thể sản phẩm.');
        }
        $this->redirect('admin/variants');
    }
}
