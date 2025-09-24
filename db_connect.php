<?php
$servername = "localhost"; // หรือ IP ของเซิร์ฟเวอร์ฐานข้อมูล
$username = "root";       // ชื่อผู้ใช้ของฐานข้อมูล (เปลี่ยนตามของคุณ)
$password = "";           // รหัสผ่านของฐานข้อมูล (เปลี่ยนตามของคุณ)
$dbname = "mini-pro";     // ชื่อฐานข้อมูลที่คุณสร้างไว้

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่า character set เป็น utf8mb4 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>