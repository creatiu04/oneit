<?php
require 'db_connect.php';

// ส่วนประมวลผลฟอร์ม "เพิ่มคูปองใหม่"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper($_POST['code']); // ทำให้เป็นตัวพิมพ์ใหญ่ทั้งหมด
    $description = $_POST['description'];
    $discount_type = $_POST['discount_type'];
    $discount_value = $_POST['discount_value'];
    $min_purchase = $_POST['min_purchase'];
    $expiry_date = $_POST['expiry_date'];
    $usage_limit = $_POST['usage_limit'];

    $sql = "INSERT INTO coupons (code, description, discount_type, discount_value, min_purchase, expiry_date, usage_limit) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssddsi", $code, $description, $discount_type, $discount_value, $min_purchase, $expiry_date, $usage_limit);
    $stmt->execute();
    header("Location: coupons_admin.php");
    exit();
}

// ดึงข้อมูลคูปองทั้งหมด
$coupons_result = $conn->query("SELECT * FROM coupons ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - จัดการคูปอง</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        .main-content { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: flex-start; }
        .card { background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #dee2e6; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input, select { width: 100%; padding: .6rem; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .submit-btn { width: 100%; padding: .8rem; background-color: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 1.1rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>จัดการคูปองส่วนลด</h1>
        <a href="orders_admin.php">❮ กลับไปหน้า Dashboard</a>
        <div class="main-content" style="margin-top: 1.5rem;">
            <div class="card">
                <h2>คูปองทั้งหมด</h2>
                <table>
                    <thead>
                        <tr><th>โค้ด</th><th>รายละเอียด</th><th>ส่วนลด</th><th>ใช้ไปแล้ว / ทั้งหมด</th><th>วันหมดอายุ</th></tr>
                    </thead>
                    <tbody>
                        <?php while($coupon = $coupons_result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($coupon['code']) ?></strong></td>
                            <td><?= htmlspecialchars($coupon['description']) ?></td>
                            <td><?= $coupon['discount_type'] == 'fixed' ? '฿' . number_format($coupon['discount_value']) : $coupon['discount_value'] . '%' ?></td>
                            <td><?= $coupon['times_used'] ?> / <?= $coupon['usage_limit'] ?></td>
                            <td><?= date('d/m/Y', strtotime($coupon['expiry_date'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="card">
                <h2>สร้างคูปองใหม่</h2>
                <form method="POST">
                    <div class="form-group"><label>โค้ดส่วนลด</label><input type="text" name="code" required></div>
                    <div class="form-group"><label>คำอธิบาย</label><input type="text" name="description" required></div>
                    <div class="form-group"><label>ประเภทส่วนลด</label>
                        <select name="discount_type">
                            <option value="fixed">ลดเป็นบาท (Fixed)</option>
                            <option value="percentage">ลดเป็นเปอร์เซ็นต์ (%)</option>
                        </select>
                    </div>
                    <div class="form-group"><label>มูลค่าส่วนลด</label><input type="number" name="discount_value" step="0.01" required></div>
                    <div class="form-group"><label>ยอดซื้อขั้นต่ำ</label><input type="number" name="min_purchase" step="0.01" required value="0"></div>
                    <div class="form-group"><label>วันหมดอายุ</label><input type="date" name="expiry_date" required></div>
                    <div class="form-group"><label>จำนวนสิทธิ์ทั้งหมด</label><input type="number" name="usage_limit" required></div>
                    <button type="submit" class="submit-btn">สร้างคูปอง</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>