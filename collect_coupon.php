<?php
session_start();

// เริ่มต้นสร้าง "กระเป๋า" เก็บคูปอง ถ้ายังไม่มี
if (!isset($_SESSION['collected_coupons'])) {
    $_SESSION['collected_coupons'] = [];
}

$code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';

if (!empty($code)) {
    // เพิ่มโค้ดคูปองลงใน "กระเป๋า" (ถ้ายังไม่มี)
    if (!in_array($code, $_SESSION['collected_coupons'])) {
        $_SESSION['collected_coupons'][] = $code;
    }
}

// หลังจากเก็บเสร็จ ให้พากลับไปหน้าคูปองเหมือนเดิม
header('Location: coupons.php');
exit();
?>