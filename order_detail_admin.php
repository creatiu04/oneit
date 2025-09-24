<?php
require 'db_connect.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id === 0) {
    header('Location: orders_admin.php');
    exit();
}

// 1. ดึงข้อมูลออเดอร์
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("ไม่พบคำสั่งซื้อนี้");
}

// 2. ✨ แก้ไข: ดึงข้อมูลรายการสินค้าในออเดอร์โดยตรงจากตาราง order_items ✨
// (วิธีนี้ถูกต้องและรองรับทั้งมือถือและอุปกรณ์เสริม)
$stmt_items = $conn->prepare("SELECT product_name, quantity, price FROM order_items WHERE order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items = $stmt_items->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; margin:0; padding: 2rem; }
        .container { max-width: 900px; margin: 0 auto; }
        .card { background: #fff; padding: 2.5rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: 0 4px 25px rgba(0,0,0,0.07); }
        h1, h2, h3 { margin-top: 0; color: #333; }
        .back-link { display: inline-block; margin-bottom: 1.5rem; text-decoration: none; color: #555; font-weight: 500;}
        
        .order-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .info-box p { margin: 0.5rem 0; line-height: 1.7; }
        
        /* ตารางรายการสินค้า */
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f9fafb; font-weight: 600; }
        td.price, th.price { text-align: right; }
        .total-row { font-weight: bold; font-size: 1.1rem; }
        .total-row td { border-top: 2px solid #333; }
        
        .action-box { text-align: center; border-top: 1px solid #eee; margin-top: 2rem; padding-top: 2rem; }
        .action-box p { margin: 0 0 1rem 0; font-size: 1.1rem; }
        .action-button { display: inline-block; padding: 0.8rem 2.5rem; color: #fff; text-decoration: none; border-radius: 8px; font-size: 1rem; font-weight: 500; transition: background-color 0.2s; }
        .btn-process { background-color: #fd7e14; }
        .btn-ship { background-color: #17a2b8; }
        .status-completed { font-size: 1.2rem; font-weight: 500; color: #28a745; }
    </style>
</head>
<body>
<div class="container">
    <a href="orders_admin.php" class="back-link">❮ กลับไปหน้ารายการ</a>
    <h1>รายละเอียดคำสั่งซื้อ #<?= sprintf('ORDER%05d', $order_id) ?></h1>

    <div class="card">
        <div class="order-grid">
            <div class="info-box">
                <h3>ข้อมูลลูกค้าและที่อยู่จัดส่ง</h3>
                <p><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
            </div>
            <div class="info-box">
                <h3>ข้อมูลคำสั่งซื้อ</h3>
                <p><strong>วันที่สั่งซื้อ:</strong> <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></p>
                <p><strong>สถานะปัจจุบัน:</strong> <?= htmlspecialchars($order['status']) ?></p>
                <p><strong>ช่องทางชำระเงิน:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3>รายการสินค้า</h3>
        <table>
            <thead>
                <tr>
                    <th>สินค้า</th>
                    <th>จำนวน</th>
                    <th class="price">ราคาต่อชิ้น</th>
                    <th class="price">ราคารวม</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td class="price">฿<?= number_format($item['price'], 2) ?></td>
                    <td class="price">฿<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="price">ยอดรวมสุทธิ</td>
                    <td class="price">฿<?= number_format($order['total_amount'], 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="action-box">
            <?php if ($order['status'] == 'Pending'): ?>
                <p>คำสั่งซื้อใหม่! ยืนยันและดำเนินการแพ็คสินค้า</p>
                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=Processing" class="action-button btn-process">ยืนยันและแพ็คสินค้า</a>
            <?php elseif ($order['status'] == 'Processing'): ?>
                <p>สินค้าพร้อมแล้ว! ยืนยันการจัดส่ง</p>
                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=Shipped" class="action-button btn-ship">ยืนยันการจัดส่ง</a>
            <?php elseif ($order['status'] == 'Shipped'): ?>
                <p class="status-completed">✓ คำสั่งซื้อนี้จัดส่งเรียบร้อยแล้ว</p>
            <?php else: ?>
                 <p>สถานะ: <?= htmlspecialchars($order['status']) ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>