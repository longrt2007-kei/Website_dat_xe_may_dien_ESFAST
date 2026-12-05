<?php
declare(strict_types=1);

namespace App\Core;

class App {
    protected mixed $controller = 'HomeController';
    protected string $action = 'index';
    protected array $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (($url[0] ?? '') === 'admin') {
            array_shift($url);
            $module = strtolower($url[0] ?? 'dashboard');
            $controllerName = $this->resolveAdminController($module);
            $file = APP_PATH . '/Controllers/Admin/' . $controllerName . '.php';

            if (!is_file($file)) {
                $controllerName = 'DashboardController';
                $file = APP_PATH . '/Controllers/Admin/' . $controllerName . '.php';
            }
            require_once $file;
            $class = 'App\\Controllers\\Admin\\' . $controllerName;
            $this->controller = new $class();
            array_shift($url);
        } else {
            $prefix = strtolower($url[0] ?? '');
            $controllerName = $this->resolveClientController($prefix);
            if ($controllerName === null) {
                $controllerName = 'PageController';
                $url = ['not-found'];
            } else {
                if ($prefix !== '' && $controllerName !== 'HomeController') {
                    array_shift($url);
                } elseif ($prefix === '') {
                    $url = [];
                }
            }
            $file = APP_PATH . '/Controllers/' . $controllerName . '.php';
            require_once $file;
            $class = 'App\\Controllers\\' . $controllerName;
            $this->controller = new $class();
        }

        if (!empty($url[0])) {
            $candidate = $this->toMethodName($url[0]);
            if (method_exists($this->controller, $candidate)) {
                $this->action = $candidate;
                array_shift($url);
            }
        }

        $this->params = array_values($url);
        call_user_func_array([$this->controller, $this->action], $this->params);
    }

    protected function parseUrl(): array {
        $raw = $_GET['url'] ?? null;
        if ($raw === null) {
            $request = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            if ($scriptDir !== '/' && $scriptDir !== '.') {
                $request = preg_replace('#^' . preg_quote(rtrim($scriptDir, '/'), '#') . '#', '', $request);
            }
            $raw = trim($request, '/');
        }

        $raw = trim(filter_var((string)$raw, FILTER_SANITIZE_URL), '/');
        if ($raw === '') {
            return [];
        }

        $segments = array_values(array_filter(explode('/', $raw), fn($v) => $v !== ''));
        $last = count($segments) - 1;
        if ($last >= 0) {
            $segments[$last] = preg_replace('/\.html?$/i', '', $segments[$last]);
        }

        $aliases = [
            'index'        => [],
            'login'        => ['auth', 'login'],
            'register'     => ['auth', 'register'],
            'logout'       => ['auth', 'logout'],
            'test-ride'    => ['page', 'test-ride'],
            'about'        => ['page', 'about'],
            'contact'      => ['page', 'contact'],
            'battery-swap' => ['page', 'battery-swap'],
            'promotions'   => ['page', 'promotions'],
            'news'         => ['page', 'news'],
            'compare'      => ['page', 'compare'],
            'pin-checkout' => ['page', 'pin-checkout'],
            'pin-upgrade'  => ['page', 'pin-upgrade'],
            'pin-payment'  => ['page', 'pin-payment'],
        ];
        $slug = strtolower($segments[0] ?? '');
        $twoSeg = $slug . '/' . strtolower($segments[1] ?? '');
        if ($twoSeg === 'pin-payment/process') {
            return array_merge(['page', 'process-pin-payment'], array_slice($segments, 2));
        }
        return isset($aliases[$slug])
            ? array_merge($aliases[$slug], array_slice($segments, 1))
            : $segments;
    }

    protected function toMethodName(string $segment): string {
        return lcfirst(str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $segment))));
    }

    protected function resolveAdminController(string $module): string {
        return match ($module) {
            'login'                                         => 'AdminAuthController',
            'orders'                                        => 'AdminOrderController',
            'products'                                      => 'AdminProductController',
            'categories'                                    => 'AdminCategoryController',
            'variants'                                      => 'AdminVariantController',
            'vouchers'                                      => 'AdminVoucherController',
            'reviews'                                       => 'AdminReviewController',
            'customers', 'users'                            => 'AdminUserController',
            'banners', 'payments', 'reports', 'settings', 'test-rides', 'contacts' => 'AdminOperationsController',
            default                                         => 'DashboardController',
        };
    }

    protected function resolveClientController(string $prefix): ?string {
        return match ($prefix) {
            ''                               => 'HomeController',
            'product', 'products', 'san-pham'=> 'ProductController',
            'category', 'categories'         => 'CategoryController',
            'cart', 'gio-hang'               => 'CartController',
            'checkout', 'thanh-toan'         => 'CheckoutController',
            'payment'                        => 'PaymentController',
            'order', 'orders', 'don-hang'    => 'OrderController',
            'voucher', 'vouchers'            => 'VoucherController',
            'review', 'reviews'              => 'ReviewController',
            'account', 'tai-khoan'           => 'AccountController',
            'auth'                           => 'AuthController',
            'page'                           => 'PageController',
            'chat'                           => 'ChatController',
            default                          => null,
        };
    }
}
