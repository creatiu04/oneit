<?php
require 'db_connect.php';

// --- 1. ตรวจสอบข้อมูลที่ส่งมาใน URL ---
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    // ถ้าไม่มีข้อมูล id หรือ status ส่งมา ให้กลับไปหน้าหลักของ Admin
    header('Location: orders_admin.php');
    exit();
}

$order_id = (int)$_GET['id'];
$new_status = $_GET['status'];

// --- 2. ตรวจสอบว่าค่าที่ส่งมาถูกต้องและปลอดภัย ---
// สร้างรายการสถานะที่อนุญาตให้อัปเดตได้ เพื่อป้องกันการใส่ค่ามั่ว
$allowed_statuses = ['Processing', 'Shipped', 'Cancelled']; 

if ($order_id <= 0 || !in_array($new_status, $allowed_statuses)) {
    // ถ้าค่า id ไม่ถูกต้อง หรือ status ที่ส่งมาไม่อยู่ในรายการที่อนุญาต
    // ให้กลับไปหน้าหลัก พร้อมแจ้ง Error (ทางเลือก)
    header('Location: orders_admin.php?error=invalid_input');
    exit();
}

// --- 3. เตรียมคำสั่ง SQL เพื่ออัปเดตสถานะของออเดอร์ ---
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $new_status, $order_id);

// --- 4. สั่งรันคำสั่ง SQL และพากลับไปหน้าเดิม ---
if ($stmt->execute()) {
    // หากอัปเดตสำเร็จ ให้พากลับไปที่หน้ารายการออเดอร์
    // สามารถเพิ่มพารามิเตอร์ success เพื่อแสดงข้อความ "อัปเดตสำเร็จ" ได้ในอนาคต
    header('Location: orders_admin.php?update=success');
} else {
    // หากเกิดข้อผิดพลาดในการอัปเดต
    header('Location: orders_admin.php?error=db_error');
}

$stmt->close();
$conn->close();
exit();
?>