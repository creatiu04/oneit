<?php
session_start();
require 'db_connect.php';

$code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';
$_SESSION['coupon_message'] = ''; // ล้างข้อความเก่า

if (!empty($code)) {
    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND expiry_date >= CURDATE() AND times_used < usage_limit");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($coupon = $result->fetch_assoc()) {
        // คำนวณราคารวมในตะกร้า
        $total = 0;
        foreach ($_SESSION['cart'] as $product) {
            $total += $product['price'] * $product['quantity'];
        }

        if ($total >= $coupon['min_purchase']) {
            // เก็บโค้ดคูปองที่ใช้ได้ลง session
            $_SESSION['applied_coupon'] = $coupon;
            $_SESSION['coupon_message'] = "✓ ใช้คูปอง '{$coupon['code']}' สำเร็จ!";
        } else {
            $_SESSION['coupon_message'] = "✕ ยอดซื้อขั้นต่ำไม่ถึง ฿" . number_format($coupon['min_purchase']);
        }
    } else {
        $_SESSION['coupon_message'] = "✕ ไม่พบคูปองนี้ หรือคูปองหมดอายุ/ถูกใช้หมดแล้ว";
    }
} else {
    // สำหรับการลบคูปอง
    unset($_SESSION['applied_coupon']);
    $_SESSION['coupon_message'] = "✓ ยกเลิกการใช้คูปองแล้ว";
}

header('Location: cart.php');
exit();