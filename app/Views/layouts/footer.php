<?php
if (!empty($isAdmin)) {
    require APP_PATH . '/Views/layouts/admin_footer.php';
    return;
}
// Fully-qualified call — footer.php has no namespace declaration
$footerUser = \App\Helpers\AuthHelper::getCurrentUser();
?>
</main>
<footer class="footer">
    <div class="footer-inner">
        <div>
            <h3>⚡ ESFAST Smart Electric</h3>
            <p>Xe máy điện thông minh — vận hành êm ái, công nghệ pin LFP an toàn, tiết kiệm chi phí và thân thiện môi trường.</p>
            <p><strong>Hotline:</strong> <?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?> · <strong>Email:</strong> cskh@esfast.vn</p>
            <p style="font-size:12.5px;color:#94a3b8"><?= htmlspecialchars(COMPANY_NAME, ENT_QUOTES, 'UTF-8') ?> · MST: <?= htmlspecialchars(COMPANY_TAX_CODE, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div>
            <h3>Khám phá &amp; Mua xe</h3>
            <a href="<?= BASE_URL ?>/category">Danh mục xe điện</a>
            <a href="<?= BASE_URL ?>/products">Showroom xe</a>
            <a href="<?= BASE_URL ?>/compare">So sánh thông số</a>
            <a href="<?= BASE_URL ?>/voucher">Kho Voucher ưu đãi</a>
            <a href="<?= BASE_URL ?>/promotions">Chương trình khuyến mãi</a>
        </div>
        <div>
            <h3>Dịch vụ &amp; Đơn hàng</h3>
            <a href="<?= BASE_URL ?>/cart">Giỏ hàng</a>
            <a href="<?= BASE_URL ?>/orders">Tra cứu đơn hàng</a>
            <a href="<?= BASE_URL ?>/payment">Lịch sử thanh toán</a>
            <a href="<?= BASE_URL ?>/test-ride">Đăng ký lái thử</a>
            <a href="<?= BASE_URL ?>/battery-swap">Mạng lưới trạm đổi pin</a>
        </div>
        <div>
            <h3>Thông tin &amp; Hỗ trợ</h3>
            <a href="<?= BASE_URL ?>/about">Về ESFAST</a>
            <a href="<?= BASE_URL ?>/news">Tin tức &amp; Kiến thức</a>
            <a href="<?= BASE_URL ?>/contact">Liên hệ &amp; Showroom</a>
            <a href="<?= BASE_URL ?>/account">Tài khoản cá nhân</a>
            <a href="<?= BASE_URL ?>/admin/login">Cổng quản trị</a>
        </div>
    </div>
    <div style="border-top:1px solid #1e3a52;padding:15px 24px;text-align:center;font-size:12.5px;color:#94a3b8">
        © <?= date('Y') ?> ESFAST Smart Electric. All rights reserved.
    </div>
</footer>

<!-- ===== CHAT BUBBLE ===== -->
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/chat-bubble.css?v=1">

<div id="es-chat-bubble">
    <div id="es-chat-window">
        <div id="es-chat-header">
            <div class="avatar-admin">💬</div>
            <div class="info">
                <strong>ESFAST Support</strong>
                <small><span class="online-dot"></span>Chat với Admin &amp; Nhận thông báo</small>
            </div>
            <button id="es-chat-close" onclick="toggleChat()" title="Đóng">✕</button>
        </div>

        <?php if ($footerUser): ?>
        <div id="es-chat-messages">
            <!-- Tin nhắn sẽ được load qua AJAX -->
            <div class="chat-msg from-admin">
                <div>👋 Xin chào <strong><?= htmlspecialchars($footerUser['full_name'] ?? 'bạn', ENT_QUOTES, 'UTF-8') ?></strong>! Chúng tôi có thể hỗ trợ gì cho bạn?</div>
                <span class="chat-msg-time">ESFAST Support</span>
            </div>
        </div>
        <div id="es-chat-input-area">
            <textarea id="es-chat-input" placeholder="Nhắn tin với Admin ESFAST..." rows="1"
                      onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendChatMsg();}"></textarea>
            <button id="es-chat-send" onclick="sendChatMsg()" title="Gửi">➤</button>
        </div>
        <?php else: ?>
        <div id="es-chat-login-prompt">
            <div style="font-size:28px;margin-bottom:10px">💬</div>
            <p>Vui lòng <a href="<?= BASE_URL ?>/auth/login">đăng nhập</a> để nhắn tin với Admin và nhận thông báo về đơn hàng.</p>
        </div>
        <?php endif; ?>
    </div>

    <button id="es-chat-toggle" onclick="toggleChat()" title="Chat với Admin">
        <span id="chat-icon">💬</span>
        <span id="es-chat-unread-badge" class="<?= $footerUser ? '' : '' ?>">0</span>
    </button>
</div>

<script>
var CHAT_BASE_URL = '<?= BASE_URL ?>';
var CHAT_USER_ID = <?= $footerUser ? (int)($footerUser['id'] ?? 0) : 'null' ?>;
var chatOpen = false;
var chatPollInterval = null;
var lastMsgId = 0;

function toggleChat() {
    chatOpen = !chatOpen;
    var win = document.getElementById('es-chat-window');
    var icon = document.getElementById('chat-icon');
    if (chatOpen) {
        win.classList.add('open');
        icon.textContent = '✕';
        clearUnreadBadge();
        if (CHAT_USER_ID) loadMessages();
    } else {
        win.classList.remove('open');
        icon.textContent = '💬';
    }
}

function clearUnreadBadge() {
    var badge = document.getElementById('es-chat-unread-badge');
    badge.textContent = '0';
    badge.classList.remove('show');
}

function showUnreadBadge(count) {
    var badge = document.getElementById('es-chat-unread-badge');
    badge.textContent = count;
    badge.classList.add('show');
}

function formatTime(ts) {
    var d = new Date(ts);
    return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
}

function appendMsg(msg) {
    var box = document.getElementById('es-chat-messages');
    if (!box) return;
    var div = document.createElement('div');
    var isMe = msg.sender_role === 'customer';
    var isNotif = msg.msg_type === 'notification';
    div.className = 'chat-msg ' + (isNotif ? 'notification-msg' : (isMe ? 'from-me' : 'from-admin'));
    div.innerHTML = (isNotif ? '🔔 ' : '') + escHtml(msg.message)
        + '<span class="chat-msg-time">' + (msg.created_at ? msg.created_at.substring(11,16) : '') + (isMe ? '' : ' · Admin') + '</span>';
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    if (parseInt(msg.id) > lastMsgId) lastMsgId = parseInt(msg.id);
}

function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function loadMessages() {
    if (!CHAT_USER_ID) return;
    fetch(CHAT_BASE_URL + '/chat/messages?after=' + lastMsgId, {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r => r.json())
    .then(data => {
        if (data.messages && data.messages.length > 0) {
            data.messages.forEach(function(msg){ appendMsg(msg); });
        }
        if (data.unread > 0 && !chatOpen) showUnreadBadge(data.unread);
    }).catch(function(){});
}

function sendChatMsg() {
    if (!CHAT_USER_ID) { window.location.href = CHAT_BASE_URL + '/auth/login'; return; }
    var input = document.getElementById('es-chat-input');
    var msg = input.value.trim();
    if (!msg) return;

    // Hiển thị ngay
    var box = document.getElementById('es-chat-messages');
    var div = document.createElement('div');
    div.className = 'chat-msg from-me';
    div.innerHTML = escHtml(msg) + '<span class="chat-msg-time">Vừa xong</span>';
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    input.value = '';

    fetch(CHAT_BASE_URL + '/chat/send', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
        body: 'message=' + encodeURIComponent(msg)
    }).then(r => r.json()).then(function(d){
        if (d.id) lastMsgId = d.id;
    }).catch(function(){});
}

// Auto-resize textarea
var inp = document.getElementById('es-chat-input');
if (inp) inp.addEventListener('input', function(){
    this.style.height = 'auto';
    this.style.height = Math.min(this.scrollHeight, 100) + 'px';
});

// Polling mỗi 8 giây
if (CHAT_USER_ID) {
    chatPollInterval = setInterval(loadMessages, 8000);
    // Load tin nhắn ban đầu sau 1 giây
    setTimeout(loadMessages, 1200);
}
</script>
</body>
</html>
