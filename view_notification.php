<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db_connect.php';

// --- 1. ตรวจสอบเงื่อนไขและความปลอดภัย ---

// A. ต้อง Login ก่อนถึงจะดูได้
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$user_id = $_SESSION['user_id'];

// B. ต้องมี ID ของการแจ้งเตือนส่งมาใน URL
$notification_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($notification_id === 0) {
    header('Location: account.php'); // ถ้าไม่มี ID ให้กลับไปหน้าบัญชี
    exit();
}

// --- 2. ดึงข้อมูลการแจ้งเตือน (ต้องเป็นของ User ที่ Login อยู่เท่านั้น) ---
$stmt = $conn->prepare("SELECT * FROM contact_replies WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $notification_id, $user_id);
$stmt->execute();
$notification = $stmt->get_result()->fetch_assoc();

// C. ถ้าไม่พบการแจ้งเตือน (อาจจะ ID ผิด หรือไม่ใช่ของ User คนนี้) ให้กลับไปหน้าบัญชี
if (!$notification) {
    header('Location: account.php');
    exit();
}

// --- 3. อัปเดตสถานะเป็น "อ่านแล้ว" (is_read = 1) ---
// ทำให้ตัวเลขสีแดงบนไอคอนกระดิ่งลดลง
$update_stmt = $conn->prepare("UPDATE contact_replies SET is_read = 1 WHERE id = ?");
$update_stmt->bind_param("i", $notification_id);
$update_stmt->execute();


// --- 4. เรียกใช้ Header (ต้องทำหลังสุด เพื่อให้ค่า unread_count ใน header อัปเดตทันที) ---
require 'header.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>อ่านการแจ้งเตือน</title>
    <style>
        body {
            background-color: #f4f7fc;
        }
        .notification-container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 1rem;
        }
        .notification-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
            padding: 2.5rem;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: #555;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: var(--secondary-color);
        }
        .notification-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .notification-header h1 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--dark-color);
        }
        .notification-meta {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #777;
        }
        .notification-meta span {
            margin-right: 1.5rem;
        }
        .notification-body {
            line-height: 1.8;
            font-size: 1rem;
            color: #333;
        }
    </style>
</head>
<body>

<main class="container notification-container">
    <a href="account.php" class="back-link">❮ กลับไปหน้าบัญชี</a>
    <div class="notification-card">
        <div class="notification-header">
            <h1>ตอบกลับเรื่อง: <?= htmlspecialchars($notification['original_subject']) ?></h1>
            <div class="notification-meta">
                <span><strong>จาก:</strong> ทีมงาน ONE IT</span>
                <span><strong>วันที่:</strong> <?= date('d M Y, H:i', strtotime($notification['reply_date'])) ?> น.</span>
            </div>
        </div>
        <div class="notification-body">
            <p>
                <?= nl2br(htmlspecialchars($notification['reply_message'])) ?>
            </p>
        </div>
    </div>
</main>

<?php require 'footer.php'; ?>
</body>
</html>