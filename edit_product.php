<?php
require 'db_connect.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    header('Location: products_admin.php');
    exit();
}

// ส่วนประมวลผลฟอร์ม "แก้ไข"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... (โค้ดรับข้อมูลจากฟอร์ม) ...
    $name = $_POST['name'];
    $price = $_POST['price'];
    $promo_price = !empty($_POST['promo_price']) ? $_POST['promo_price'] : NULL;
    $description = $_POST['description'];
    // ... (รับข้อมูล field อื่นๆ ให้ครบ) ...
    $specs = $_POST['specs'];
    $camera_details = $_POST['camera_details'];
    $battery_details = $_POST['battery_details'];
    $colors = $_POST['colors'];
    $storage_options = $_POST['storage_options'];
    
    // เตรียม Query สำหรับอัปเดต
    $sql = "UPDATE products SET name=?, price=?, promo_price=?, description=?, specs=?, camera_details=?, battery_details=?, colors=?, storage_options=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sddssssssi", $name, $price, $promo_price, $description, $specs, $camera_details, $battery_details, $colors, $storage_options, $product_id);
    $stmt->execute();

    // ส่วนอัปเดต-เปลี่ยนรูปภาพ (ถ้ามีการอัปโหลดไฟล์ใหม่)
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        // ... (โค้ดลบรูปเก่าและอัปโหลดรูปใหม่) ...
    }

    header('Location: products_admin.php'); // กลับไปหน้าหลัก
    exit();
}

// ดึงข้อมูลสินค้าปัจจุบันมาแสดงในฟอร์ม
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า</title>
    </head>
<body>
    <div class="container">
        <h1>แก้ไขสินค้า: <?= htmlspecialchars($product['name']) ?></h1>
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>ชื่อสินค้า</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>ราคาปกติ (บาท)</label>
                    <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
                </div>
                 <div class="form-group">
                    <label>ราคาโปรโมชั่น (บาท)</label>
                    <input type="number" name="promo_price" step="0.01" value="<?= htmlspecialchars($product['promo_price'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>คำอธิบายสินค้า</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>สเปค (คั่นด้วยลูกน้ำ ,)</label>
                    <input type="text" name="specs" value="<?= htmlspecialchars($product['specs']) ?>">
                </div>
                <div class="form-group">
                    <label>รายละเอียดกล้อง</label>
                    <textarea name="camera_details" rows="3"><?= htmlspecialchars($product['camera_details']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>รายละเอียดแบตเตอรี่</label>
                    <textarea name="battery_details" rows="3"><?= htmlspecialchars($product['battery_details']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>ตัวเลือกสี (คั่นด้วยลูกน้ำ ,)</label>
                    <input type="text" name="colors" value="<?= htmlspecialchars($product['colors']) ?>">
                </div>
                <div class="form-group">
                    <label>ตัวเลือกความจุ (คั่นด้วยลูกน้ำ ,)</label>
                    <input type="text" name="storage_options" value="<?= htmlspecialchars($product['storage_options']) ?>">
                </div>

                <button type="submit" class="submit-btn">บันทึกการเปลี่ยนแปลง</button>
                <a href="products_admin.php">ยกเลิก</a>
            </form>
        </div>
    </div>
</body>
</html>