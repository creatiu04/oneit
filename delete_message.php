<?php
require 'db_connect.php';

$message_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($message_id > 0) {
    // ลบข้อความออกจากฐานข้อมูล
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
}

// หลังจากลบเสร็จ ให้กลับไปหน้าจัดการข้อความ
header('Location: messages_admin.php');
exit();