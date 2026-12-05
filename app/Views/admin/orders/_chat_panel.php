<!-- ===== ADMIN CHAT PANEL ===== -->
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/chat-bubble.css?v=1">
<style>
#admin-chat-panel {
    position:fixed;bottom:20px;right:20px;z-index:9999;
    width:380px;max-width:calc(100vw - 24px);
    background:#fff;border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,.18);
    border:1.5px solid #dbeafe;
    display:none;flex-direction:column;overflow:hidden;
    max-height:520px;
}
#admin-chat-panel.open { display:flex; animation:slide-up .22s ease; }
#admin-chat-panel-header {
    background:linear-gradient(135deg,#1e3a8a,#2563eb);
    color:#fff;padding:12px 16px;
    display:flex;align-items:center;gap:10px;
}
#admin-chat-msgs {
    flex:1;overflow-y:auto;padding:12px;
    display:flex;flex-direction:column;gap:8px;
    background:#f8fafc;min-height:160px;
}
#admin-chat-to {
    padding:8px 12px;
    background:#eff6ff;
    font-size:13px;
    border-bottom:1px solid #dbeafe;
}
#admin-chat-input-wrap {
    padding:10px;border-top:1px solid #e2e8f0;
    background:#fff;display:flex;gap:8px;
}
#admin-chat-txt {
    flex:1;padding:8px 12px;border:1.5px solid #cbd5e1;
    border-radius:16px;font:inherit;font-size:13px;
    outline:none;resize:none;min-height:36px;
}
#admin-chat-txt:focus { border-color:#2563eb; }
#admin-chat-send-btn {
    width:36px;height:36px;border-radius:50%;
    background:#2563eb;color:#fff;border:none;
    cursor:pointer;font-size:16px;
    display:flex;align-items:center;justify-content:center;
}
</style>

<div id="admin-chat-panel">
    <div id="admin-chat-panel-header">
        <div>💬</div>
        <div style="flex:1">
            <strong style="font-size:14px" id="admin-chat-name">Chat với khách hàng</strong><br>
            <small style="opacity:.85" id="admin-chat-order-label"></small>
        </div>
        <button onclick="closeAdminChat()" style="background:rgba(255,255,255,.18);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:16px">✕</button>
    </div>
    <div id="admin-chat-to"></div>
    <div id="admin-chat-msgs"></div>
    <div id="admin-chat-input-wrap">
        <textarea id="admin-chat-txt" placeholder="Nhắn tin cho khách..." rows="1"
            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendAdminMsg();}"></textarea>
        <button id="admin-chat-send-btn" onclick="sendAdminMsg()">➤</button>
    </div>
</div>

<script>
var adminChatUserId = 0;
var adminChatOrderId = 0;
var adminChatLastId = 0;
var adminPollInterval = null;
var BASE_URL_ADMIN = '<?= BASE_URL ?>';

function escH(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

function adminChat(userId, name, orderId) {
    adminChatUserId = userId;
    adminChatOrderId = orderId;
    adminChatLastId = 0;
    document.getElementById('admin-chat-name').textContent = 'Chat với ' + name;
    document.getElementById('admin-chat-order-label').textContent = orderId ? 'Đơn hàng #' + orderId : '';
    document.getElementById('admin-chat-msgs').innerHTML = '';
    document.getElementById('admin-chat-panel').classList.add('open');
    loadAdminMsgs();
    if (adminPollInterval) clearInterval(adminPollInterval);
    adminPollInterval = setInterval(loadAdminMsgs, 5000);
}

function closeAdminChat() {
    document.getElementById('admin-chat-panel').classList.remove('open');
    if (adminPollInterval) clearInterval(adminPollInterval);
}

function appendAdminMsg(msg) {
    var box = document.getElementById('admin-chat-msgs');
    var div = document.createElement('div');
    var isAdmin = msg.sender_role === 'admin';
    var isNotif = msg.msg_type === 'notification';
    div.className = 'chat-msg ' + (isNotif ? 'notification-msg' : (isAdmin ? 'from-me' : 'from-admin'));
    div.innerHTML = (isNotif ? '🔔 ' : (isAdmin ? '' : '👤 '))
        + escH(msg.message)
        + '<span class="chat-msg-time">' + (msg.created_at ? msg.created_at.substring(11,16) : '') + (isAdmin ? ' · Admin' : ' · Khách') + '</span>';
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    if (parseInt(msg.id) > adminChatLastId) adminChatLastId = parseInt(msg.id);
}

function loadAdminMsgs() {
    if (!adminChatUserId) return;
    fetch(BASE_URL_ADMIN + '/chat/messages?after=' + adminChatLastId + '&admin_view=1&target_user=' + adminChatUserId,
        {headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r => r.json())
    .then(data => {
        if (data.messages) data.messages.forEach(function(m){ appendAdminMsg(m); });
    }).catch(function(){});
}

function sendAdminMsg() {
    if (!adminChatUserId) return;
    var txt = document.getElementById('admin-chat-txt');
    var msg = txt.value.trim();
    if (!msg) return;

    var div = document.createElement('div');
    div.className = 'chat-msg from-me';
    div.innerHTML = escH(msg) + '<span class="chat-msg-time">Vừa xong · Admin</span>';
    document.getElementById('admin-chat-msgs').appendChild(div);
    document.getElementById('admin-chat-msgs').scrollTop = 99999;
    txt.value = '';

    fetch(BASE_URL_ADMIN + '/chat/send', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
        body:'message=' + encodeURIComponent(msg)
            + '&target_user_id=' + adminChatUserId
            + '&order_id=' + adminChatOrderId
    }).then(r => r.json()).then(function(d){
        if (d.id) adminChatLastId = d.id;
    }).catch(function(){});
}
</script>
