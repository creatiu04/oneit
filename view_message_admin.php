<?php
require 'db_connect.php';

$message_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($message_id === 0) {
    header('Location: messages_admin.php');
    exit();
}

// 1. อัปเดตสถานะเป็น "อ่านแล้ว"
$conn->query("UPDATE contact_messages SET is_read = 1 WHERE id = $message_id");

// 2. ดึงข้อมูลข้อความฉบับเต็ม
$stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->bind_param("i", $message_id);
$stmt->execute();
$message = $stmt->get_result()->fetch_assoc();

if (!$message) {
    header('Location: messages_admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>อ่านและตอบกลับข้อความ</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; padding: 2rem; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: #fff; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 25px rgba(0,0,0,0.07); margin-top: 1.5rem; }
        .back-link { color: #555; text-decoration: none; font-weight: 500; margin-bottom: 1rem; display: inline-block; }
        .message-header h2 { margin: 0 0 1rem 0; font-size: 1.8rem; }
        .message-meta p { margin: 0.25rem 0; color: #666; font-size: 0.9rem; }
        .message-body { line-height: 1.8; margin-top: 2rem; padding: 1.5rem; background-color: #f8f9fa; border-radius: 8px; }
        .reply-section { border-top: 1px solid #eee; margin-top: 2.5rem; padding-top: 2.5rem; }
        .reply-section h3 { margin: 0 0 1.5rem 0; font-size: 1.4rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group textarea { width: 100%; padding: 1rem; border: 1px solid #ccc; border-radius: 8px; font-family: 'Kanit', sans-serif; box-sizing: border-box; resize: vertical; min-height: 150px; }
        .submit-btn { display: inline-block; width: 100%; padding: 1rem; background-color: #28a745; color: #fff; border: none; border-radius: 8px; font-size: 1.1rem; cursor: pointer; }
        .guest-message-notice { padding: 1.5rem; background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; border-radius: 8px; text-align: center; }
        .success-banner { padding: 1rem; background-color: #d1e7dd; color: #0f5132; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <a href="messages_admin.php" class="back-link">❮ กลับไปกล่องข้อความ</a>
    
    <?php if(isset($_GET['status']) && $_GET['status'] == 'reply_success'): ?>
        <div class="success-banner">✓ ส่งข้อความตอบกลับเรียบร้อยแล้ว!</div>
    <?php endif; ?>

    <div class="card">
        <div class="message-header">
            <h2><?= htmlspecialchars($message['subject']) ?></h2>
            <div class="message-meta">
                <p><strong>จาก:</strong> <?= htmlspecialchars($message['name']) ?> 
                   <?= ($message['user_id']) ? '<span style="color:green; font-weight:bold;">(สมาชิก)</span>' : '<span style="color:gray;">(ผู้เยี่ยมชม)</span>' ?>
                </p>
                <p><strong>อีเมล:</strong> <?= htmlspecialchars($message['email']) ?></p>
                <p><strong>วันที่ได้รับ:</strong> <?= date('d/m/Y H:i', strtotime($message['received_at'])) ?></p>
            </div>
        </div>
        <div class="message-body">
            <?= nl2br(htmlspecialchars($message['message'])) ?>
        </div>

        <div class="reply-section">
            <?php if (!empty($message['user_id']) && $message['user_id'] > 0): ?>
                <h3>ตอบกลับข้อความนี้</h3>
                <form action="send_reply_admin.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($message['user_id']) ?>">
                    <input type="hidden" name="original_subject" value="<?= htmlspecialchars($message['subject']) ?>">
                    <input type="hidden" name="message_id" value="<?= $message_id ?>">
                    <div class="form-group">
                        <textarea name="reply_message" required placeholder="พิมพ์ข้อความตอบกลับที่นี่..."></textarea>
                    </div>
                    <button type="submit" class="submit-btn">ส่งการแจ้งเตือนถึงลูกค้า</button>
                </form>
            <?php else: ?>
                <div class="guest-message-notice">
                    <strong>ข้อความจากผู้เยี่ยมชม (Guest)</strong><br>
                    ไม่สามารถส่งการแจ้งเตือนผ่านระบบได้ กรุณาตอบกลับผ่านอีเมลโดยตรง
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>