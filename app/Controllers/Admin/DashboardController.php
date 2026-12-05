<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\AuthHelper;

class DashboardController extends Controller {
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index(): void {
        $orderModel = $this->model('Order');
        $productModel = $this->model('Product');
        $userModel = $this->model('User');
        $reviewModel = $this->model('Review');
        $testRideModel = $this->model('TestRide');
        $contactModel = $this->model('Contact');
        $batteryModel = $this->model('BatteryPlan');

        $pendingDeposits = $orderModel->countPendingDeposits();
        $paidOrders = $orderModel->countPaidOrders();
        $totalRevenue = $orderModel->getTotalRevenue();
        $allOrders = $orderModel->getAllOrders(null, null, null);
        $recentOrders = array_slice($allOrders, 0, 8);
        $monthlyRevenue = array_reverse($orderModel->getMonthlyRevenue());
        $products = $productModel->getAllActive(100);
        $topProducts = array_slice($products, 0, 5);
        $totalUsers = count($userModel->getAllUsers());

        $pendingReviews = $reviewModel->countPending();
        $pendingRides = count(array_filter($testRideModel->getAll(), static fn(array $r): bool => ($r['status'] ?? '') === 'pending'));
        $newContacts = count(array_filter($contactModel->getAll(), static fn(array $c): bool => ($c['status'] ?? '') === 'new'));
        $batteryPlans = $batteryModel->getPlans();
        $batteryLocations = $batteryModel->getLocations();

        $this->view('admin/dashboard/index', [
            'pageTitle'        => 'Bảng Điều Khiển Quản Trị – ESFAST Admin',
            'pendingDeposits'  => $pendingDeposits,
            'paidOrders'       => $paidOrders,
            'totalRevenue'     => $totalRevenue,
            'totalOrders'      => count($allOrders),
            'recentOrders'     => $recentOrders,
            'monthlyRevenue'   => $monthlyRevenue,
            'totalProducts'    => count($products),
            'topProducts'      => $topProducts,
            'totalUsers'       => $totalUsers,
            'pendingReviews'   => $pendingReviews,
            'pendingRides'     => $pendingRides,
            'newContacts'      => $newContacts,
            'batteryPlans'     => $batteryPlans,
            'batteryLocations' => $batteryLocations,
        ]);
    }
}
