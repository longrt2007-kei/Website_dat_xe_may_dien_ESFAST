<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\ValidationHelper;

class ReviewController extends Controller {
    public function index(): void {
        AuthHelper::requireLogin();
        $user = AuthHelper::getCurrentUser();
        $reviews = $this->model('Review')->getByUserId((int)$user['id']);
        $orders = $this->model('Order')->getByUserId((int)$user['id']);

        $this->view('client/account/reviews', [
            'pageTitle' => 'Đánh Giá Sản Phẩm Của Tôi – ESFAST',
            'reviews'   => $reviews,
            'orders'    => $orders,
        ]);
    }

    public function store(): void {
        AuthHelper::requireLogin();
        $productId = (int)$this->getPost('product_id');
        $redirectTarget = $productId > 0 ? 'products/detail/' . $productId : 'products';
        $this->verifyCsrfOrRedirect($redirectTarget);

        $user = AuthHelper::getCurrentUser();
        $rating = (int)$this->getPost('rating', 5);
        $comment = ValidationHelper::cleanString((string)$this->getPost('comment'), 1000);

        if ($productId <= 0 || $rating < 1 || $rating > 5 || mb_strlen($comment, 'UTF-8') < 8) {
            Session::setFlash('error', 'Vui lòng chọn số sao (1-5) và nhập nhận xét ít nhất 8 ký tự.');
            $this->redirect($redirectTarget);
        }

        $reviewModel = $this->model('Review');
        if ($reviewModel->hasUserReviewedProduct((int)$user['id'], $productId)) {
            Session::setFlash('warning', 'Bạn đã gửi đánh giá cho mẫu xe này rồi.');
            $this->redirect($redirectTarget);
        }

        $orderId = $reviewModel->hasUserPurchasedProduct((int)$user['id'], $productId);
        if ($orderId === null) {
            Session::setFlash('error', 'Chỉ khách hàng đã đặt mua mẫu xe này mới có thể gửi đánh giá.');
            $this->redirect($redirectTarget);
        }

        $id = $reviewModel->create([
            'product_id' => $productId,
            'user_id'    => (int)$user['id'],
            'order_id'   => $orderId,
            'rating'     => $rating,
            'comment'    => $comment,
            'status'     => 'pending',
        ]);

        if ($id > 0) {
            Session::setFlash('success', 'Cảm ơn bạn đã đánh giá! Nhận xét đã được gửi tới Admin kiểm duyệt trước khi hiển thị.');
        } else {
            Session::setFlash('error', 'Không thể lưu đánh giá lúc này. Vui lòng thử lại.');
        }
        $this->redirect($redirectTarget);
    }
}
