<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index(): void {
        $bannerModel = $this->model('Banner');
        $productModel = $this->model('Product');
        $categoryModel = $this->model('Category');
        $voucherModel = $this->model('Voucher');

        $this->view('client/home/index', [
            'pageTitle'        => 'ESFAST - Xe Máy Điện Thông Minh Tiên Phong Công Nghệ',
            'banners'          => $bannerModel->getActive(),
            'categories'       => $categoryModel->getActive(),
            'featuredProducts' => $productModel->getFeatured(4),
            'newProducts'      => $productModel->getNew(4),
            'bestSellers'      => $productModel->getBestSellers(4),
            'saleProducts'     => $productModel->getOnSale(4),
            'vouchers'         => array_slice($voucherModel->getActivePublic(), 0, 3),
        ]);
    }
}
