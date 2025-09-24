<?php
require 'db_connect.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0) {
    // 1. ดึง URL รูปภาพเก่าเพื่อลบไฟล์ออกจากเซิร์ฟเวอร์
    $stmt_select = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $product_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result()->fetch_assoc();
    if ($result && file_exists($result['image_url'])) {
        unlink($result['image_url']); // ลบไฟล์รูปภาพ
    }

    // 2. ลบข้อมูลสินค้าออกจากฐานข้อมูล
    $stmt_delete = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt_delete->bind_param("i", $product_id);
    $stmt_delete->execute();
}

// 3. กลับไปที่หน้ารายการสินค้า
header('Location: products_admin.php');
exit();