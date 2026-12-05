<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\ValidationHelper;
use App\Helpers\CsrfHelper;

class PageController extends Controller {
    public function index(): void {
        $this->redirect('');
    }

    public function promotions(): void {
        $vouchers = $this->model('Voucher')->getActivePublic();
        $saleProducts = $this->model('Product')->getOnSale(8);
        $this->view('client/pages/promotions', [
            'pageTitle'    => 'Ưu Đãi & Khuyến Mãi – ESFAST',
            'vouchers'     => $vouchers,
            'saleProducts' => $saleProducts,
        ]);
    }

    public function news($slug = null): void {
        $articles = $this->getNewsArticles();
        if ($slug) {
            foreach ($articles as $article) {
                if ($article['slug'] === $slug) {
                    $this->view('client/pages/news_detail', [
                        'pageTitle' => $article['title'] . ' – Tin tức ESFAST',
                        'article'   => $article,
                        'others'    => array_filter($articles, fn($a) => $a['slug'] !== $slug),
                    ]);
                    return;
                }
            }
        }
        $this->view('client/pages/news', [
            'pageTitle' => 'Tin Tức & Kiến Thức Xe Điện – ESFAST',
            'articles'  => $articles,
        ]);
    }

    public function compare(): void {
        $allProducts = $this->model('Product')->getAllWithSpecs(20);
        $idsParam = (string)$this->getQuery('ids', '');
        $selectedIds = array_values(array_filter(array_map('intval', explode(',', $idsParam))));
        if (empty($selectedIds)) {
            $selectedIds = array_slice(array_column($allProducts, 'id'), 0, 3);
        }
        $selectedIds = array_slice($selectedIds, 0, 4);
        $compared = array_values(array_filter($allProducts, fn($p) => in_array((int)$p['id'], $selectedIds, true)));
        if (empty($compared)) {
            $compared = array_slice($allProducts, 0, 3);
        }

        $this->view('client/pages/compare', [
            'pageTitle'   => 'So Sánh Thông Số Xe Điện – ESFAST',
            'allProducts' => $allProducts,
            'products'    => $compared,
            'selectedIds' => array_map('intval', array_column($compared, 'id')),
        ]);
    }

    public function payment(): void {
        AuthHelper::requireLogin();
        $this->redirect('payment');
    }

    public function pinCheckout(): void {
        AuthHelper::requireLogin();
        $this->redirect('checkout');
    }

    public function pinUpgrade(): void {
        AuthHelper::requireLogin();
        if ($this->isPost()) {
            if (!CsrfHelper::verify((string)$this->getPost('_csrf_token'))) {
                Session::setFlash('error', 'Phiên đăng ký đã hết hạn. Vui lòng thử lại.');
                $this->redirect('battery-swap');
            }
            $plan = trim((string)$this->getPost('plan', 'Smart'));
            $location = trim((string)$this->getPost('location', 'Hà Nội — Cầu Giấy'));
            $prices = ['Eco' => 199000, 'Smart' => 349000, 'Pro' => 499000];
            foreach ($this->model('BatteryPlan')->getPlans() as $bp) {
                if (!empty($bp['is_active']) && !empty($bp['name'])) {
                    $prices[$bp['name']] = (float)$bp['price'];
                }
            }
            if (!isset($prices[$plan])) {
                $plan = 'Smart';
            }

            Session::set('battery_payment', [
                'plan' => $plan,
                'location' => $location,
                'price' => $prices[$plan],
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $this->redirect('pin-payment');
        }
        $this->redirect('battery-swap');
    }

    public function pinPayment(): void {
        AuthHelper::requireLogin();
        $payment = Session::get('battery_payment');
        if (!$payment) {
            Session::setFlash('info', 'Vui lòng chọn một gói pin trước khi thanh toán.');
            $this->redirect('battery-swap');
        }
        $this->view('client/pages/pin_payment', [
            'pageTitle' => 'Thanh Toán Gói Pin – ESFAST',
            'payment' => $payment,
        ]);
    }

    public function processPinPayment(): void {
        AuthHelper::requireLogin();
        $this->verifyCsrfOrRedirect('pin-payment');
        $payment = Session::get('battery_payment');
        if (!$payment) {
            Session::setFlash('error', 'Phiên thanh toán gói pin đã hết hạn.');
            $this->redirect('battery-swap');
        }
        $method = (string)$this->getPost('payment_method', 'qr');
        $labels = ['qr' => 'QR Pay', 'bank' => 'Chuyển khoản', 'cash' => 'Thanh toán tại điểm dịch vụ'];
        $payment['payment_method'] = $labels[$method] ?? $labels['qr'];
        $payment['paid_at'] = date('Y-m-d H:i:s');
        Session::set('battery_subscription', $payment);
        Session::remove('battery_payment');
        Session::set('battery_plan_next_month', $payment);
        Session::setFlash('success', 'Thanh toán gói pin thành công. Gói ' . $payment['plan'] . ' sẽ được áp dụng cho chu kỳ tháng tiếp theo tại ' . $payment['location'] . '.');
        $this->redirect('battery-swap');
    }

    public function about(): void {
        $showrooms = $this->model('Showroom')->getActive();
        $this->view('client/pages/about', [
            'pageTitle' => 'Về Chúng Tôi – Thương Hiệu Xe Điện ESFAST',
            'showrooms' => $showrooms,
        ]);
    }

    public function contact(): void {
        $showrooms = $this->model('Showroom')->getActive();
        $this->view('client/pages/contact', [
            'pageTitle' => 'Liên Hệ & Hệ Thống Showroom – ESFAST',
            'showrooms' => $showrooms,
        ]);
    }

    public function submitContact(): void {
        $this->verifyCsrfOrRedirect('contact');
        $fullName = ValidationHelper::cleanString((string)$this->getPost('full_name'), 100);
        $phone = ValidationHelper::cleanString((string)$this->getPost('phone'), 20);
        $email = ValidationHelper::cleanString((string)$this->getPost('email'), 100);
        $subject = ValidationHelper::cleanString((string)$this->getPost('subject'), 150);
        $message = ValidationHelper::cleanString((string)$this->getPost('message'), 1500);

        if ($fullName === '' || !ValidationHelper::isValidPhone($phone) || $message === '') {
            Session::setFlash('error', 'Vui lòng nhập họ tên, số điện thoại hợp lệ và nội dung liên hệ.');
            $this->redirect('contact');
        }
        if ($email !== '' && !ValidationHelper::isValidEmail($email)) {
            Session::setFlash('error', 'Email không hợp lệ.');
            $this->redirect('contact');
        }

        $id = $this->model('Contact')->create([
            'full_name' => $fullName,
            'phone'     => $phone,
            'email'     => $email,
            'subject'   => $subject ?: 'Tư vấn sản phẩm ESFAST',
            'message'   => $message,
        ]);

        Session::setFlash(
            $id ? 'success' : 'error',
            $id ? 'Đã gửi yêu cầu liên hệ! Chuyên viên ESFAST sẽ phản hồi trong thời gian sớm nhất.' : 'Không thể gửi liên hệ lúc này.'
        );
        $this->redirect('contact');
    }

    public function batterySwap(): void {
        $showrooms = $this->model('Showroom')->getActive();
        $batteryModel = $this->model('BatteryPlan');
        $activePlans = array_values(array_filter($batteryModel->getPlans(), static fn(array $p): bool => !empty($p['is_active'])));
        $this->view('client/pages/battery_swap', [
            'pageTitle'        => 'Mạng Lưới Trạm Đổi Pin & Gói Cước Năng Lượng – ESFAST',
            'showrooms'        => $showrooms,
            'batteryPlans'     => $activePlans,
            'batteryLocations' => $batteryModel->getLocations(),
        ]);
    }

    public function testRide(): void {
        $products = $this->model('Product')->getAllActive();
        $showrooms = $this->model('Showroom')->getActive();
        $this->view('client/pages/test_ride', [
            'pageTitle' => 'Đăng Ký Lái Thử Xe Điện – ESFAST',
            'products'  => $products,
            'showrooms' => $showrooms,
        ]);
    }

    public function submitTestRide(): void {
        $this->verifyCsrfOrRedirect('test-ride');
        $fullName = ValidationHelper::cleanString((string)$this->getPost('full_name'), 100);
        $phone = ValidationHelper::cleanString((string)$this->getPost('phone'), 20);
        $email = ValidationHelper::cleanString((string)$this->getPost('email'), 100);

        if ($fullName === '' || !ValidationHelper::isValidPhone($phone)) {
            Session::setFlash('error', 'Vui lòng nhập họ tên và số điện thoại hợp lệ.');
            $this->redirect('test-ride');
        }

        $id = $this->model('TestRide')->create([
            'full_name'      => $fullName,
            'phone'          => $phone,
            'email'          => $email,
            'bike_model'     => ValidationHelper::cleanString((string)$this->getPost('bike_model'), 100),
            'location'       => ValidationHelper::cleanString((string)$this->getPost('location'), 150),
            'preferred_date' => $this->getPost('preferred_date') ?: date('Y-m-d', strtotime('+1 day')),
            'message'        => ValidationHelper::cleanString((string)$this->getPost('message'), 500),
        ]);

        Session::setFlash(
            $id ? 'success' : 'error',
            $id ? 'Đăng ký lái thử thành công! Chuyên viên tư vấn ESFAST sẽ liên hệ với bạn trong 15 phút.' : 'Có lỗi xảy ra khi gửi thông tin lái thử.'
        );
        $this->redirect('test-ride');
    }

    public function notFound(): void {
        http_response_code(404);
        $this->view('client/errors/404', [
            'pageTitle' => '404 - Không Tìm Thấy Trang | ESFAST',
        ]);
    }

    private function getNewsArticles(): array {
        return [
            [
                'slug'     => 'cong-nghe-pin-lfp-the-he-moi',
                'category' => 'Công nghệ pin',
                'date'     => '20/11/2026',
                'image'    => BASE_URL . '/images/post_lfp_battery.jpg',
                'title'    => 'Công nghệ pin LFP thế hệ mới trên xe máy điện ESFAST có gì vượt trội?',
                'summary'  => 'Pin LFP đạt tuổi thọ hơn 2.000 chu kỳ sạc, chống cháy nổ tốt và giúp xe di chuyển tới 203 km mỗi lần sạc đầy.',
                'content'  => [
                    'Pin Lithium Iron Phosphate (LFP) được ESFAST trang bị đồng bộ trên các dòng xe mới như Theon S, Feliz S và Evo 200 nhờ khả năng chịu nhiệt ổn định và độ an toàn cao.',
                    'So với ắc quy chì truyền thống, pin LFP nhẹ hơn đáng kể, giữ được trên 70% dung lượng sau hơn 2.000 chu kỳ sạc-xả và đạt chuẩn chống nước IP67 phù hợp điều kiện mưa ngập đô thị Việt Nam.',
                    'Kết hợp cùng mạng lưới trạm đổi pin ESFAST và gói bảo hành chính hãng 5 năm, người dùng hoàn toàn yên tâm khi di chuyển hàng ngày hoặc đi đường dài.',
                ],
            ],
            [
                'slug'     => 'so-sanh-chi-phi-xe-dien-va-xe-xang',
                'category' => 'Kinh tế vận hành',
                'date'     => '15/11/2026',
                'image'    => BASE_URL . '/images/post_compare_cost.jpg',
                'title'    => 'Bài toán chi phí: Sử dụng xe máy điện ESFAST tiết kiệm tới 80% so với xe xăng',
                'summary'  => 'Phân tích thực tế chi phí nhiên liệu, thay dầu và bảo dưỡng định kỳ trong 3 năm sử dụng giữa xe máy điện và xe tay ga xăng.',
                'content'  => [
                    'Với quãng đường trung bình 40 km mỗi ngày (1.200 km/tháng), chi phí điện sạc cho một chiếc ESFAST Evo 200 chỉ khoảng 35.000 – 45.000 đồng mỗi tháng.',
                    'Xe điện không cần thay nhớt động cơ, không có bugi, lọc gió hay dây đai phức tạp như xe xăng, giúp cắt giảm đáng kể chi phí bảo trì định kỳ.',
                    'Ngoài ra, khách hàng đặt xe trực tuyến trên ESFAST còn được hưởng voucher giảm giá lên đến 2.000.000 ₫ và chính sách đặt cọc minh bạch.',
                ],
            ],
            [
                'slug'     => 'huong-dan-bao-duong-xe-may-dien',
                'category' => 'Kinh nghiệm sử dụng',
                'date'     => '08/11/2026',
                'image'    => BASE_URL . '/images/post_maintenance.jpg',
                'title'    => '5 thói quen giúp xe máy điện luôn bền bỉ và giữ pin tối ưu sau nhiều năm',
                'summary'  => 'Sạc đúng bộ sạc chính hãng, kiểm tra áp suất lốp và bảo dưỡng phanh định kỳ giúp xe luôn vận hành êm ái.',
                'content'  => [
                    'Luôn sử dụng bộ sạc chính hãng đi kèm xe và hạn chế để pin cạn kiệt về 0% trong thời gian dài.',
                    'Sau khi đi qua đoạn đường ngập nước sâu, nên lau khô khu vực giắc sạc trước khi cắm điện và kiểm tra hệ thống phanh đĩa định kỳ mỗi 3.000 km.',
                    'Đưa xe tới hệ thống Showroom ESFAST tại Hà Nội, TP.HCM hoặc Đà Nẵng để được kiểm tra phần mềm và chẩn đoán pin miễn phí.',
                ],
            ],
        ];
    }
}
