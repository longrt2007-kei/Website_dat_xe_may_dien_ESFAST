<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;

class AdminReviewController extends Controller {
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index(): void {
        $status = $this->getQuery('status', 'all');
        $search = $this->getQuery('search');
        $reviewModel = $this->model('Review');
        $reviews = $reviewModel->getAll($status, $search);
        $pendingCount = $reviewModel->countPending();

        $this->view('admin/reviews/index', [
            'pageTitle'     => 'Quản Lý Đánh Giá Khách Hàng – ESFAST Admin',
            'reviews'       => $reviews,
            'currentStatus' => $status,
            'search'        => $search,
            'pendingCount'  => $pendingCount,
        ]);
    }

    public function updateStatus($id = null): void {
        $id = (int)$id;
        $status = (string)$this->getPost('status', 'approved');
        if ($id > 0 && $this->model('Review')->updateStatus($id, $status)) {
            Session::setFlash('success', 'Đã cập nhật trạng thái đánh giá.');
        } else {
            Session::setFlash('error', 'Không thể cập nhật đánh giá.');
        }
        $this->redirect('admin/reviews');
    }

    public function delete($id = null): void {
        $id = (int)$id;
        if ($id > 0) {
            $this->model('Review')->delete($id);
            Session::setFlash('info', 'Đã xóa đánh giá.');
        }
        $this->redirect('admin/reviews');
    }
}
