<?php
require 'db_connect.php'; 
require 'header.php';

// SQL Query ที่ถูกต้องสำหรับดึงข้อมูลโปรโมชั่น
$sql = "
    -- ส่วนที่ 1: ดึงสินค้ามือถือ (products) ที่มีราคาโปรโมชั่น
    SELECT 
        p.id, p.name, p.description, 
        v.price, v.promo_price, 
        p.image_url, 'product' as type
    FROM products p
    JOIN product_variants v ON p.id = v.product_id
    WHERE v.promo_price IS NOT NULL AND v.promo_price > 0

    UNION

    -- ส่วนที่ 2: ดึงอุปกรณ์เสริม (accessories) ที่มีโปรโมชั่น (ตัวอย่าง)
    SELECT 
        id, name, description, 
        price, price * 0.8 as promo_price, -- สมมติลด 20%
        image_url, 'accessory' as type
    FROM accessories
    WHERE price < 1000

    ORDER BY promo_price ASC
";

$result = $conn->query($sql);
?>
<style>
    .promo-header {
        text-align: center; padding: 4rem 1rem;
        background: linear-gradient(45deg, #d32f2f, #ff5252); color: #fff;
    }
    .promo-header h1 { font-size: 3.5rem; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); }
    .promo-header p { font-size: 1.3rem; opacity: 0.9; }
    .promo-list { display: flex; flex-direction: column; gap: 1.5rem; margin-top: 2rem; }
    .promo-card {
        display: flex; background-color: #fff; border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); overflow: hidden;
        transition: box-shadow 0.3s; position: relative;
    }
    .promo-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
    .promo-image { width: 250px; flex-shrink: 0; }
    .promo-image img { width: 100%; height: 100%; object-fit: cover; }
    .promo-details { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
    .promo-details h3 { margin: 0 0 0.5rem 0; font-size: 1.4rem; }
    .promo-description { color: #666; font-size: 0.95rem; line-height: 1.6; flex-grow: 1; }
    .promo-pricing { display: flex; align-items: flex-end; gap: 1rem; margin-top: 1rem; }
    .promo-pricing .new-price { font-size: 1.8rem; font-weight: 700; color: var(--primary-color); }
    .promo-pricing .old-price { font-size: 1.1rem; color: #888; text-decoration: line-through; }
    .promo-action { margin-top: 1rem; }
    .action-btn {
        display: inline-block; background-color: var(--secondary-color); color: white;
        padding: 0.7rem 2rem; border-radius: 5px; text-decoration: none; font-weight: 500;
    }
    .discount-badge {
        position: absolute; top: 0; right: 20px; background-color: #ffc107; color: #000;
        padding: 0.8rem 1rem; font-size: 1.2rem; font-weight: 700;
        clip-path: polygon(100% 0, 100% 100%, 50% 80%, 0 100%, 0 0);
    }
</style>

<main>
    <div class="promo-header">
        <h1>🔥 HOT DEALS 🔥</h1>
        <p>สินค้าโปรโมชั่นสุดร้อนแรง! ข้อเสนอมีเวลาจำกัด</p>
    </div>

    <div class="container">
        <section class="promo-list">
            <?php if ($result && $result->num_rows > 0): // <-- IF หลักเปิด ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php
                        $discount_percent = 0;
                        if ($row['price'] > 0 && $row['promo_price'] > 0) {
                            $discount_percent = (($row['price'] - $row['promo_price']) / $row['price']) * 100;
                        }
                    ?>
                    <div class="promo-card">
                        <div class="promo-image">
                            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        </div>
                        <div class="promo-details">
                            <h3><?= htmlspecialchars($row['name']) ?></h3>
                            <p class="promo-description">
                                <?= htmlspecialchars(substr($row['description'] ?? 'ข้อเสนอสุดพิเศษสำหรับคุณ', 0, 150)) . '...' ?>
                            </p>
                            <div class="promo-pricing">
                                <span class="new-price">฿<?= number_format($row['promo_price'], 0) ?></span>
                                <span class="old-price">฿<?= number_format($row['price'], 0) ?></span>
                            </div>
                            <div class="promo-action">
                                <?php if ($row['type'] === 'product'): ?>
                                    <a href="product_detail.php?id=<?= $row['id'] ?>" class="action-btn">ดูรายละเอียด</a>
                                <?php else: ?>
                                    <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>&type=accessory" class="action-btn">เพิ่มลงตะกร้า</a>
                                <?php endif; // <-- ปิด if ของ type ?>
                            </div>
                        </div>
                        <?php if ($discount_percent > 0): ?>
                            <div class="discount-badge">ลด <?= round($discount_percent) ?>%</div>
                        <?php endif; // <-- ปิด if ของ discount_percent ?>
                    </div>
                <?php endwhile; ?>
            <?php else: // <-- ELSE ของ IF หลัก ?>
                <p style="text-align:center; font-size: 1.2rem; padding: 3rem;">ยังไม่มีสินค้าโปรโมชั่นในขณะนี้</p>
            <?php endif; // <-- 🎨 ENDIF ตัวสำคัญที่ปิด IF หลัก 🎨 ?>
        </section>
    </div>
</main>

<?php require 'footer.php'; ?>