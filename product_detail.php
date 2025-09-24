<?php
require 'db_connect.php';
require 'header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    echo "<p class='container'>ไม่พบสินค้า</p>";
    require 'footer.php';
    exit();
}

// 1. ดึงข้อมูลสินค้าหลัก
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

// 🎨 แปลงสตริงสีเป็น Array เพื่อให้ใช้งานได้ง่าย
$color_options = !empty($product['colors']) ? explode(',', $product['colors']) : [];

// 2. ดึงข้อมูลตัวเลือกความจุและราคาทั้งหมดของสินค้านี้
$variants_stmt = $conn->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY price ASC");
$variants_stmt->bind_param("i", $product_id);
$variants_stmt->execute();
$variants_result = $variants_stmt->get_result();

$variants = [];
$variants_json = []; // สำหรับใช้ใน JavaScript
while ($row = $variants_result->fetch_assoc()) {
    $variants[] = $row;
    $variants_json[$row['storage']] = [
        'price' => (float)$row['price'],
        'promo_price' => $row['promo_price'] ? (float)$row['promo_price'] : 0
    ];
}
?>

<style>
    .product-detail-layout { max-width: 1200px; margin: 3rem auto; display: grid; grid-template-columns: 1fr 1.2fr; gap: 4rem; }
    .product-gallery img { width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    
    .product-info h1 { margin-top: 0; font-size: 2.2rem; font-weight: 700; }
    .product-info .brand { font-size: 1rem; color: #777; margin-bottom: 1.5rem; display: block; }
    
    .price-display { margin: 1.5rem 0; padding: 1rem; background-color: #f8f9fa; border-radius: 8px; }
    .current-price { font-size: 2.5rem; font-weight: 700; color: var(--primary-color); }
    .original-price { font-size: 1.5rem; text-decoration: line-through; color: #aaa; margin-left: 1rem; }
    
    .options-selector { margin-top: 1.5rem; }
    .options-selector h3 { margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600; }
    .options-grid { display: flex; flex-wrap: wrap; gap: 0.8rem; }
    
    .option-label { display: block; cursor: pointer; }
    .option-input { display: none; } /* ซ่อน radio button จริง */
    .option-box {
        padding: 0.8rem 1.5rem;
        border: 2px solid #ddd;
        border-radius: 50px; /* ทำให้มน */
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }
    .option-input:checked + .option-box {
        border-color: var(--secondary-color);
        background-color: var(--secondary-color);
        color: #fff;
        font-weight: 600;
    }
    
    .add-to-cart-form { margin-top: 2rem; }
    .add-to-cart-btn { 
        width: 100%; padding: 1rem; font-size: 1.1rem; font-weight: 600;
        background-color: #28a745; color: #fff; border: none;
        border-radius: 8px; cursor: pointer; transition: background-color 0.3s;
    }
    .add-to-cart-btn:hover { background-color: #218838; }
</style>

<main class="container">
    <div class="product-detail-layout">
        <div class="product-gallery">
            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
        <div class="product-info">
            <span class="brand"><?= htmlspecialchars($product['brand']) ?></span>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p><?= htmlspecialchars($product['description']) ?></p>

            <div class="price-display">
                <span id="current-price" class="current-price"></span>
                <span id="original-price" class="original-price"></span>
            </div>

            <form action="cart_actions.php?action=add&id=<?= $product_id ?>" method="POST" class="add-to-cart-form">
                
                <?php if (!empty($color_options)): ?>
                <div class="options-selector">
                    <h3>เลือกสี:</h3>
                    <div class="options-grid">
                        <?php foreach ($color_options as $index => $color): $color = trim($color); ?>
                        <label class="option-label">
                            <input type="radio" name="color" value="<?= htmlspecialchars($color) ?>" class="option-input" <?= $index === 0 ? 'checked' : '' ?>>
                            <div class="option-box"><?= htmlspecialchars($color) ?></div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="options-selector">
                    <h3>เลือกความจุ:</h3>
                    <div class="options-grid">
                        <?php foreach ($variants as $index => $variant): ?>
                        <label class="option-label">
                            <input type="radio" name="storage" value="<?= htmlspecialchars($variant['storage']) ?>" class="option-input" <?= $index === 0 ? 'checked' : '' ?>>
                            <div class="option-box"><?= htmlspecialchars($variant['storage']) ?></div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <br>
                <button type="submit" class="add-to-cart-btn">🛒 เพิ่มลงตะกร้า</button>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const variantsData = <?= json_encode($variants_json) ?>;
    const storageOptions = document.querySelectorAll('input[name="storage"]');
    const currentPriceElem = document.getElementById('current-price');
    const originalPriceElem = document.getElementById('original-price');

    function updatePrice() {
        const selectedStorage = document.querySelector('input[name="storage"]:checked').value;
        const selectedVariant = variantsData[selectedStorage];

        if (selectedVariant.promo_price && selectedVariant.promo_price > 0) {
            currentPriceElem.textContent = '฿' + selectedVariant.promo_price.toLocaleString('th-TH');
            originalPriceElem.textContent = '฿' + selectedVariant.price.toLocaleString('th-TH');
        } else {
            currentPriceElem.textContent = '฿' + selectedVariant.price.toLocaleString('th-TH');
            originalPriceElem.textContent = '';
        }
    }

    storageOptions.forEach(option => {
        option.addEventListener('change', updatePrice);
    });

    // เรียกใช้ฟังก์ชันครั้งแรกเพื่อแสดงราคาเริ่มต้น
    updatePrice();
});
</script>

<?php require 'footer.php'; ?>