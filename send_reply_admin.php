<?php
session_start(); // หากต้องการใช้ข้อมูลแอดมินที่ล็อกอินอยู่
require 'db_connect.php';

// ตรวจสอบว่าเป็น Method POST และมีข้อมูลครบถ้วนหรือไม่
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['reply_message']) || empty($_POST['user_id'])) {
    // ถ้าข้อมูลไม่ถูกต้อง ให้กลับไปหน้าหลักของแอดมิน
    header('Location: orders_admin.php');
    exit();
}

// รับข้อมูลจากฟอร์ม
$user_id = (int)$_POST['user_id'];
$original_subject = $_POST['original_subject'];
$reply_message = $_POST['reply_message'];
$message_id = (int)$_POST['message_id']; // ID ของข้อความเดิมเพื่อ redirect กลับ

// (ทางเลือก) ดึงชื่อแอดมินที่ล็อกอินอยู่มาใช้
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';

// เตรียมคำสั่ง SQL เพื่อบันทึกข้อมูลลงตาราง contact_replies
$stmt = $conn->prepare(
    "INSERT INTO contact_replies (user_id, admin_name, reply_message, original_subject) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("isss", $user_id, $admin_name, $reply_message, $original_subject);

// Execute และตรวจสอบผลลัพธ์
if ($stmt->execute()) {
    // หากบันทึกสำเร็จ ให้ redirect กลับไปหน้าอ่านข้อความเดิม พร้อมแสดงสถานะความสำเร็จ
    header('Location: view_message_admin.php?id=' . $message_id . '&status=reply_success');
} else {
    // หากเกิดข้อผิดพลาด
    die("เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $conn->error);
}

exit();
?>