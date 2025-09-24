<?php
// เพิ่ม 3 บรรทัดนี้เพื่อเปิดการแสดง Error (ถ้ามี)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db_connect.php';

// ส่วนสำหรับการกรอง (Filter)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'ทั้งหมด';
$sql = "SELECT * FROM contact_messages";
if ($filter == 'ยังไม่อ่าน') {
    $sql .= " WHERE is_read = 0";
}
$sql .= " ORDER BY received_at DESC";
$result = $conn->query($sql);

// ดึงข้อมูลสำหรับ Admin Header Bar (Badge)
$stmt_unread_msg = $conn->prepare("SELECT COUNT(id) AS unread_messages FROM contact_messages WHERE is_read = 0");
$stmt_unread_msg->execute();
$unread_msg_result = $stmt_unread_msg->get_result()->fetch_assoc();
$unread_messages = $unread_msg_result['unread_messages'] ?? 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - จัดการข้อความ</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        
        /* Admin Header Bar CSS */
        .admin-header { background-color: #343a40; color: #fff; padding: 1rem 0; margin-bottom: 2rem; }
        .admin-nav { display: flex; justify-content: center; align-items: center; gap: 2rem; max-width: 1400px; margin: 0 auto; padding: 0 2rem; }
        .admin-nav a { color: #fff; text-decoration: none; font-size: 1.1rem; font-weight: 500; padding: 0.5rem 1rem; border-radius: 5px; transition: background-color 0.3s; position: relative; }
        .admin-nav a:hover, .admin-nav a.active { background-color: #495057; }
        .badge { position: absolute; top: -5px; right: -8px; background-color: #dc3545; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; font-weight: bold; }

        /* Inbox Layout */
        .inbox-container {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .inbox-header {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
        }
        .inbox-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }
        .filter-nav {
            margin-top: 1rem;
            display: flex;
            gap: 0.5rem;
        }
        .filter-nav a {
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            color: #555;
            background-color: #f0f0f0;
        }
        .filter-nav a.active {
            background-color: #007bff;
            color: #fff;
        }

        /* Message List */
        .message-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
            max-height: 70vh;
            overflow-y: auto;
        }
        .message-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .message-item:hover {
            background-color: #f9f9f9;
        }
        .message-item.unread .sender, .message-item.unread .subject {
            font-weight: 700;
        }
        .message-details {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-grow: 1;
        }
        .sender {
            width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .subject-preview {
            flex-grow: 1;
        }
        .subject {
            color: #222;
        }
        .preview {
            color: #777;
            font-size: 0.9rem;
            margin-left: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .message-meta {
            text-align: right;
            min-width: 200px;
        }
        .timestamp {
            font-size: 0.9rem;
            color: #888;
        }
        .actions a {
            margin-left: 1rem;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="admin-header">
    <nav class="admin-nav">
        <a href="orders_admin.php">Dashboard & Orders</a>
        <a href="messages_admin.php" class="active">
            จัดการข้อความ
            <?php if ($unread_messages > 0): ?>
                <span class="badge"><?= $unread_messages ?></span>
            <?php endif; ?>
        </a>
        <a href="products_admin.php">จัดการสินค้า</a>
        <a href="index.php" target="_blank">ดูหน้าเว็บ</a>
    </nav>
</div>

<div class="container">
    <div class="inbox-container">
        <div class="inbox-header">
            <h1>กล่องข้อความ</h1>
            <div class="filter-nav">
                <a href="?filter=ทั้งหมด" class="<?= $filter == 'ทั้งหมด' ? 'active' : '' ?>">ทั้งหมด</a>
                <a href="?filter=ยังไม่อ่าน" class="<?= $filter == 'ยังไม่อ่าน' ? 'active' : '' ?>">ยังไม่อ่าน</a>
            </div>
        </div>
        
        <ul class="message-list">
            <?php if ($result->num_rows > 0): ?>
                <?php while($msg = $result->fetch_assoc()): ?>
                    <li class="message-item <?= $msg['is_read'] == 0 ? 'unread' : '' ?>" onclick="window.location.href='view_message_admin.php?id=<?= $msg['id'] ?>';">
                        <div class="message-details">
                            <div class="sender"><?= htmlspecialchars($msg['name']) ?></div>
                            <div class="subject-preview">
                                <span class="subject"><?= htmlspecialchars($msg['subject']) ?></span>
                                <span class="preview">- <?= htmlspecialchars(substr($msg['message'], 0, 50)) . '...' ?></span>
                            </div>
                        </div>
                        <div class="message-meta">
                            <span class="timestamp"><?= date('d M Y, H:i', strtotime($msg['received_at'])) ?></span>
                            <div class="actions">
                                <a href="delete_message.php?id=<?= $msg['id'] ?>" onclick="event.stopPropagation(); return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบข้อความนี้?')" title="ลบข้อความ">🗑️</a>
                            </div>
                        </div>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li style="text-align:center; padding: 2rem;">ไม่พบข้อความในหมวดหมู่นี้</li>
            <?php endif; ?>
        </ul>
    </div>
</div>

</body>
</html>