<?php
session_start();
require 'db_connect.php';

// ตรวจสอบว่าเป็น POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // รับข้อมูลจากฟอร์ม
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // ✨ ส่วนสำคัญ: ตรวจสอบว่าลูกค้าล็อกอินอยู่หรือไม่ ✨
    // ถ้าล็อกอินอยู่ ให้ใช้ user_id จาก session
    // ถ้าไม่ได้ล็อกอิน (เป็น Guest) ให้ค่าเป็น NULL
    $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    // เตรียมคำสั่ง SQL สำหรับบันทึกข้อมูล
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, user_id, subject, message) VALUES (?, ?, ?, ?, ?)");
    // ผูกค่าตัวแปร (i = integer, s = string)
    $stmt->bind_param("ssiss", $name, $email, $user_id, $subject, $message);

    // Execute และส่งกลับไปหน้า contact พร้อมสถานะสำเร็จ
    if ($stmt->execute()) {
        header('Location: contact.php?status=success');
    } else {
        // หากเกิดข้อผิดพลาด (สามารถสร้างหน้า error สวยๆ ได้ในอนาคต)
        die('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
    }
    exit();
} else {
    // ถ้าไม่ใช่ POST request ให้กลับไปหน้าแรก
    header('Location: index.php');
    exit();
}
?>