<?php
require 'db_connect.php'; 
require 'header.php'; 

// --- ส่วนของการกรองตามแบรนด์ ---
$filter_brand = isset($_GET['filter']) ? $_GET['filter'] : 'ทั้งหมด';

// 1. ดึงรายชื่อแบรนด์ทั้งหมดที่มีในฐานข้อมูลมาสร้างเป็นปุ่ม
$brands_result = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand ASC");

// ===== 🎨 แก้ไข SQL: ดึงราคาเริ่มต้นจากตาราง variants 🎨 =====
// 2. เตรียม SQL สำหรับดึงข้อมูลสินค้าพร้อมราคาเริ่มต้น
$sql = "
    SELECT p.*, MIN(v.price) as start_price, MIN(v.promo_price) as start_promo_price
    FROM products p
    JOIN product_variants v ON p.id = v.product_id
";
if ($filter_brand != 'ทั้งหมด') {
    $sql .= " WHERE p.brand = ?";
}
$sql .= " GROUP BY p.id ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if ($filter_brand != 'ทั้งหมด') {
    $stmt->bind_param("s", $filter_brand);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
    .page-header { text-align: center; padding: 3rem 1rem; background-color: #fff; }
    .page-header h1 { font-size: 3rem; margin-bottom: 0.5rem; }
    .page-header p { font-size: 1.2rem; color: #666; }
    .filter-nav { display: flex; justify-content: center; flex-wrap: wrap; gap: 1rem; margin-top: 2rem; margin-bottom: 2rem; }
    .filter-nav a { padding: 0.6rem 1.5rem; text-decoration: none; color: #555; background-color: #fff; border: 1px solid #ddd; border-radius: 20px; font-weight: 500; }
    .filter-nav a.active { background-color: var(--secondary-color); color: #fff; border-color: var(--secondary-color); }
    .product-section { padding: 2rem 0 4rem 0; }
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
    
    /* ดีไซน์ราคา */
    .product-price { display: flex; justify-content: center; align-items: baseline; flex-wrap: wrap; gap: 0.5rem; margin: auto 0 1.5rem 0; }
    .price-label { font-size: 0.9rem; font-weight: 400; color: #6c757d; }
    .price-value { font-size: 1.5rem; font-weight: 700; color: var(--primary-color); }
    .price-original { font-size: 1rem; color: #adb5bd; text-decoration: line-through; }

    .add-to-cart-btn { background-color: transparent; color: var(--secondary-color); border: 2px solid var(--secondary-color); padding: 0.7rem; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 600; text-decoration: none; text-align: center; transition: background-color 0.3s, color 0.3s; }
    .add-to-cart-btn:hover { background-color: var(--secondary-color); color: #fff; }
</style>

<main>
    <div class="page-header">
        <h1>โทรศัพท์มือถือ</h1>
        <p>สมาร์ทโฟนรุ่นใหม่ล่าสุดจากแบรนด์ชั้นนำ ตอบโจทย์ทุกไลฟ์สไตล์</p>
    </div>

    <section class="product-section container">
        <div class="filter-nav">
            <a href="phones.php?filter=ทั้งหมด" class="<?= $filter_brand == 'ทั้งหมด' ? 'active' : '' ?>">ทั้งหมด</a>
            <?php while($brand = $brands_result->fetch_assoc()): ?>
                <a href="phones.php?filter=<?= htmlspecialchars($brand['brand']) ?>" class="<?= $filter_brand == $brand['brand'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($brand['brand']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="product-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        </div>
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
                <?php endwhile; ?>
            <?php else: ?>
                <p style='grid-column: 1 / -1; text-align: center;'>ไม่พบสินค้าแบรนด์ "<?= htmlspecialchars($filter_brand) ?>"</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php 
if($conn) { $conn->close(); }
require 'footer.php'; 
?>