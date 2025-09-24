<?php 
require 'db_connect.php';
require 'header.php'; 
?>

<style>
    .cart-page-container { max-width: 1100px; margin: 2rem auto; }
    .cart-page-title { font-size: 1.8rem; font-weight: 600; margin-bottom: 1.5rem; }
    .cart-layout { display: grid; grid-template-columns: 2.5fr 1fr; gap: 1.5rem; align-items: flex-start; }
    .cart-items-panel, .summary-panel { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .panel-header { padding: 1rem 1.5rem; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 1rem; }
    .panel-body { padding: 0; }
    .cart-item { display: flex; align-items: center; padding: 1.5rem; border-bottom: 1px solid #f0f0f0; }
    .cart-item:last-child { border-bottom: none; }
    .item-checkbox { margin-right: 1rem; }
    .item-image img { width: 80px; height: 80px; object-fit: cover; border-radius: 6px; }
    .item-details { flex-grow: 1; padding: 0 1rem; }
    .item-name { font-weight: 600; text-decoration: none; color: var(--text-color); }
    .item-options { font-size: 0.85rem; color: #777; margin-top: 4px; }
    .item-price { width: 100px; text-align: center; font-weight: 500; }
    .quantity-stepper { display: flex; align-items: center; border: 1px solid #ddd; border-radius: 5px; }
    .quantity-stepper button { background: #f5f5f5; border: none; padding: 0.5rem 0.8rem; cursor: pointer; font-size: 1rem; }
    .item-remove a { color: #aaa; text-decoration: none; font-size: 1.2rem; }
    .item-remove a:hover { color: #dc3545; }
    
    /* --- Summary Panel & Coupon --- */
    .summary-panel { background: #fff; border-radius: 8px; padding: 1.5rem; position: sticky; top: 120px; }
    .summary-panel h3 { margin-top: 0; font-size: 1.2rem; }
    .summary-line { display: flex; justify-content: space-between; margin-bottom: 1rem; }
    .summary-line.discount { color: var(--primary-color); }
    .grand-total { font-size: 1.2rem; font-weight: bold; margin-top: 1rem; border-top: 1px solid #eee; padding-top: 1rem; }
    .checkout-btn { display: block; width: 100%; text-align: center; padding: 0.9rem; background-color: #ff5722; color: #fff; text-decoration: none; border-radius: 5px; font-size: 1.1rem; border: none; cursor: pointer; }
    .checkout-btn:disabled { background-color: #ccc; cursor: not-allowed; }
    .coupon-form select { width: 100%; padding: 0.8rem; margin-top: 0.5rem; box-sizing: border-box; }
    .coupon-message { padding: 1rem; margin-top: 1rem; border-radius: 5px; text-align: center; font-size: 0.9rem;}
    .coupon-message.success { background-color: #d4edda; color: #155724; }
    .coupon-message.error { background-color: #f8d7da; color: #721c24; }
</style>

<main class="cart-page-container">
    <h1 class="cart-page-title">ตะกร้าสินค้า</h1>
    <div class="cart-layout">
        <form action="checkout.php" method="POST" id="cart-form">
            <div class="cart-items-panel">
                <div class="panel-header">
                    <input type="checkbox" id="select-all">
                    <label for="select-all">เลือกทั้งหมด (<?= count($_SESSION['cart'] ?? []) ?> ชิ้น)</label>
                </div>
                <div class="panel-body">
                    <?php if (empty($_SESSION['cart'])): ?>
                        <p style="text-align:center; padding: 2rem;">ตะกร้าของคุณว่างเปล่า</p>
                    <?php else: ?>
                        <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                        <div class="cart-item" data-key="<?= $key ?>" data-price="<?= $item['price'] ?>">
                            <input type="checkbox" name="selected_items[]" value="<?= $key ?>" class="item-checkbox" checked>
                            <div class="item-image"><img src="<?= htmlspecialchars($item['image_url']) ?>"></div>
                            <div class="item-details">
                                <?php if (isset($item['id']) && $item['type'] !== 'accessory'): ?>
                                    <a href="product_detail.php?id=<?= $item['id'] ?>" class="item-name"><?= htmlspecialchars($item['name']) ?></a>
                                <?php else: ?>
                                    <span class="item-name-no-link"><?= htmlspecialchars($item['name']) ?></span>
                                <?php endif; ?>
                                <div class="item-options">
                                    <?php if (!empty($item['color'])) echo 'สี: ' . htmlspecialchars($item['color']); ?>
                                    <?php if (!empty($item['storage'])) echo ' ความจุ: ' . htmlspecialchars($item['storage']); ?>
                                </div>
                            </div>
                            <div class="item-price">฿<?= number_format($item['price']) ?></div>
                            <div class="quantity-stepper">
                                <button type="button" class="qty-btn" data-change="-1">-</button>
                                <input type="number" name="quantities[<?= $key ?>]" value="<?= $item['quantity'] ?>" min="1" readonly>
                                <button type="button" class="qty-btn" data-change="1">+</button>
                            </div>
                            <div class="item-remove" style="padding-left: 1.5rem;">
                                <a href="cart_actions.php?action=remove&key=<?= $key ?>" title="ลบ">🗑️</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </form>
        
        <div class="summary-panel">
            <h3>สรุปคำสั่งซื้อ</h3>

            <form action="apply_coupon.php" method="GET" class="coupon-form">
                <label for="coupon-select">ใช้คูปองส่วนลด:</label>
                <select name="code" id="coupon-select" onchange="this.form.submit()">
                    <option value="">-- ไม่ใช้คูปอง --</option>
                    <?php if (!empty($_SESSION['collected_coupons'])): ?>
                        <?php foreach ($_SESSION['collected_coupons'] as $collected_code): ?>
                            <?php $selected = (isset($_SESSION['applied_coupon']) && $_SESSION['applied_coupon']['code'] == $collected_code) ? 'selected' : ''; ?>
                            <option value="<?= $collected_code ?>" <?= $selected ?>><?= $collected_code ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>
            <?php if (isset($_SESSION['coupon_message']) && !empty($_SESSION['coupon_message'])): ?>
                <div class="coupon-message <?= strpos($_SESSION['coupon_message'], '✓') !== false ? 'success' : 'error' ?>">
                    <?= $_SESSION['coupon_message']; unset($_SESSION['coupon_message']); ?>
                </div>
            <?php endif; ?>
            <hr>
            <div class="summary-line">
                <span>ยอดรวม (<span id="selected-count">0</span> ชิ้น)</span>
                <span id="subtotal">฿0.00</span>
            </div>
            <div class="summary-line discount" id="discount-line" style="display:none;">
                <span>ส่วนลด</span>
                <span id="discount-amount"></span>
            </div>
            <div class="summary-line grand-total">
                <span>ยอดสุทธิ</span>
                <span id="grand-total">฿0.00</span>
            </div>
            <button type="submit" form="cart-form" id="checkout-btn" class="checkout-btn" disabled>ดำเนินการสั่งซื้อ</button>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 🎨 ส่งข้อมูลคูปองที่ใช้งานอยู่จาก PHP มาให้ JavaScript
    const appliedCoupon = <?= json_encode($_SESSION['applied_coupon'] ?? null) ?>;

    const selectAllCheckbox = document.getElementById('select-all');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const qtyButtons = document.querySelectorAll('.qty-btn');
    const checkoutBtn = document.getElementById('checkout-btn');
    
    function updateSummary() {
        let subtotal = 0;
        let selectedCount = 0;
        
        itemCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const itemRow = checkbox.closest('.cart-item');
                const price = parseFloat(itemRow.dataset.price);
                const quantity = parseInt(itemRow.querySelector('input[type="number"]').value);
                subtotal += price * quantity;
                selectedCount++;
            }
        });

        // 🎨 คำนวณส่วนลด
        let discount = 0;
        if (appliedCoupon && subtotal > 0 && subtotal >= (appliedCoupon.min_purchase || 0)) {
            if (appliedCoupon.discount_type === 'fixed') {
                discount = appliedCoupon.discount_value;
            } else { // percentage
                discount = (subtotal * appliedCoupon.discount_value) / 100;
            }
        }
        
        // ป้องกันไม่ให้ส่วนลดมากกว่ายอดรวม
        if (discount > subtotal) {
            discount = subtotal;
        }

        const grandTotal = subtotal - discount;
        
        // อัปเดตการแสดงผล
        document.getElementById('selected-count').textContent = selectedCount;
        document.getElementById('subtotal').textContent = '฿' + subtotal.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        
        const discountLine = document.getElementById('discount-line');
        if (discount > 0) {
            document.getElementById('discount-amount').textContent = '- ฿' + discount.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            discountLine.style.display = 'flex';
        } else {
            discountLine.style.display = 'none';
        }
        
        document.getElementById('grand-total').textContent = '฿' + grandTotal.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        checkoutBtn.disabled = selectedCount === 0;
    }

    // ... (ส่วน Event Listener ของ Checkbox และปุ่ม +/- เหมือนเดิม) ...
    if(selectAllCheckbox) { selectAllCheckbox.addEventListener('change', function() { itemCheckboxes.forEach(cb => { cb.checked = this.checked; }); updateSummary(); }); }
    itemCheckboxes.forEach(cb => { cb.addEventListener('change', function() { if(!this.checked && selectAllCheckbox) selectAllCheckbox.checked = false; updateSummary(); }); });
    qtyButtons.forEach(btn => { btn.addEventListener('click', function() { /* ... โค้ดเดิม ... */ }); });

    updateSummary(); // เรียกใช้ครั้งแรก
});
</script>

<?php require 'footer.php'; ?>