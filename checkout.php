<?php
session_start();
require 'db_connect.php';

// 1. ตรวจสอบว่ามีสินค้าในตะกร้าหรือไม่
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}

// 2. ตรวจสอบว่า Login หรือยัง ถ้ายังไม่ Login ให้ไปหน้า login ก่อน
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = 'checkout.php'; 
    header('Location: login.php');
    exit();
}

// 3. ดึงข้อมูลที่อยู่ทั้งหมดของลูกค้าที่ Login อยู่
$user_id = $_SESSION['user_id'];
$addresses_stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$addresses_stmt->bind_param("i", $user_id);
$addresses_stmt->execute();
$addresses = $addresses_stmt->get_result();

require 'header.php';
?>
<style>
    body { background-color: #f8f9fa; }
    .checkout-container { max-width: 800px; margin: 3rem auto; }
    .checkout-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; align-items: flex-start; }
    .main-panel, .summary-panel { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.07); }
    h1, h2, h3 { margin-top: 0; }
    
    .address-selection h3 { margin-bottom: 1.5rem; }
    .address-option { border: 2px solid #eee; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; cursor: pointer; position: relative; }
    .address-option input[type="radio"] { position: absolute; top: 1rem; right: 1rem; }
    .address-option label { display: block; cursor: pointer; line-height: 1.6; }
    .add-address-link { display: block; text-align: center; padding: 1rem; border: 2px dashed #ccc; border-radius: 10px; text-decoration: none; color: var(--secondary-color); font-weight: 500; }

    .payment-options { margin-top: 2rem; }
    .submit-btn {
        width: 100%; padding: 1rem; background-color: var(--primary-color);
        color: #fff; border: none; border-radius: 8px; cursor: pointer;
        font-size: 1.1rem; font-weight: 600; margin-top: 2rem;
    }

    /* --- ✨ CSS ที่เพิ่มใหม่สำหรับ Pop-up ✨ --- */
    .popup-overlay {
        position: fixed; top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(5px);
        z-index: 10000;
        display: flex; justify-content: center; align-items: center;
        opacity: 0; visibility: hidden;
        transition: opacity 0.3s, visibility 0.3s;
    }
    .popup-overlay.active { opacity: 1; visibility: visible; }
    .popup-box {
        background: #fff; padding: 3rem; border-radius: 16px;
        text-align: center; width: 90%; max-width: 400px;
        transform: scale(0.8); transition: transform 0.3s;
    }
    .popup-overlay.active .popup-box { transform: scale(1); }
    .popup-icon {
        width: 80px; height: 80px; border-radius: 50%;
        background-color: #28a745; color: #fff; font-size: 3rem;
        display: flex; justify-content: center; align-items: center;
        margin: 0 auto 1.5rem auto;
        animation: check-grow 0.4s ease-out;
    }
    @keyframes check-grow { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .popup-box h2 { margin: 0 0 0.5rem 0; font-size: 1.6rem; color: var(--dark-color); }
    .popup-box p { margin: 0; color: #555; }
</style>

<main class="container checkout-container">
    <h1>ดำเนินการสั่งซื้อ</h1>
    <form action="place_order.php" method="post" id="checkout-form">
        <div class="checkout-layout">
            <div class="main-panel">
                <div class="address-selection">
                    <h3>1. เลือกที่อยู่สำหรับจัดส่ง</h3>
                    <?php if ($addresses->num_rows > 0): ?>
                        <?php while($address = $addresses->fetch_assoc()): ?>
                            <div class="address-option">
                                <input type="radio" name="address_id" value="<?= $address['id'] ?>" id="addr<?= $address['id'] ?>" required>
                                <label for="addr<?= $address['id'] ?>">
                                    <strong><?= htmlspecialchars($address['full_name']) ?></strong><br>
                                    <?= htmlspecialchars($address['address_line']) ?><br>
                                    โทร. <?= htmlspecialchars($address['phone']) ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>คุณยังไม่มีที่อยู่ที่บันทึกไว้ กรุณาเพิ่มที่อยู่ใหม่</p>
                    <?php endif; ?>
                    <a href="account.php" class="add-address-link">+ เพิ่มที่อยู่ใหม่</a>
                </div>

                <div class="payment-options">
                    <h3>2. เลือกวิธีชำระเงิน</h3>
                    <div>
                        <input type="radio" id="cod" name="payment_method" value="cod" checked required>
                        <label for="cod">เก็บเงินปลายทาง (COD)</label>
                    </div>
                </div>
            </div>

            <div class="summary-panel">
                <h3>สรุปรายการ</h3>
                <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item) {
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                        echo "<p>" . htmlspecialchars($item['name']) . " x " . $item['quantity'] . " <span>฿" . number_format($subtotal) . "</span></p>";
                    }
                    if (isset($_SESSION['applied_coupon'])) {
                        // (เพิ่ม Logic คำนวณส่วนลดคูปองตรงนี้)
                    }
                ?>
                <hr>
                <h4>ยอดรวม: <span>฿<?= number_format($total) ?></span></h4>
                <button type="submit" class="submit-btn">ยืนยันคำสั่งซื้อ</button>
            </div>
        </div>
    </form>
</main>

<div class="popup-overlay" id="order-success-popup">
    <div class="popup-box">
        <div class="popup-icon">✓</div>
        <h2>ขอบคุณสำหรับคำสั่งซื้อ</h2>
        <p>เราจะจัดส่งพัสดุของคุณให้เร็วที่สุด</p>
    </div>
</div>

<?php require 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkoutForm = document.getElementById('checkout-form');
    const successPopup = document.getElementById('order-success-popup');

    if (checkoutForm && successPopup) {
        checkoutForm.addEventListener('submit', function(event) {
            // ตรวจสอบว่ามีการเลือกที่อยู่หรือไม่
            const selectedAddress = document.querySelector('input[name="address_id"]:checked');
            if (selectedAddress) {
                event.preventDefault(); // หยุดการส่งฟอร์มทันที
                
                successPopup.classList.add('active'); // แสดง Pop-up

                // รอ 2.5 วินาที แล้วจึงสั่งให้ฟอร์ม submit จริงๆ
                setTimeout(() => {
                    checkoutForm.submit();
                }, 2500); 
            }
            // ถ้ายังไม่ได้เลือกที่อยู่, form จะ submit ไม่ผ่านเพราะ 'required' อยู่แล้ว
        });
    }
});
</script>