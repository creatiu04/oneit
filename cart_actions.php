<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

if ($action === 'add') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $type = isset($_GET['type']) ? $_GET['type'] : 'product';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    if ($id > 0) {
        if ($type === 'accessory') {
            // ส่วนของ Accessory (ทำงานถูกต้องแล้ว)
            $stmt = $conn->prepare("SELECT name, price, image_url FROM accessories WHERE id = ?");
            $cart_key = 'acc-' . $id;
            
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
            } else {
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($product = $result->fetch_assoc()) {
                    $_SESSION['cart'][$cart_key] = [
                        'id' => $id, 'name' => $product['name'], 'price' => $product['price'], 
                        'image_url' => $product['image_url'], 'quantity' => $quantity, 
                        'color' => null, 'storage' => null, 'type' => 'accessory'
                    ];
                }
            }
        } else { // type === 'product'
            // ===== 🎨 ส่วนของ Product ที่แก้ไขใหม่ทั้งหมด 🎨 =====
            $color = isset($_POST['color']) ? $_POST['color'] : null;
            $storage = isset($_POST['storage']) ? $_POST['storage'] : null;
            
            // ตรวจสอบว่ามีการเลือกความจุมาหรือไม่
            if (empty($storage)) {
                // หากไม่มีการเลือกความจุ ให้กลับไปหน้าเดิมพร้อมข้อความแจ้งเตือน (ตัวอย่าง)
                header('Location: product_detail.php?id=' . $id . '&error=กรุณาเลือกความจุ');
                exit();
            }

            $cart_key = $id . ($color ? "-".trim($color) : "") . ($storage ? "-".trim($storage) : "");
            
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
            } else {
                // ดึงข้อมูลราคาจากตาราง product_variants ตามความจุที่ลูกค้าเลือก
                $stmt = $conn->prepare("
                    SELECT p.name, p.image_url, p.id, v.price, v.promo_price 
                    FROM products p 
                    JOIN product_variants v ON p.id = v.product_id 
                    WHERE p.id = ? AND v.storage = ?
                ");
                $stmt->bind_param("is", $id, $storage);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($product = $result->fetch_assoc()) {
                    // ใช้ราคาโปรโมชั่น (ถ้ามี) มิฉะนั้นใช้ราคาปกติ
                    $price_to_use = !empty($product['promo_price']) && $product['promo_price'] > 0 ? $product['promo_price'] : $product['price'];
                    
                    $_SESSION['cart'][$cart_key] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $price_to_use, // ใช้ราคาที่ถูกต้องจาก variant
                        'image_url' => $product['image_url'],
                        'quantity' => $quantity,
                        'color' => $color,
                        'storage' => $storage, // บันทึกความจุที่เลือกลงตะกร้า
                        'type' => 'product'
                    ];
                }
            }
        }
    }
}

if ($action === 'remove') {
    $cart_key = $_GET['key'];
    if (isset($_SESSION['cart'][$cart_key])) {
        unset($_SESSION['cart'][$cart_key]);
    }
}

if ($action === 'update') {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $cart_key => $quantity) {
            $quantity = (int)$quantity;
            if (isset($_SESSION['cart'][$cart_key])) {
                if ($quantity > 0) {
                    $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
                } else {
                    unset($_SESSION['cart'][$cart_key]);
                }
            }
        }
    }
}

// หลังจากทำ action เสร็จ ให้กลับไปที่หน้าตะกร้า
header('Location: cart.php');
exit();