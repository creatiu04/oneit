<?php
// เปิดการแสดง Error เพื่อตรวจสอบปัญหา
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db_connect.php'; 
require 'header.php'; 

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$is_searching = !empty($search_query);

if ($is_searching) {
    // --- ✨ จุดที่ 1: เพิ่มโค้ดส่วนของการค้นหาที่ขาดหายไป ✨ ---
    $search_param = "%" . $search_query . "%";

    // ค้นหาทั้งในตาราง products (มือถือ) และ accessories (อุปกรณ์เสริม)
    $sql = "
        (SELECT 
            p.id, 
            p.name, 
            MIN(v.price) as start_price, 
            MIN(v.promo_price) as start_promo_price, 
            p.image_url, 
            'product' as type 
         FROM products p 
         JOIN product_variants v ON p.id = v.product_id 
         WHERE p.name LIKE ? 
         GROUP BY p.id)
        UNION
        (SELECT 
            id, 
            name, 
            price as start_price, 
            NULL as start_promo_price, 
            image_url, 
            'accessory' as type 
         FROM accessories 
         WHERE name LIKE ?)
        ORDER BY name
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $search_results = $stmt->get_result(); // เก็บผลลัพธ์ไว้ในตัวแปรใหม่

} else {
    // (ส่วนนี้ทำงานปกติ ไม่ต้องแก้ไข)
    // ดึงโทรศัพท์มือถือ 6 ชิ้น พร้อม "ราคาเริ่มต้น"
    $products_result = $conn->query("
        SELECT p.*, MIN(v.price) as start_price, MIN(v.promo_price) as start_promo_price
        FROM products p
        JOIN product_variants v ON p.id = v.product_id
        GROUP BY p.id
        ORDER BY p.id DESC
        LIMIT 6
    ");
    // ดึงอุปกรณ์เสริม 6 ชิ้น
    $accessories_result = $conn->query("SELECT * FROM accessories ORDER BY RAND() LIMIT 6");
}
?>

<style>
    /* CSS ทั้งหมดเหมือนเดิมทุกประการ */
    .hero-banner { margin: 2rem auto; padding: 0 1rem; max-width: 1320px; }
    .hero-banner img { width: 100%; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .product-section { padding: 2rem 0; }
    .title-wrapper { text-align: center; margin-bottom: 2.5rem; }
    .section-title { font-size: 2.2rem; font-weight: 700; color: #222; padding-bottom: 0.5rem; display: inline-block; }
    .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
    @media (max-width: 992px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 576px) { .product-grid { grid-template-columns: 1fr; } }
    .product-card { background-color: #fff; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; border: 1px solid #e5e7eb; transition: box-shadow 0.3s ease; }
    .product-card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .product-image-wrapper { overflow: hidden; width: 100%; aspect-ratio: 1 / 1; position: relative; }
    .product-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
    .product-card:hover .product-image { transform: scale(1.05); }
    .product-content { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; text-align: center; }
    .product-name { font-size: 1.15rem; font-weight: 600; margin: 0 0 1rem 0; min-height: 56px; }
    .product-price { display: flex; justify-content: center; align-items: baseline; flex-wrap: wrap; gap: 0.5rem; margin: auto 0 1.5rem 0; }
    .price-label { font-size: 0.9rem; font-weight: 400; color: #6c757d; }
    .price-value { font-size: 1.5rem; font-weight: 700; color: var(--primary-color); }
    .price-original { font-size: 1rem; color: #adb5bd; text-decoration: line-through; }
    .add-to-cart-btn { background-color: transparent; color: var(--secondary-color); border: 2px solid var(--secondary-color); padding: 0.7rem; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600; text-decoration: none; text-align: center; transition: background-color 0.3s, color 0.3s; }
    .add-to-cart-btn:hover { background-color: var(--secondary-color); color: #fff; }
    .no-results-message { grid-column: 1 / -1; text-align: center; padding: 4rem; background-color: #fff; border-radius: 8px; } /* สไตล์สำหรับข้อความไม่พบผลลัพธ์ */
</style>

<main>
    <?php if (!$is_searching): ?>
        <section class="hero-banner">
            <img src="images/Xiaomi-15-Ultra-codename-spotted.jpg" alt="Main Promotion Banner">
        </section>

        <section class="product-section container">
            <div class="title-wrapper"><h2 class="section-title">โทรศัพท์มือถือ</h2></div>
            <div class="product-grid">
                <?php while($row = $products_result->fetch_assoc()) { ?>
                    <div class="product-card">
                        <div class="product-image-wrapper"><img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></div>
                        <div class="product-content">
                            <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                            <div class="product-price">
                                <?php 
                                $price_to_show = $row['start_price'];
                                $promo_to_show = $row['start_promo_price'];
                                ?>
                                <span class="price-label">เริ่มต้น</span>
                                <?php if (!empty($promo_to_show) && $promo_to_show > 0): ?>
                                    <span class="price-value">฿<?= number_format($promo_to_show, 0) ?></span>
                                    <span class="price-original">฿<?= number_format($price_to_show, 0) ?></span>
                                <?php else: ?>
                                    <span class="price-value" style="color: var(--text-color);">฿<?= number_format($price_to_show, 0) ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="product_detail.php?id=<?= $row['id'] ?>" class="add-to-cart-btn">ดูรายละเอียด</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section class="product-section container">
            <div class="title-wrapper"><h2 class="section-title">อุปกรณ์เสริมยอดนิยม</h2></div>
            <div class="product-grid">
                <?php while($row = $accessories_result->fetch_assoc()) { ?>
                    <div class="product-card">
                        <div class="product-image-wrapper"><img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></div>
                        <div class="product-content">
                            <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                            <div class="product-price">
                                <span class="price-value" style="color: var(--text-color);">฿<?= number_format($row['price'], 0) ?></span>
                            </div>
                            <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>&type=accessory" class="add-to-cart-btn">เพิ่มลงตะกร้า</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>

    <?php else: ?>
        <section class="product-section container">
            <div class="title-wrapper">
                <h2 class="section-title">ผลการค้นหาสำหรับ "<?= htmlspecialchars($search_query) ?>"</h2>
            </div>
            <div class="product-grid">
                <?php if ($search_results->num_rows > 0): ?>
                    <?php while($row = $search_results->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image-wrapper"><img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></div>
                            <div class="product-content">
                                <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                                <div class="product-price">
                                    <?php if ($row['type'] == 'product'): ?>
                                        <span class="price-label">เริ่มต้น</span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($row['start_promo_price']) && $row['start_promo_price'] > 0): ?>
                                        <span class="price-value">฿<?= number_format($row['start_promo_price'], 0) ?></span>
                                        <span class="price-original">฿<?= number_format($row['start_price'], 0) ?></span>
                                    <?php else: ?>
                                        <span class="price-value" style="color: var(--text-color);">฿<?= number_format($row['start_price'], 0) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($row['type'] == 'product'): ?>
                                    <a href="product_detail.php?id=<?= $row['id'] ?>" class="add-to-cart-btn">ดูรายละเอียด</a>
                                <?php else: ?>
                                    <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>&type=accessory" class="add-to-cart-btn">เพิ่มลงตะกร้า</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-results-message">
                        <h3>ไม่พบสินค้าที่ตรงกับการค้นหา</h3>
                        <p>กรุณาลองใช้คำค้นหาอื่น</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php 
if ($conn) { $conn->close(); }
require 'footer.php'; 
?>