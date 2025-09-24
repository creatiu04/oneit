<?php
session_start();
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
// ในชีวิตจริง ควรดึงยอดเงินจาก DB แต่เพื่อความง่าย เราจะใช้ยอดจาก Session ไปก่อน
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product) {
        $total += $product['price'] * $product['quantity'];
    }
}
// สร้างข้อมูลสำหรับ QR Code (จำลอง)
$qr_data = "Order ID: $order_id, Amount: $total THB";
// ใช้ API ภายนอกเพื่อสร้างรูปภาพ QR Code
$qr_image_url = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qr_data);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ชำระเงินผ่าน QR Code</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f8f9fa; }
        .container { text-align: center; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn { display: inline-block; margin-top: 2rem; padding: .8rem 2rem; background-color: #28a745; color: #fff; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>สแกนเพื่อชำระเงิน</h1>
    <p>ยอดชำระ: <strong>฿<?= number_format($total, 2) ?></strong></p>
    <img src="<?= $qr_image_url ?>" alt="QR Code">
    <p>นี่คือ QR Code สำหรับทดสอบเท่านั้น</p>
    <a href="receipt.php?order_id=<?= $order_id ?>" class="btn">ฉันชำระเงินแล้ว</a>
</div>
</body>
</html>