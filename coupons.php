<?php 
require 'db_connect.php';
require 'header.php'; 

// ดึงคูปองที่ยังใช้ได้และยังไม่หมดอายุ
$sql = "SELECT * FROM coupons WHERE is_active = 1 AND expiry_date >= CURDATE() AND times_used < usage_limit ORDER BY discount_value DESC";
$result = $conn->query($sql);

$all_coupons = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $all_coupons[] = $row;
    }
}
?>

<style>
    .coupon-center-header {
        text-align: center;
        padding: 4rem 1rem;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: #fff;
    }
    .coupon-center-header h1 { font-size: 3.5rem; margin: 0; }
    .coupon-center-header p { font-size: 1.2rem; opacity: 0.9; }

    /* --- โครงสร้างหลักของ Slider --- */
    .coupon-carousel-wrapper {
        position: relative;
        margin-top: 3rem;
    }
    .coupon-slider-container {
        overflow: hidden; /* ซ่อนคูปองส่วนที่เกินออกไป */
    }
    .coupon-track {
        display: flex; /* ทำให้คูปองเรียงต่อกันแนวนอน */
        gap: 1.5rem;
        padding-bottom: 1rem;
        transition: transform 0.5s ease-in-out; /* เพิ่ม Animation ตอนเลื่อน */
    }
    
    /* --- ดีไซน์คูปองที่เล็กลง --- */
    .coupon-ticket {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        display: flex;
        position: relative;
        width: 380px; /* กำหนดความกว้างคงที่ */
        flex-shrink: 0; /* ป้องกันไม่ให้คูปองหดตัว */
    }
    .coupon-ticket::before, .coupon-ticket::after {
        content: ''; position: absolute; width: 18px; height: 18px;
        background: var(--light-bg); border-radius: 50%; left: 111px;
    }
    .coupon-ticket::before { top: -9px; }
    .coupon-ticket::after { bottom: -9px; }

    .coupon-left {
        width: 120px; background-color: #eaf4ff;
        display: flex; flex-direction: column; justify-content: center; align-items: center;
        padding: 1rem; border-right: 2px dashed #bde0ff; color: #0056b3;
        text-align: center; flex-shrink: 0;
    }
    .coupon-left .value { font-size: 2rem; font-weight: 700; }
    .coupon-left .type { font-size: 0.9rem; font-weight: 500; }

    .coupon-right {
        padding: 1rem 1.2rem; display: flex;
        flex-direction: column; flex-grow: 1;
    }
    .coupon-details { flex-grow: 1; }
    .coupon-details h3 { margin: 0 0 0.5rem 0; font-size: 1rem; }
    .coupon-details p { margin: 0 0 0.8rem 0; font-size: 0.85rem; color: #555; }
    .progress-bar { background-color: #e9ecef; border-radius: 10px; height: 8px; width: 100%; margin-top: 0.5rem; }
    .progress-bar-inner { background-color: #ffc107; height: 100%; border-radius: 10px; }
    .progress-text { font-size: 0.8rem; color: #6c757d; margin-top: 0.3rem; margin-bottom: 1rem; }
    .collect-btn {
        display: block; width: 100%; padding: 0.6rem; font-size: 0.9rem;
        font-weight: 700; background-color: #28a745; color: #fff;
        text-decoration: none; border-radius: 8px; text-align: center;
    }
    .collected-btn { background-color: #6c757d; cursor: default; }

    /* --- ปุ่มลูกศรสำหรับเลื่อน --- */
    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        font-size: 1.5rem;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .slider-btn.prev { left: -22px; }
    .slider-btn.next { right: -22px; }
    .slider-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
</style>

<main>
    <div class="coupon-center-header">
        <h1>✨ Coupon Center ✨</h1>
        <p>ศูนย์รวมคูปองส่วนลดสุดพิเศษจาก ONE IT</p>
    </div>

    <div class="container">
        <div class="coupon-carousel-wrapper">
            <button class="slider-btn prev">❮</button>
            <div class="coupon-slider-container">
                <div class="coupon-track">
                    <?php if (!empty($all_coupons)): ?>
                        <?php foreach($all_coupons as $coupon): ?>
                            <?php
                                $usage_percent = ($coupon['times_used'] / $coupon['usage_limit']) * 100;
                            ?>
                            <div class="coupon-ticket">
                                <div class="coupon-left">
                                    <span class="value"><?= $coupon['discount_type'] == 'fixed' ? '฿' . (int)$coupon['discount_value'] : (int)$coupon['discount_value'] . '%' ?></span>
                                    <span class="type">ส่วนลด</span>
                                </div>
                                <div class="coupon-right">
                                    <div class="coupon-details">
                                        <h3><?= htmlspecialchars($coupon['description']) ?></h3>
                                        <p>ซื้อขั้นต่ำ ฿<?= number_format($coupon['min_purchase']) ?></p>
                                        <p>ใช้ได้ถึง: <?= date('d M Y', strtotime($coupon['expiry_date'])) ?></p>
                                    </div>
                                    <div class="coupon-progress">
                                        <div class="progress-bar"><div class="progress-bar-inner" style="width: <?= $usage_percent ?>%;"></div></div>
                                        <div class="progress-text">
                                            <?php if ($usage_percent > 80) echo 'ใกล้หมดแล้ว!'; elseif ($usage_percent > 50) echo 'ใช้ไปแล้วกว่า 50%'; else echo 'ยังเหลืออีกเยอะ'; ?>
                                        </div>
                                    </div>
                                    <div class="coupon-collect">
                                        <?php
                                        $is_collected = isset($_SESSION['collected_coupons']) && in_array($coupon['code'], $_SESSION['collected_coupons']);
                                        if ($is_collected):
                                        ?>
                                            <a href="#" class="collect-btn collected-btn">เก็บแล้ว</a>
                                        <?php else: ?>
                                            <a href="collect_coupon.php?code=<?= $coupon['code'] ?>" class="collect-btn">เก็บโค้ด</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>ขออภัย, ยังไม่มีคูปองส่วนลดในขณะนี้</p>
                    <?php endif; ?>
                </div>
            </div>
            <button class="slider-btn next">❯</button>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const track = document.querySelector('.coupon-track');
        const prevBtn = document.querySelector('.slider-btn.prev');
        const nextBtn = document.querySelector('.slider-btn.next');
        const coupons = document.querySelectorAll('.coupon-ticket');

        if (!track || coupons.length === 0) return;

        let currentIndex = 0;
        const couponWidth = coupons[0].offsetWidth;
        const gap = 24; // 1.5rem = 24px

        function updateSliderPosition() {
            const moveDistance = (couponWidth + gap) * currentIndex;
            track.style.transform = `translateX(-${moveDistance}px)`;
            updateButtons();
        }

        function updateButtons() {
            // เช็คว่าหน้าจอแสดงคูปองได้กี่ใบ
            const containerWidth = document.querySelector('.coupon-slider-container').offsetWidth;
            const visibleCoupons = Math.floor(containerWidth / (couponWidth + gap));
            
            // ปุ่ม Prev
            prevBtn.disabled = currentIndex === 0;

            // ปุ่ม Next
            const maxIndex = coupons.length - visibleCoupons;
            nextBtn.disabled = currentIndex >= maxIndex;
        }

        nextBtn.addEventListener('click', () => {
            currentIndex++;
            updateSliderPosition();
        });

        prevBtn.addEventListener('click', () => {
            currentIndex--;
            updateSliderPosition();
        });

        // อัปเดตปุ่มเมื่อขนาดหน้าจอเปลี่ยน
        window.addEventListener('resize', updateSliderPosition);

        // เรียกใช้ครั้งแรกเพื่อตั้งค่าปุ่มให้ถูกต้อง
        updateSliderPosition();
    });
</script>

<?php require 'footer.php'; ?>