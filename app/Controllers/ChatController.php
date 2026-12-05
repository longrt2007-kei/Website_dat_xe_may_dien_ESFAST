<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\ValidationHelper;

/**
 * ChatController - Quản lý bóng bóng chat khách hàng <-> admin
 */
class ChatController extends Controller {

    /**
     * GET /chat/messages?after={id} - Lấy tin nhắn mới (AJAX)
     */
    public function messages(): void {
        header('Content-Type: application/json; charset=utf-8');
        $user = AuthHelper::getCurrentUser();
        if (!$user) {
            echo json_encode(['messages' => [], 'unread' => 0]);
            return;
        }
        $afterId     = (int)$this->getQuery('after', '0');
        $userId      = (int)$user['id'];
        $isAdmin     = ($user['role'] ?? '') === 'admin';
        $targetUser  = (int)$this->getQuery('target_user', '0'); // Admin xem chat của 1 user cụ thể
        $adminView   = $this->getQuery('admin_view', '0') === '1';

        $chatModel = $this->model('Chat');

        if ($isAdmin && $adminView && $targetUser > 0) {
            // Admin xem chat của 1 khách cụ thể
            $msgs = $chatModel->getMessagesAfter($targetUser, $afterId);
        } elseif ($isAdmin) {
            // Admin lấy tất cả tin nhắn chưa đọc từ mọi khách
            $msgs = $chatModel->getMessagesAfter(0, $afterId);
        } else {
            $msgs = $chatModel->getMessagesAfter($userId, $afterId);
        }

        // Đếm tin chưa đọc
        $unread = $chatModel->countUnread($userId, $isAdmin);

        // Đánh dấu đã đọc
        $chatModel->markRead($userId, $isAdmin);

        echo json_encode([
            'messages' => $msgs,
            'unread'   => $unread,
        ]);
    }

    /**
     * POST /chat/send - Gửi tin nhắn (AJAX)
     */
    public function send(): void {
        header('Content-Type: application/json; charset=utf-8');
        $user = AuthHelper::getCurrentUser();
        if (!$user) {
            echo json_encode(['error' => 'unauthorized']);
            return;
        }

        $message = ValidationHelper::cleanString((string)$this->getPost('message', ''), 1000);
        if ($message === '') {
            echo json_encode(['error' => 'empty']);
            return;
        }

        $userId   = (int)$user['id'];
        $role     = ($user['role'] ?? '') === 'admin' ? 'admin' : 'customer';
        $targetId = $role === 'admin' ? (int)$this->getPost('target_user_id', '0') : $userId;
        $orderId  = (int)$this->getPost('order_id', '0') ?: null;

        $chatModel = $this->model('Chat');
        $newId = $chatModel->insert([
            'user_id'     => $targetId ?: $userId,
            'sender_role' => $role,
            'message'     => $message,
            'order_id'    => $orderId,
            'msg_type'    => 'text',
        ]);

        echo json_encode(['id' => $newId, 'success' => true]);
    }

    /**
     * API: Admin gửi thông báo cho khách
     * POST /chat/notify
     */
    public function notify(): void {
        header('Content-Type: application/json; charset=utf-8');
        $admin = AuthHelper::getCurrentUser();
        if (!$admin || ($admin['role'] ?? '') !== 'admin') {
            echo json_encode(['error' => 'forbidden']);
            return;
        }

        $targetUserId = (int)$this->getPost('user_id', '0');
        $message      = ValidationHelper::cleanString((string)$this->getPost('message', ''), 1000);
        $orderId      = (int)$this->getPost('order_id', '0') ?: null;

        if (!$targetUserId || $message === '') {
            echo json_encode(['error' => 'invalid']);
            return;
        }

        $chatModel = $this->model('Chat');
        $newId = $chatModel->insert([
            'user_id'     => $targetUserId,
            'sender_role' => 'admin',
            'message'     => $message,
            'order_id'    => $orderId,
            'msg_type'    => 'notification',
        ]);

        echo json_encode(['id' => $newId, 'success' => true]);
    }
}
