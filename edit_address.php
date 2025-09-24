<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }
require 'db_connect.php';

$address_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// ดึงข้อมูลที่อยู่ที่จะแก้ไข (และตรวจสอบว่าเป็นของ user คนนี้จริง)
$stmt = $conn->prepare("SELECT * FROM addresses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $address_id, $user_id);
$stmt->execute();
$address = $stmt->get_result()->fetch_assoc();

if (!$address) {
    // ถ้าไม่พบที่อยู่ หรือไม่ใช่เจ้าของ
    header('Location: account.php');
    exit();
}

require 'header.php';
?>
<style>
    /* (สามารถใช้ CSS เดียวกับหน้า account.php ได้) */
    .form-container { max-width: 600px; margin: 3rem auto; background: #fff; padding: 2rem; border-radius: 12px;}
</style>
<main class="container">
    <div class="form-container">
        <h2>แก้ไขที่อยู่</h2>
        <form action="account_controller.php" method="POST">
            <input type="hidden" name="action" value="update_address">
            <input type="hidden" name="address_id" value="<?= $address['id'] ?>">
            <div class="form-group">
                <label>ชื่อ-นามสกุล ผู้รับ</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($address['full_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>เบอร์โทรศัพท์</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($address['phone']) ?>" required>
            </div>
            <div class="form-group">
                <label>ที่อยู่ (บ้านเลขที่, ถนน, ตำบล, อำเภอ, จังหวัด, รหัสไปรษณีย์)</label>
                <textarea name="address_line" rows="4" required><?= htmlspecialchars($address['address_line']) ?></textarea>
            </div>
            <button type="submit" class="submit-btn">บันทึกการเปลี่ยนแปลง</button>
        </form>
    </div>
</main>
<?php require 'footer.php'; ?>