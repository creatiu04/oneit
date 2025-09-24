<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
require 'db_connect.php';
require 'header.php'; // เราจะใช้ CSS variables จาก header.php

$user_id = $_SESSION['user_id'];
// ดึงข้อมูลผู้ใช้ปัจจุบัน
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
// ดึงข้อมูลที่อยู่
$addresses_stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY id DESC"); // เรียงจากใหม่ไปเก่า
$addresses_stmt->bind_param("i", $user_id);
$addresses_stmt->execute();
$addresses = $addresses_stmt->get_result();

// --- ✨ ส่วนที่เพิ่มใหม่: ดึงข้อมูลประวัติการสั่งซื้อ ---
$orders_stmt = $conn->prepare(
    "SELECT o.*, GROUP_CONCAT(oi.product_name, ' x', oi.quantity SEPARATOR '<br>') as items_summary
     FROM orders o
     LEFT JOIN order_items oi ON o.id = oi.order_id
     WHERE o.user_id = ?
     GROUP BY o.id
     ORDER BY o.order_date DESC"
);
$orders_stmt->bind_param("i", $user_id);
$orders_stmt->execute();
$orders = $orders_stmt->get_result();
// --- จบส่วนที่เพิ่มใหม่ ---
?>

<style>
    main.container {
        padding-top: 2rem;
        padding-bottom: 4rem;
    }
    .account-container {
        display: grid;
        grid-template-columns: 280px 1fr; /* Sidebar-Content Layout */
        gap: 2rem;
        align-items: flex-start;
    }

    /* --- Sidebar --- */
    .account-sidebar .card {
        padding: 1rem 0; /* No horizontal padding */
    }
    .profile-summary {
        text-align: center;
        padding: 1rem 1.5rem 1.5rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }
    .profile-summary img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 1rem;
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .profile-summary h4 {
        margin: 0 0 0.25rem 0;
        font-size: 1.2rem;
        color: var(--dark-color);
    }
    .profile-summary p {
        margin: 0;
        color: #777;
        font-size: 0.9rem;
    }
    .account-nav a {
        display: block;
        padding: 1rem 1.5rem;
        text-decoration: none;
        color: var(--text-color);
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
    }
    .account-nav a:hover {
        background-color: #f5f5f5;
        color: var(--secondary-color);
    }
    .account-nav a.active {
        border-left-color: var(--secondary-color);
        color: var(--secondary-color);
        background-color: #f0f7ff;
    }

    /* --- Content --- */
    .card {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    .card h2, .card h3 {
        margin-top: 0;
        color: var(--dark-color);
    }

    /* --- Address List --- */
    .address-list {
        display: grid;
        gap: 1.5rem;
    }
    .address-item {
        border: 1px solid var(--border-color);
        padding: 1.5rem;
        border-radius: 8px;
        position: relative;
        transition: box-shadow 0.3s ease;
    }
    .address-item:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .address-item p {
        margin: 0 0 0.5rem 0;
        line-height: 1.6;
    }
    .address-actions {
        position: absolute;
        top: 1rem;
        right: 1rem;
        display: flex;
        gap: 0.5rem;
    }
    .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        padding: 0.5rem;
        border-radius: 50%;
        background-color: #f0f0f0;
        color: #555;
        width: 36px;
        height: 36px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-icon:hover {
        background-color: var(--secondary-color);
        color: #fff;
    }
    
    /* --- Forms --- */
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 1rem;
        font-family: 'Kanit', sans-serif;
        box-sizing: border-box; /* Important */
    }
    .form-control:focus {
        outline: none;
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
    }
    textarea.form-control {
        resize: vertical;
    }
    .btn {
        padding: 0.8rem 1.8rem;
        font-size: 1rem;
        font-weight: 500;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-primary {
        background-color: var(--secondary-color);
        color: #fff;
    }
    .btn-primary:hover {
        opacity: 0.85;
    }

    /* --- Responsive --- */
    @media (max-width: 992px) {
        .account-container {
            grid-template-columns: 220px 1fr;
        }
    }
    @media (max-width: 768px) {
        .account-container {
            grid-template-columns: 1fr; /* Stack on mobile */
        }
        .account-sidebar {
            order: -1; /* Move sidebar to top on mobile */
        }
    }

    /* --- ✨ CSS ที่เพิ่มใหม่สำหรับประวัติการสั่งซื้อ --- */
    .order-card { border: 1px solid var(--border-color); border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden; transition: box-shadow 0.3s ease; }
    .order-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
    .order-header { background-color: #f8f9fa; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; }
    .order-header span { font-size: 0.9rem; color: #555; }
    .order-body { padding: 1.5rem; }
    .order-items p { margin-top: 0; line-height: 1.7; color: #555; }
    .order-footer { display: flex; justify-content: space-between; align-items: center; margin-top:1rem; }
    .order-total { font-size: 1.2rem; font-weight: bold; color: var(--dark-color); }
    .status-badge { padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 500; color: #fff; text-transform: uppercase; letter-spacing: 0.5px; }
    .status-Shipped { background-color: #198754; }
    .status-Processing { background-color: #ffc107; color: #333; }
    .status-Pending { background-color: #6c757d; }
    .tracking-info { margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px dashed #eee; }
    .tracking-info strong { font-weight: 500; }
    .tracking-info a { color: var(--secondary-color); text-decoration: none; font-weight: 600; background-color: #f0f7ff; padding: 0.3rem 0.8rem; border-radius: 6px; }
    .tracking-info a:hover { text-decoration: underline; background-color: #e0eeff; }
</style>

<main class="container">
    <div class="account-container">
        
        <aside class="account-sidebar">
            <div class="card">
                <div class="profile-summary">
                    <img src="<?= htmlspecialchars($user['profile_image'] ?: 'images/default-profile.png') ?>" alt="Profile Picture">
                    <h4><?= htmlspecialchars($user['username']) ?></h4>
                    <p><?= htmlspecialchars($user['email']) ?></p>
                </div>
                <nav class="account-nav">
                    <a href="#order-history" class="active">📦 ประวัติการสั่งซื้อ</a>
                    <a href="#addresses">🏠 จัดการที่อยู่</a>
                    <a href="#add-address">➕ เพิ่มที่อยู่ใหม่</a>
                    <a href="logout.php">🚪 ออกจากระบบ</a>
                </nav>
            </div>
        </aside>

        <section class="account-content">
            
            <div id="order-history" class="card">
                <h2>ประวัติการสั่งซื้อ</h2>
                <div class="order-history-list">
                    <?php if ($orders->num_rows > 0): ?>
                        <?php while($order = $orders->fetch_assoc()): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div><strong>หมายเลขสั่งซื้อ:</strong> <?= sprintf('ORDER%05d', $order['id']) ?></div>
                                    <span><strong>วันที่:</strong> <?= date('d M Y, H:i', strtotime($order['order_date'])) ?></span>
                                </div>
                                <div class="order-body">
                                    <div class="order-items">
                                        <p><strong>รายการสินค้า:</strong><br><?= $order['items_summary'] ?></p>
                                    </div>
                                    <div class="order-footer">
                                        <span class="status-badge status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span>
                                        <span class="order-total">ยอดรวม: ฿<?= number_format($order['total_amount'], 2) ?></span>
                                    </div>
                                    <?php if(!empty($order['tracking_number'])): ?>
                                    <div class="tracking-info">
                                        <strong>ตรวจสอบสถานะพัสดุ:</strong> 
                                        <a href="https://th.kerryexpress.com/th/track/?track=<?= htmlspecialchars($order['tracking_number']) ?>" target="_blank">
                                            <?= htmlspecialchars($order['tracking_number']) ?> 🔗
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="text-align:center; color:#777; padding: 2rem;">ยังไม่มีประวัติการสั่งซื้อ</p>
                    <?php endif; ?>
                </div>
            </div>

            <div id="addresses" class="card">
                <h2>จัดการที่อยู่</h2>
                <div class="address-list">
                    <?php if ($addresses->num_rows > 0): ?>
                        <?php while($address = $addresses->fetch_assoc()): ?>
                            <div class="address-item">
                                <div class="address-actions">
                                    <a href="edit_address.php?id=<?= $address['id'] ?>" class="btn-icon" title="แก้ไข">✏️</a>
                                    <a href="account_controller.php?action=delete_address&id=<?= $address['id'] ?>" class="btn-icon" title="ลบ" onclick="return confirm('ยืนยันการลบที่อยู่นี้?')">🗑️</a>
                                </div>
                                <p><strong>👤 <?= htmlspecialchars($address['full_name']) ?></strong></p>
                                <p>📞 <?= htmlspecialchars($address['phone']) ?></p>
                                <p>📍 <?= nl2br(htmlspecialchars($address['address_line'])) ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>ยังไม่มีที่อยู่ที่บันทึกไว้</p>
                    <?php endif; ?>
                </div>
            </div>

            <div id="add-address" class="card">
                <h3>เพิ่มที่อยู่ใหม่</h3>
                <form action="account_controller.php" method="POST">
                    <input type="hidden" name="action" value="add_address">
                    <div class="form-group">
                        <label for="full_name">ชื่อ-นามสกุล ผู้รับ</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">เบอร์โทรศัพท์</label>
                        <input type="text" id="phone" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="address_line">ที่อยู่ (บ้านเลขที่, ถนน, ตำบล, อำเภอ, จังหวัด, รหัสไปรษณีย์)</label>
                        <textarea id="address_line" name="address_line" rows="4" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">บันทึกที่อยู่ใหม่</button>
                </form>
            </div>

            <div id="profile-pic" class="card">
                <h3>เปลี่ยนรูปโปรไฟล์</h3>
                <form action="account_controller.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_profile_pic">
                    <div class="form-group">
                        <label for="profile_image">เลือกไฟล์รูปภาพใหม่</label>
                        <input type="file" id="profile_image" name="profile_image" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">อัปโหลดรูปภาพ</button>
                </form>
            </div>

        </section>
    </div>
</main>

<?php require 'footer.php'; ?>