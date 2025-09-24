<?php
require 'db_connect.php'; 
require 'header.php'; // เรียกใช้ header

// ส่วนสำหรับการกรอง (Filter)
$filter_category = isset($_GET['filter']) ? $_GET['filter'] : 'ทั้งหมด';
$sql = "SELECT * FROM accessories";
if ($filter_category != 'ทั้งหมด') {
    $sql .= " WHERE category = ?";
}
$stmt = $conn->prepare($sql);
if ($filter_category != 'ทั้งหมด') {
    $stmt->bind_param("s", $filter_category);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<style>
    .page-header { text-align: center; padding: 3rem 1rem; background-color: #fff; }
    .page-header h1 { font-size: 3rem; margin-bottom: 0.5rem; }
    .filter-nav { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; margin-bottom: 2rem; }
    .filter-nav a { padding: 0.6rem 1.5rem; text-decoration: none; color: #555; background-color: #fff; border: 1px solid #ddd; border-radius: 20px; font-weight: 500; }
    .filter-nav a.active { background-color: var(--secondary-color); color: #fff; border-color: var(--secondary-color); }
    /* ใช้ CSS .product-grid, .product-card เดิมจาก index.php ได้เลย */
    .product-section { padding: 2rem 0; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; }
    .product-card { background-color: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.3s, box-shadow 0.3s; display: flex; flex-direction: column; }
    .product-card:hover { transform: translateY(-10px); box-shadow: 0 12px 20px rgba(0,0,0,0.1); }
    .product-image { width: 100%; height: 250px; object-fit: cover; background-color: #f0f0f0; }
    .product-content { padding: 1rem; display: flex; flex-direction: column; flex-grow: 1; }
    .product-name { font-size: 1.1rem; font-weight: 500; margin: 0 0 0.5rem 0; height: 50px; }
    .product-price { font-size: 1.4rem; font-weight: 700; color: var(--primary-color); margin: auto 0 1rem 0; }
    .add-to-cart-btn { background-color: var(--secondary-color); color: white; border: none; padding: 0.8rem; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: 500; text-decoration: none; text-align: center; }
</style>

<main>
    <div class="page-header">
        <h1>อุปกรณ์เสริม</h1>
    </div>

    <div class="container">
        <div class="filter-nav">
            <a href="?filter=ทั้งหมด" class="<?= $filter_category == 'ทั้งหมด' ? 'active' : '' ?>">ทั้งหมด</a>
            <a href="?filter=เคส" class="<?= $filter_category == 'เคส' ? 'active' : '' ?>">เคส</a>
            <a href="?filter=ฟิล์มกระจก" class="<?= $filter_category == 'ฟิล์มกระจก' ? 'active' : '' ?>">ฟิล์มกระจก</a>
        </div>

        <section class="product-section">
            <div class="product-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img class="product-image" src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <div class="product-content">
                            <h3 class="product-name"><?= htmlspecialchars($row['name']) ?></h3>
                            <p style="color:#777; font-size:0.9rem;"><?= htmlspecialchars($row['compatibility']) ?></p>
                            <p class="product-price">฿<?= number_format($row['price'], 2) ?></p>
                            <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>&type=accessory" class="add-to-cart-btn">เพิ่มลงตะกร้า</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>ไม่พบสินค้าในหมวดหมู่นี้</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php require 'footer.php'; // เรียกใช้ footer ?>