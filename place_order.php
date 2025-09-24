<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db_connect.php';

// --- 1. ตรวจสอบเงื่อนไขพื้นฐาน ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id']) || empty($_SESSION['cart']) || !isset($_POST['address_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$address_id = (int)$_POST['address_id'];
$payment_method = $_POST['payment_method'] ?? 'cod';

// --- 2. ดึงข้อมูลที่อยู่ที่ลูกค้าเลือก ---
$addr_stmt = $conn->prepare("SELECT * FROM addresses WHERE id = ? AND user_id = ?");
$addr_stmt->bind_param("ii", $address_id, $user_id);
$addr_stmt->execute();
$address_result = $addr_stmt->get_result();
if ($address_result->num_rows === 0) {
    die("เกิดข้อผิดพลาด: ไม่พบที่อยู่สำหรับจัดส่งที่เลือก");
}
$address = $address_result->fetch_assoc();

// --- 3. จัดรูปแบบที่อยู่ ---
$shipping_address_text = "ผู้รับ: " . $address['full_name'] . "\n" .
                         "ที่อยู่: " . $address['address_line'] . "\n" .
                         "โทร: " . $address['phone'];

// --- 4. คำนวณยอดรวม ---
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// --- 5. เริ่ม Transaction ---
$conn->begin_transaction();

try {
    // 5.1 บันทึกลง 'orders'
    $order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
    $order_stmt->bind_param("idss", $user_id, $total_amount, $shipping_address_text, $payment_method);
    $order_stmt->execute();
    $order_id = $conn->insert_id;

    // 5.2 ✨ บันทึกลง 'order_items' (เวอร์ชันแก้ไขที่รองรับอุปกรณ์เสริม) ✨
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $cart_key => $item) {
        $product_id = null;
        
        // ตรรกะสำหรับแยกแยะระหว่างสินค้าหลักและอุปกรณ์เสริม
        if (strpos($cart_key, 'acc-') === 0) {
            // นี่คืออุปกรณ์เสริม
            $product_id = (int)str_replace('acc-', '', $cart_key);
        } else {
            // นี่คือสินค้าหลัก (โทรศัพท์)
            $product_id = $item['id'];
        }

        if ($product_id) { // ตรวจสอบว่ามี ID จริงๆ
            $product_name = $item['name'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $item_stmt->bind_param("iisid", $order_id, $product_id, $product_name, $quantity, $price);
            $item_stmt->execute();
        }
    }

    $conn->commit();
    
    unset($_SESSION['cart']);
    unset($_SESSION['applied_coupon']);
    
    header('Location: account.php?status=order_success#order-history');
    exit();

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    // แสดง Error สำหรับนักพัฒนา
    error_log("Order placement failed: " . $exception->getMessage());
    // แสดงข้อความสำหรับผู้ใช้
    die("ขออภัย เกิดข้อผิดพลาดร้ายแรงในการบันทึกข้อมูลคำสั่งซื้อ กรุณาติดต่อผู้ดูแลระบบ");
}
?>