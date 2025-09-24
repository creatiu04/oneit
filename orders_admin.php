<?php
require 'db_connect.php';

// --- ✨ จุดที่ 1: แก้ไขค่า status ใน SQL ให้ตรงกับฐานข้อมูลใหม่ ---
// -- ยอดขายวันนี้ --
$stmt_daily_sales = $conn->prepare("SELECT SUM(total_amount) AS daily_sales FROM orders WHERE DATE(order_date) = CURDATE() AND status = 'Shipped'"); // เดิม 'จัดส่งสำเร็จ'
$stmt_daily_sales->execute();
$daily_sales_result = $stmt_daily_sales->get_result()->fetch_assoc();
$daily_sales = $daily_sales_result['daily_sales'] ?? 0;

// -- ยอดขายเดือนนี้ --
$stmt_monthly_sales = $conn->prepare("SELECT SUM(total_amount) AS monthly_sales FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE()) AND status = 'Shipped'"); // เดิม 'จัดส่งสำเร็จ'
$stmt_monthly_sales->execute();
$monthly_sales_result = $stmt_monthly_sales->get_result()->fetch_assoc();
$monthly_sales = $monthly_sales_result['monthly_sales'] ?? 0;

// -- จำนวนเครื่องที่ขายได้วันนี้ --
$stmt_daily_units = $conn->prepare("SELECT SUM(oi.quantity) AS daily_units FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE DATE(o.order_date) = CURDATE() AND o.status = 'Shipped'"); // เดิม 'จัดส่งสำเร็จ'
$stmt_daily_units->execute();
$daily_units_result = $stmt_daily_units->get_result()->fetch_assoc();
$daily_units = $daily_units_result['daily_units'] ?? 0;

// -- จำนวนออเดอร์ใหม่ --
$stmt_pending = $conn->prepare("SELECT COUNT(id) AS pending_orders FROM orders WHERE status = 'Pending'"); // เดิม 'รอตรวจสอบ'
$stmt_pending->execute();
$pending_result = $stmt_pending->get_result()->fetch_assoc();
$pending_orders = $pending_result['pending_orders'] ?? 0;

// -- จำนวนข้อความใหม่ --
$stmt_unread_msg = $conn->prepare("SELECT COUNT(id) AS unread_messages FROM contact_messages WHERE is_read = 0");
$stmt_unread_msg->execute();
$unread_msg_result = $stmt_unread_msg->get_result()->fetch_assoc();
$unread_messages = $unread_msg_result['unread_messages'] ?? 0;

// --- ✨ จุดที่ 2: แก้ไขการดึงข้อมูลรายการออเดอร์ให้ตรงกับ status ใหม่ ---
$filter_status = isset($_GET['filter']) ? $_GET['filter'] : 'ทั้งหมด';
$sql = "SELECT * FROM orders";

// แปลงค่าจากภาษาไทยเป็นอังกฤษสำหรับ Query
$filter_status_for_query = $filter_status;
if ($filter_status == 'รอตรวจสอบ') {
    $filter_status_for_query = 'Pending';
} elseif ($filter_status == 'แพ็คแล้วรอส่ง') {
    $filter_status_for_query = 'Processing';
} elseif ($filter_status == 'จัดส่งสำเร็จ') {
    $filter_status_for_query = 'Shipped';
}

if ($filter_status != 'ทั้งหมด') {
    $sql .= " WHERE status = ?";
}
$sql .= " ORDER BY order_date DESC";

$stmt = $conn->prepare($sql);
if ($filter_status != 'ทั้งหมด') {
    $stmt->bind_param("s", $filter_status_for_query);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard & Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* CSS ทั้งหมดเหมือนเดิมทุกประการ */
        body { font-family: 'Kanit', sans-serif; background-color: #f4f7f6; margin: 0; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        h1, h2 { color: #333; }
        .admin-header { background-color: #343a40; color: #fff; padding: 1rem 0; margin-bottom: 2rem; }
        .admin-nav { display: flex; justify-content: center; align-items: center; gap: 2rem; }
        .admin-nav a { color: #fff; text-decoration: none; font-size: 1.1rem; font-weight: 500; padding: 0.5rem 1rem; border-radius: 5px; transition: background-color 0.3s; position: relative; }
        .admin-nav a:hover { background-color: #495057; }
        .badge { position: absolute; top: -5px; right: -8px; background-color: #dc3545; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; font-weight: bold; }
        .dashboard-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.2rem; margin-bottom: 3rem; }
        .stat-card { background: #fff; padding: 1.2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; align-items: center; gap: 1rem; }
        .stat-card .icon { font-size: 1.8rem; padding: 0.8rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .icon-sales { background-color: #e0f2fe; color: #0ea5e9; }
        .icon-units { background-color: #e0f2f1; color: #14b8a6; }
        .icon-orders { background-color: #ffedd5; color: #f97316; }
        .icon-messages { background-color: #eef2ff; color: #6366f1; }
        .stat-card .info h3 { margin: 0; font-size: 0.9rem; color: #666; font-weight: 500; }
        .stat-card .info .value { font-size: 1.6rem; font-weight: 700; color: #111; }
        .order-list-container { background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .filter-nav { display: flex; justify-content: flex-start; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem; }
        .filter-nav a { padding: 0.6rem 1.2rem; text-decoration: none; color: #555; border: none; border-radius: 8px; font-weight: 500;}
        .filter-nav a.active { background-color: #007bff; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        th { background-color: #f9fafb; }
        .status { padding: .3rem .6rem; border-radius: 15px; color: #fff; font-size: 0.9rem; text-align: center; }
        .status.pending { background-color: #ffc107; color: #000; }
        .status.packing { background-color: #fd7e14; }
        .status.completed { background-color: #28a745; }
        .status.cancelled { background-color: #dc3545; }
        .action-btn { padding: .5rem 1rem; color: #fff; text-decoration: none; border-radius: 5px; font-size: 0.9rem; margin-left: 0.5rem;}
        .btn-pack { background-color: #fd7e14; }
        .btn-ship { background-color: #17a2b8; }
        .btn-view { background-color: #6c757d; }
    </style>
</head>
<body>

<div class="admin-header">
    <nav class="admin-nav container">
        <a href="orders_admin.php">Dashboard & Orders</a>
        <a href="messages_admin.php">
            จัดการข้อความ
            <?php if ($unread_messages > 0): ?>
                <span class="badge"><?= $unread_messages ?></span>
            <?php endif; ?>
        </a>
        <a href="products_admin.php">เพิ่มสินค้า</a>
        <a href="index.php" target="_blank">ดูหน้าเว็บ</a>
    </nav>
</div>

<div class="container">
    <h1>Dashboard ภาพรวมร้านค้า</h1>
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="icon icon-sales">💰</div>
            <div class="info">
                <h3>ยอดขายวันนี้</h3>
                <span class="value"><?= number_format($daily_sales) ?></span> บาท
            </div>
        </div>
        <div class="stat-card">
            <div class="icon icon-sales">📅</div>
            <div class="info">
                <h3>ยอดขายเดือนนี้</h3>
                <span class="value"><?= number_format($monthly_sales) ?></span> บาท
            </div>
        </div>
        <div class="stat-card">
            <div class="icon icon-units">📦</div>
            <div class="info">
                <h3>ขายได้วันนี้</h3>
                <span class="value"><?= number_format($daily_units) ?></span> เครื่อง
            </div>
        </div>
        <div class="stat-card">
            <div class="icon icon-orders">🔥</div>
            <div class="info">
                <h3>ออเดอร์ใหม่</h3>
                <span class="value"><?= number_format($pending_orders) ?></span> รายการ
            </div>
        </div>
        <div class="stat-card">
            <div class="icon icon-messages">✉️</div>
            <div class="info">
                <h3>ข้อความใหม่</h3>
                <span class="value"><?= number_format($unread_messages) ?></span> ข้อความ
            </div>
        </div>
    </div>

    <div class="order-list-container">
        <h2>รายการคำสั่งซื้อ</h2>
        <div class="filter-nav">
             <a href="?filter=ทั้งหมด" class="<?= $filter_status == 'ทั้งหมด' ? 'active' : '' ?>">ทั้งหมด</a>
             <a href="?filter=รอตรวจสอบ" class="<?= $filter_status == 'รอตรวจสอบ' ? 'active' : '' ?>">รอตรวจสอบ</a>
             <a href="?filter=แพ็คแล้วรอส่ง" class="<?= $filter_status == 'แพ็คแล้วรอส่ง' ? 'active' : '' ?>">แพ็คแล้วรอส่ง</a>
             <a href="?filter=จัดส่งสำเร็จ" class="<?= $filter_status == 'จัดส่งสำเร็จ' ? 'active' : '' ?>">จัดส่งสำเร็จ</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>เลขที่สั่งซื้อ</th>
                    <th>ลูกค้า</th>
                    <th>วันที่</th>
                    <th>ยอดรวม</th>
                    <th>สถานะ</th>
                    <th style="text-align: right;">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($order = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td>
                            <?php
                                // ตรวจสอบก่อนว่ามี shipping_address หรือไม่
                                if (!empty($order['shipping_address'])) {
                                    $shipping_lines = explode("\n", $order['shipping_address']);
                                    echo htmlspecialchars(str_replace('ผู้รับ: ', '', $shipping_lines[0]));
                                } else {
                                    echo '(ไม่มีข้อมูล)';
                                }
                            ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($order['order_date'])) ?></td>
                        <td>฿<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <?php
                                $status_class = '';
                                $status_text = 'ไม่ระบุ'; // ค่าเริ่มต้น
                                // แปลงค่าจาก DB (อังกฤษ) เป็น ไทย สำหรับแสดงผล
                                if ($order['status'] == 'Pending') {
                                    $status_class = 'pending';
                                    $status_text = 'รอตรวจสอบ';
                                } elseif ($order['status'] == 'Processing') {
                                    $status_class = 'packing';
                                    $status_text = 'แพ็คแล้วรอส่ง';
                                } elseif ($order['status'] == 'Shipped') {
                                    $status_class = 'completed';
                                    $status_text = 'จัดส่งสำเร็จ';
                                } elseif ($order['status'] == 'Cancelled') {
                                    $status_class = 'cancelled';
                                    $status_text = 'ยกเลิก';
                                }
                            ?>
                            <span class="status <?= $status_class ?>"><?= htmlspecialchars($status_text) ?></span>
                        </td>
                        <td style="text-align: right;">
                             <?php if ($order['status'] == 'Pending'): ?>
                                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=Processing" class="action-btn btn-pack">แพ็คสินค้า</a>
                            <?php elseif ($order['status'] == 'Processing'): ?>
                                <a href="update_order_status.php?id=<?= $order['id'] ?>&status=Shipped" class="action-btn btn-ship">ส่งสินค้าแล้ว</a>
                            <?php endif; ?>
                            <a href="order_detail_admin.php?id=<?= $order['id'] ?>" class="action-btn btn-view">ดูรายละเอียด</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">ไม่พบคำสั่งซื้อในสถานะนี้</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>