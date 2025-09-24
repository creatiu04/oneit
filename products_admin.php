<?php
// เปิดการแสดง Error (ถ้ามี)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db_connect.php';

// ส่วนประมวลผลฟอร์ม "เพิ่มสินค้าใหม่"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    // รับข้อมูลจากฟอร์ม (ยกเว้นราคา)
    $name = $_POST['name'];
    $brand = strtoupper($_POST['brand']);
    $description = $_POST['description'];
    $specs = $_POST['specs'];
    $camera_details = $_POST['camera_details'];
    $battery_details = $_POST['battery_details'];
    $colors = $_POST['colors'];

    // การจัดการไฟล์อัปโหลด
    $target_dir = "images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $image_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . uniqid() . '.' . $image_extension;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // เพิ่มข้อมูลลงในตาราง products (ไม่มีราคา)
        $sql = "INSERT INTO products (name, brand, description, specs, camera_details, battery_details, colors, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $name, $brand, $description, $specs, $camera_details, $battery_details, $colors, $target_file);
        
        if ($stmt->execute()) {
            // หลังจากเพิ่มสินค้าหลักแล้ว ให้ redirect ไปที่หน้าเดิม
            header("Location: products_admin.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ";
    }
}

// 🎨 แก้ไข SQL: ดึงราคาเริ่มต้นจากตาราง variants
$products_result = $conn->query("
    SELECT p.*, MIN(v.price) as start_price, MIN(v.promo_price) as start_promo_price
    FROM products p
    LEFT JOIN product_variants v ON p.id = v.product_id
    GROUP BY p.id
    ORDER BY p.id DESC
");

// ดึงข้อมูลข้อความใหม่
$stmt_unread_msg = $conn->prepare("SELECT COUNT(id) AS unread_messages FROM contact_messages WHERE is_read = 0");
$stmt_unread_msg->execute();
$unread_msg_result = $stmt_unread_msg->get_result()->fetch_assoc();
$unread_messages = $unread_msg_result['unread_messages'] ?? 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - จัดการสินค้า</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* CSS เดิมทั้งหมดของคุณ ไม่มีการเปลี่ยนแปลง */
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        .admin-header { background-color: #343a40; color: #fff; padding: 1rem 0; margin-bottom: 2rem; }
        .admin-nav { display: flex; justify-content: center; align-items: center; gap: 2rem; max-width: 1400px; margin: 0 auto; padding: 0 2rem; }
        .admin-nav a { color: #fff; text-decoration: none; font-size: 1.1rem; font-weight: 500; padding: 0.5rem 1rem; border-radius: 5px; transition: background-color 0.3s; position: relative; }
        .admin-nav a:hover, .admin-nav a.active { background-color: #495057; }
        .badge { position: absolute; top: -5px; right: -8px; background-color: #dc3545; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; font-weight: bold; }
        .main-content { display: grid; grid-template-columns: 2.5fr 1fr; gap: 2rem; align-items: flex-start; }
        .card { background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h1, h2 { color: #333; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        th { background-color: #f9fafb; }
        td img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
        .action-links a { text-decoration: none; margin-right: 1rem; }
        .edit-link { color: #007bff; }
        .delete-link { color: #dc3545; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input[type="text"], input[type="number"], input[type="file"], textarea { width: 100%; padding: .6rem; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-family: 'Kanit', sans-serif; }
        .submit-btn { width: 100%; padding: .8rem; background-color: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 1.1rem; }
    </style>
</head>
<body>

<div class="admin-header">
    <nav class="admin-nav">
        <a href="orders_admin.php">Dashboard & Orders</a>
        <a href="messages_admin.php">
            จัดการข้อความ
            <?php if ($unread_messages > 0): ?>
                <span class="badge"><?= $unread_messages ?></span>
            <?php endif; ?>
        </a>
        <a href="products_admin.php" class="active">จัดการสินค้า</a>
        <a href="index.php" target="_blank">ดูหน้าเว็บ</a>
    </nav>
</div>

<div class="container">
    <h1>จัดการสินค้า</h1>
    <div class="main-content">
        <div class="card">
            <h2>รายการสินค้าทั้งหมด</h2>
            <table>
                <thead>
                    <tr>
                        <th>รูป</th>
                        <th>ชื่อสินค้า</th>
                        <th>แบรนด์</th>
                        <th>ราคาเริ่มต้น</th> <th>โปรโมชั่นเริ่มต้น</th> <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $products_result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><strong><?= htmlspecialchars($product['brand']) ?></strong></td>
                        
                        <td><?= !empty($product['start_price']) ? number_format($product['start_price']) : 'N/A' ?></td>
                        <td><?= !empty($product['start_promo_price']) ? number_format($product['start_promo_price']) : '-' ?></td>
                        
                        <td class="action-links">
                            <a href="edit_product.php?id=<?= $product['id'] ?>" class="edit-link">แก้ไข</a>
                            <a href="delete_product.php?id=<?= $product['id'] ?>" class="delete-link" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?')">ลบ</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>เพิ่มสินค้าใหม่</h2>
            <form action="products_admin.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>ชื่อสินค้า</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>แบรนด์ (เช่น IPHONE, SAMSUNG)</label>
                    <input type="text" name="brand" required>
                </div>
                <div class="form-group">
                    <label>คำอธิบายสินค้า</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>สเปค (คั่นด้วยลูกน้ำ ,)</label>
                    <input type="text" name="specs" placeholder="ชิป: A19, จอ: 6.9 นิ้ว, RAM: 12GB">
                </div>
                <div class="form-group">
                    <label>รายละเอียดกล้อง</label>
                    <textarea name="camera_details" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>รายละเอียดแบตเตอรี่</label>
                    <textarea name="battery_details" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>ตัวเลือกสี (คั่นด้วยลูกน้ำ ,)</label>
                    <input type="text" name="colors" placeholder="Blue,Green,Black">
                </div>
                <div class="form-group">
                    <label>รูปภาพสินค้า</label>
                    <input type="file" name="image" required>
                </div>
                <p style="font-size: 0.9rem; color: #888;">หมายเหตุ: ราคาและสต็อกของแต่ละความจุ จะถูกเพิ่มในหน้า "แก้ไขสินค้า" หลังจากเพิ่มสินค้าหลักแล้ว</p>
                <button type="submit" name="add_product" class="submit-btn">เพิ่มสินค้า</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>