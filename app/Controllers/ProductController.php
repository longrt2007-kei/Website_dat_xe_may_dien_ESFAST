<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\AuthHelper;

class ProductController extends Controller {
    public function index(): void {
        $productModel = $this->model('Product');
        $categoryModel = $this->model('Category');
        $brandModel = $this->model('Brand');

        $categoryId = $this->getQuery('category') ? (int)$this->getQuery('category') : null;
        $brandId = $this->getQuery('brand') ? (int)$this->getQuery('brand') : null;
        $minPrice = $this->getQuery('min_price') !== null && is_numeric($this->getQuery('min_price')) ? (float)$this->getQuery('min_price') : null;
        $maxPrice = $this->getQuery('max_price') !== null && is_numeric($this->getQuery('max_price')) ? (float)$this->getQuery('max_price') : null;
        $keyword = $this->getQuery('q');
        $sort = (string)$this->getQuery('sort', 'newest');

        $allProducts = $productModel->filterProducts($categoryId, $minPrice, $maxPrice, $keyword, $sort, $brandId);
        $perPage = 8;
        $totalItems = count($allProducts);
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        $page = max(1, min($totalPages, (int)$this->getQuery('page', 1)));
        $products = array_slice($allProducts, ($page - 1) * $perPage, $perPage);

        $this->view('client/products/index', [
            'pageTitle'     => 'Showroom Xe Máy Điện Thông Minh ESFAST',
            'products'      => $products,
            'totalItems'    => $totalItems,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'categories'    => $categoryModel->getActive(),
            'brands'        => $brandModel->getActive(),
            'selectedCat'   => $categoryId,
            'selectedBrand' => $brandId,
            'keyword'       => $keyword,
            'currentSort'   => $sort,
        ]);
    }

    public function category($id = null): void {
        $this->redirect('category/' . (int)$id);
    }

    public function detail($id = null): void {
        $id = (int)$id ?: (int)$this->getQuery('id');
        if (!$id) {
            $this->redirect('products');
        }

        $productModel = $this->model('Product');
        $product = $productModel->findById($id);
        if (!$product) {
            http_response_code(404);
            $this->view('client/errors/404', ['pageTitle' => 'Không tìm thấy sản phẩm – ESFAST']);
            return;
        }

        $currentPrice = (float)($product['sale_price'] ?: $product['price']);
        $relatedProducts = $productModel->getRelatedProducts(
            $id,
            (int)$product['category_id'],
            $currentPrice,
            4,
            !empty($product['brand_id']) ? (int)$product['brand_id'] : null
        );

        $reviewModel = $this->model('Review');
        $reviews = $reviewModel->getApprovedByProduct($id);
        $ratingStats = $reviewModel->getRatingSummary($id);

        $user = AuthHelper::getCurrentUser();
        $canReview = false;
        $alreadyReviewed = false;
        if ($user) {
            $alreadyReviewed = $reviewModel->hasUserReviewedProduct((int)$user['id'], $id);
            $purchasedOrderId = $reviewModel->hasUserPurchasedProduct((int)$user['id'], $id);
            $canReview = ($purchasedOrderId !== null && !$alreadyReviewed);
        }

        $this->view('client/products/detail', [
            'pageTitle'       => $product['name'] . ' – ESFAST Việt Nam',
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'reviews'         => $reviews,
            'ratingStats'     => $ratingStats,
            'canReview'       => $canReview,
            'alreadyReviewed' => $alreadyReviewed,
        ]);
    }
}
