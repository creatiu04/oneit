<?php
session_start();
require 'db_connect.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if ($order_id === 0) {
    header('Location: index.php');
    exit();
}

// ดึงข้อมูลออเดอร์
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// ดึงข้อมูลรายการสินค้าในออเดอร์
$stmt_items = $conn->prepare("SELECT p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);

// ล้างตะกร้าสินค้า
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบเสร็จรับเงิน</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .container { max-width: 800px; margin: 2rem auto; padding: 2rem; background: #fff; border: 1px solid #ddd; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 1rem; margin-bottom: 2rem; }
        .details, .items { margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .5rem; border-bottom: 1px solid #eee; }
        .total { text-align: right; font-weight: bold; font-size: 1.2rem; }
        .footer { text-align: center; margin-top: 2rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>ขอบคุณสำหรับคำสั่งซื้อ</h1>
        <p>หมายเลขคำสั่งซื้อ: #<?= htmlspecialchars($order['id']) ?></p>
    </div>
    <div class="details">
        <h3>ข้อมูลการจัดส่ง</h3>
        <p><strong>ชื่อ:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
           <strong>ที่อยู่:</strong> <?= nl2br(htmlspecialchars($order['customer_address'])) ?><br>
           <strong>เบอร์โทรศัพท์:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
        <p><strong>วิธีชำระเงิน:</strong> <?= htmlspecialchars($order['payment_method'] === 'cod' ? 'เก็บเงินปลายทาง' : 'ชำระผ่าน QR Code') ?></p>
    </div>
    <div class="items">
        <h3>รายการสินค้า</h3>
        <table>
            <thead>
                <tr>
                    <th>สินค้า</th>
                    <th>จำนวน</th>
                    <th>ราคา/หน่วย</th>
                    <th>ราคารวม</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>฿<?= number_format($item['price'], 2) ?></td>
                    <td>฿<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="3">ยอดรวมสุทธิ</td>
                    <td>฿<?= number_format($order['total_amount'], 2) ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="footer">
        <a href="index.php">กลับสู่หน้าหลัก</a>
    </div>
</div>
</body>
</html>