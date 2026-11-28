<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Helpers\AuthHelper;

class LegacyAdminController extends Controller {
    public function __construct() {
        AuthHelper::requireAdmin();
    }

    public function index() {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $page = preg_replace('/\.html?$/i', '', basename(rtrim($path, '/')));
        $allowed = ['banners', 'payments', 'reports', 'settings', 'test-rides'];
        if (!in_array($page, $allowed, true)) {
            http_response_code(404);
            $page = 'index';
        }

        $this->view('legacy/admin/' . $page, [
            'pageTitle' => 'ESFAST Admin – ' . ucfirst(str_replace('-', ' ', $page))
        ]);
    }
}
