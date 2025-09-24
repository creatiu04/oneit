<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- ส่วน PHP สำหรับดึงข้อมูลการแจ้งเตือน (เหมือนเดิม) ---
$unread_notifications = [];
$unread_count = 0;
if (isset($_SESSION['user_id'])) {
    @require_once 'db_connect.php';
    if (isset($conn)) {
        $user_id_notif = $_SESSION['user_id'];
        $notif_stmt = $conn->prepare("SELECT * FROM contact_replies WHERE user_id = ? ORDER BY reply_date DESC LIMIT 10");
        $notif_stmt->bind_param("i", $user_id_notif);
        $notif_stmt->execute();
        $notifications_result = $notif_stmt->get_result();
        while ($row = $notifications_result->fetch_assoc()) {
            if ($row['is_read'] == 0) {
                $unread_count++;
            }
            $unread_notifications[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONE IT - Ultimate IT & Gaming Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #e60000; --secondary-color: #0d6efd; --dark-color: #212529;
            --light-color: #f8f9fa; --text-color: #343a40; --border-color: #dee2e6;
        }
        body { font-family: 'Kanit', sans-serif; margin: 0; background-color: var(--light-color); color: var(--text-color); }
        .container { max-width: 1320px; margin: 0 auto; padding: 0 1rem; }

        header { background-color: #fff; padding: 1rem 0; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #f0f0f0; }

        /* --- ✨ CSS ที่แก้ไขเพื่อปรับ Layout ให้สมดุล ✨ --- */
        .header-container {
            display: grid;
            grid-template-columns: 1fr auto 1fr; /* แบ่ง 3 ส่วน: ซ้าย | กลาง (ตามขนาดเนื้อหา) | ขวา */
            align-items: center;
            gap: 2rem;
            max-width: 100%; /* ทำให้เต็มความกว้าง */
            padding: 0 2rem; /* เพิ่มระยะห่างจากขอบเว็บ */
            box-sizing: border-box;
        }
        .logo {
            justify-self: start;
             /* จัดโลโก้ชิดซ้ายสุดของช่องซ้าย */
        }
        .search-form {
            max-width: 500px; /* คงขนาดเดิมไว้ */
        }
        .header-actions {
            justify-self: end; /* จัดปุ่มทั้งหมดชิดขวาสุดของช่องขวา */
        }
        /* --- จบส่วนที่แก้ไข --- */

        .logo a { display: flex; align-items: center; text-decoration: none; gap: 0.8rem; }
        .logo img { height: 50px; width: auto; }
        .logo h2 { margin: 0; font-size: 1.8rem; color: var(--dark-color); }

        .search-form input { border: 1px solid var(--border-color); padding: 0.8rem 15rem 0.8rem 1rem; font-size: 1rem; width: 230px; outline-color: var(--secondary-color); border-radius: 50px; box-sizing: border-box; border-color: #0d6efd; }
         .search-form h3 {
    margin: 0 0 0.5rem 0;
    font-size: 1.2rem;
    color: var(--dark-color);
    text-align: center;
}
        .search-form button { display: none; }

        .header-actions { display: flex; align-items: center; gap: 0.8rem; flex-shrink: 0; }
        .action-button { display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; border-radius: 50px; text-decoration: none; font-size: 0.9rem; font-weight: 500; color: var(--text-color); background-color: transparent; border: 1px solid var(--border-color); transition: all 0.3s ease; cursor: pointer; position: relative; }
        .action-button:hover { background-color: #f8f9fa; border-color: #ccc; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .cart-badge { position: absolute; top: -5px; right: -5px; background-color: var(--primary-color); color: white; border-radius: 50%; font-size: 0.7rem; width: 18px; height: 18px; display: flex; justify-content: center; align-items: center; }

        .nav-bar { background-color: #fff; padding: 0.2rem 0; border-bottom: 1px solid #f0f0f0; }
        .nav-links { display: flex; justify-content: center; align-items: center; gap: 0.5rem; }
        .nav-links a { color: #555; text-decoration: none; font-weight: 500; font-size: 1rem; padding: 0.8rem 1.2rem; position: relative; transition: color 0.3s ease; border-radius: 8px; }
        .nav-links a:hover { color: var(--secondary-color); background-color: #f5f5f5; }

        /* --- CSS Chatbot (เหมือนเดิม) --- */
        .chatbot-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.4); backdrop-filter: blur(5px); z-index: 9998; opacity: 0; pointer-events: none; transition: opacity 0.3s ease; }
        .chatbot-window { position: fixed; top: 50%; left: 50%; width: 400px; height: 650px; max-height: 90vh; background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); overflow: hidden; z-index: 9999; opacity: 0; pointer-events: none; display: flex; flex-direction: column; transform: translate(-50%, -50%) scale(0.8); transition: opacity 0.3s ease, transform 0.3s ease; }
        body.chatbot-active .chatbot-overlay, body.chatbot-active .chatbot-window { opacity: 1; pointer-events: auto; }
        body.chatbot-active .chatbot-window { transform: translate(-50%, -50%) scale(1); }
        body.chatbot-active { overflow: hidden; }
        .chat-header { background: #fff; color: var(--dark-color); padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; flex-shrink: 0; }
        .header-title { display: flex; align-items: center; gap: 0.8rem; }
        .header-title img { height: 30px; }
        .header-title h3 { margin: 0; font-size: 1.1rem; }
        .chat-close-btn { font-size: 1.8rem; cursor: pointer; color: #aaa; transition: color 0.2s;}
        .chat-close-btn:hover { color: #333; }
        .chat-log { flex-grow: 1; overflow-y: auto; padding: 1.5rem; display: flex; flex-direction: column; }
        .message { max-width: 80%; padding: 0.8rem 1.2rem; border-radius: 20px; line-height: 1.6; margin-bottom: 1rem; word-wrap: break-word; }
        .user-message { background-color: var(--secondary-color); color: #fff; align-self: flex-end; border-bottom-right-radius: 5px; }
        .bot-message { background-color: #f1f1f1; color: var(--dark-color); align-self: flex-start; border-bottom-left-radius: 5px; }
        .chat-input { display: flex; align-items: center; gap: 0.8rem; padding: 0.8rem; border-top: 1px solid #f0f0f0; flex-shrink: 0; background: #fff; }
        .chat-input input { flex-grow: 1; border: none; padding: 0.9rem; font-size: 1rem; background: #f1f1f1; border-radius: 25px; }
        .chat-input button { background: var(--secondary-color); color: #fff; border: none; border-radius: 50%; width: 48px; height: 48px; font-size: 1.5rem; cursor: pointer; display: flex; justify-content: center; align-items: center; }

        /* --- CSS การแจ้งเตือน (เหมือนเดิม) --- */
        .notification-dropdown { position: absolute; top: 120%; right: 0; width: 350px; background-color: #fff; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.15); border: 1px solid #f0f0f0; overflow: hidden; z-index: 1010; opacity: 0; visibility: hidden; transform: translateY(10px); transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s; }
        .action-button.notification-trigger:hover .notification-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
        .notification-header { padding: 1rem; font-weight: 600; border-bottom: 1px solid #f0f0f0; }
        .notification-list { max-height: 400px; overflow-y: auto; padding: 0; margin: 0; }
        .notification-item { display: block; padding: 1rem; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: var(--text-color); transition: background-color 0.2s; }
        .notification-item:last-child { border-bottom: none; }
        .notification-item:hover { background-color: #f8f9fa; }
        .notification-item.unread { background-color: #f0f7ff; }
        .notification-item p { margin: 0 0 0.5rem 0; font-size: 0.9rem; line-height: 1.5; }
        .notification-item .subject { color: #555; font-weight: 500; }
        .notification-item.unread .subject { font-weight: 700; color: #333;}
        .notification-item .message-preview { color: #333; font-weight: normal; }
        .notification-item .date { font-size: 0.75rem; color: #888; text-align: right; font-weight: normal; margin-top: 0.5rem; display: block; }
        .no-notifications { padding: 2rem; text-align: center; color: #888; }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="images/logo.png.png" alt="ONE IT Logo">
                    <h2>ONE IT</h2>
                </a>
            </div>
        <form action="index.php" method="get" class="search-form">
    <h3>ค้นหาสินค้า</h3>
    <input type="text" name="search" placeholder="ค้นหาสินค้าที่คุณต้องการ..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit">ค้นหา</button>
</form>
            <div class="header-actions">
                <span class="action-button chatbot-toggler" title="สอบถามผู้ช่วยออนไลน์">
                    <span class="icon">💬</span><span>สอบถาม</span>
                </span>

                <a href="cart.php" class="action-button">
                    <span class="icon">🛒</span><span>ตะกร้า</span>
                    <?php $cart_count = 0; if (!empty($_SESSION['cart'])) { foreach ($_SESSION['cart'] as $item) { $cart_count += $item['quantity']; } } ?>
                    <?php if ($cart_count > 0): ?><span class="cart-badge"><?= $cart_count ?></span><?php endif; ?>
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="action-button notification-trigger">
                        <span class="icon">🔔</span><span>แจ้งเตือน</span>
                        <?php if ($unread_count > 0): ?>
                            <span class="cart-badge"><?= $unread_count ?></span>
                        <?php endif; ?>

                        <div class="notification-dropdown">
                            <div class="notification-header">การแจ้งเตือน</div>
                            <div class="notification-list">
                                <?php if (!empty($unread_notifications)): ?>
                                    <?php foreach ($unread_notifications as $notif): ?>
                                        <a href="view_notification.php?id=<?= $notif['id'] ?>" class="notification-item <?= $notif['is_read'] == 0 ? 'unread' : '' ?>">
                                            <p class="subject">ตอบกลับเรื่อง: <?= htmlspecialchars($notif['original_subject']) ?></p>
                                            <p class="message-preview">
                                                <?= mb_substr(htmlspecialchars($notif['reply_message']), 0, 50) ?>...
                                            </p>
                                            <span class="date"><?= date('d M Y, H:i', strtotime($notif['reply_date'])) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="no-notifications">ยังไม่มีการแจ้งเตือน</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <a href="account.php" class="action-button">👤 บัญชีของฉัน</a>
                    <a href="logout.php" class="action-button">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="login.php" class="action-button">เข้าสู่ระบบ</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <div class="nav-bar">
        <div class="container">
            <div class="nav-links">
                <a href="index.php">หน้าแรก</a><a href="phones.php">โทรศัพท์มือถือ</a><a href="accessories.php">อุปกรณ์เสริม</a>
                <a href="service.php">บริการของเรา</a><a href="promotions.php">โปรโมชั่น</a><a href="coupons.php">คูปองส่วนลด</a>
                <a href="contact.php">ติดต่อเรา</a>
            </div>
        </div>
    </div>

    <div class="chatbot-overlay"></div>
    <div class="chatbot-window">
        <div class="chat-header">
            <div class="header-title">
                <img src="images/logo.png.png" alt="Logo">
                <h3>ONE IT Assistant</h3>
            </div>
            <span class="chat-close-btn">×</span>
        </div>
        <div class="chat-log">
            <div class="message bot-message">สวัสดีครับ 😊 มีอะไรให้ช่วยเหลือไหมครับ?</div>
        </div>
        <form class="chat-input" id="chatbot-form">
            <input type="text" id="chatbot-input" placeholder="พิมพ์ข้อความ..." required autocomplete="off">
            <button type="submit">➤</button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // (ส่วน JavaScript เดิมทั้งหมด ไม่ต้องแก้ไข)
        const chatbotToggler = document.querySelector('.chatbot-toggler');
        const chatbotOverlay = document.querySelector('.chatbot-overlay');
        const chatbotCloseBtn = document.querySelector('.chat-close-btn');
        const body = document.body;
        function toggleChatbot() { body.classList.toggle('chatbot-active'); }
        if (chatbotToggler) chatbotToggler.addEventListener('click', toggleChatbot);
        if (chatbotOverlay) chatbotOverlay.addEventListener('click', toggleChatbot);
        if (chatbotCloseBtn) chatbotCloseBtn.addEventListener('click', toggleChatbot);
        const chatbotForm = document.getElementById('chatbot-form');
        const chatLog = document.querySelector('.chat-log');
        const chatbotInput = document.getElementById('chatbot-input');
        if(chatbotForm){
            chatbotForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const userMessage = chatbotInput.value.trim();
                if (userMessage === '') return;
                appendMessage(userMessage, 'user-message');
                chatbotInput.value = '';
                const typingIndicator = appendMessage('กำลังพิมพ์...', 'bot-message');
                fetch('chatbot_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'message=' + encodeURIComponent(userMessage)
                })
                .then(response => response.json())
                .then(data => {
                    typingIndicator.textContent = data.reply;
                    scrollToBottom();
                })
                .catch(error => {
                    typingIndicator.textContent = 'ขออภัยค่ะ เกิดข้อผิดพลาด';
                    console.error('Chatbot Error:', error);
                });
            });
        }
        function appendMessage(text, className) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message', className);
            messageDiv.textContent = text;
            chatLog.appendChild(messageDiv);
            scrollToBottom();
            return messageDiv;
        }
        function scrollToBottom() {
            chatLog.scrollTop = chatLog.scrollHeight;
        }
    });
    </script>
</body>
</html>