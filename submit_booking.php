<?php 
require 'db_connect.php';
require 'header.php'; 

// ดึงข้อมูลบริการทั้งหมดจากฐานข้อมูล
$services_result = $conn->query("SELECT * FROM services ORDER BY base_price ASC");
?>

<style>
    .service-hero { text-align: center; padding: 4rem 1rem; background-color: #fff; }
    .service-layout { display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem; max-width: 1200px; margin: 3rem auto; }
    
    /* --- Service List --- */
    .service-list h2 { font-size: 1.8rem; margin-top: 0; }
    .service-option { display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 2px solid #eee; border-radius: 12px; margin-bottom: 1rem; cursor: pointer; transition: all 0.2s ease; }
    .service-option:hover { border-color: #ccc; }
    .service-option.selected { border-color: var(--secondary-color); background-color: #eaf4ff; }
    .service-option .icon { font-size: 2.5rem; }
    .service-option .details h4 { margin: 0 0 5px 0; }
    .service-option .details p { margin: 0; color: #777; font-size: 0.9rem; }
    
    /* --- Booking Form --- */
    .booking-panel { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: sticky; top: 120px; }
    .booking-panel h2 { margin-top: 0; font-size: 1.8rem; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
    .form-group input, .form-group select { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; box-sizing: border-box; }
    .submit-btn { width: 100%; padding: 1rem; font-size: 1.1rem; font-weight: 600; background-color: #28a745; color: #fff; border: none; border-radius: 8px; cursor: pointer; }
    .submit-btn:disabled { background-color: #ccc; }
    #service-summary { background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
</style>

<main>
    <div class="service-hero">
        <h1>นัดหมายเข้ารับบริการ</h1>
        <p>เลือกบริการที่คุณต้องการและนัดวันเวลาที่สะดวกได้เลย</p>
    </div>

    <div class="container">
        <div class="service-layout">
            <div class="service-list">
                <h2>1. เลือกบริการ</h2>
                <?php while($service = $services_result->fetch_assoc()): ?>
                <div class="service-option" data-id="<?= $service['id'] ?>" data-name="<?= htmlspecialchars($service['name']) ?>" data-price="<?= $service['base_price'] ?>">
                    <div class="icon"><?= $service['icon'] ?></div>
                    <div class="details">
                        <h4><?= htmlspecialchars($service['name']) ?></h4>
                        <p>เริ่มต้น ฿<?= number_format($service['base_price']) ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <div class="booking-panel">
                <form action="submit_booking.php" method="POST" id="booking-form" style="display:none;">
                    <h2>2. กรอกข้อมูลนัดหมาย</h2>
                    <div id="service-summary"></div>
                    
                    <input type="hidden" name="service_id" id="service_id_input">
                    
                    <div class="form-group">
                        <label for="customer_name">ชื่อ-นามสกุล</label>
                        <input type="text" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_phone">เบอร์โทรศัพท์</label>
                        <input type="tel" id="customer_phone" name="customer_phone" required>
                    </div>
                    <div class="form-group">
                        <label for="appointment_date">เลือกวันที่</label>
                        <input type="date" id="appointment_date" name="appointment_date" required>
                    </div>
                    <div class="form-group">
                        <label for="appointment_time">เลือกเวลา</label>
                        <select id="appointment_time" name="appointment_time" required>
                            </select>
                    </div>
                    
                    <button type="submit" class="submit-btn">ยืนยันการนัดหมาย</button>
                </form>
                <div id="booking-placeholder">
                    <p style="text-align:center; color:#888; padding: 5rem 0;">กรุณาเลือกบริการด้านซ้ายเพื่อทำรายการ</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceOptions = document.querySelectorAll('.service-option');
    const bookingForm = document.getElementById('booking-form');
    const bookingPlaceholder = document.getElementById('booking-placeholder');
    const serviceSummary = document.getElementById('service-summary');
    const serviceIdInput = document.getElementById('service_id_input');
    const dateInput = document.getElementById('appointment_date');
    const timeSelect = document.getElementById('appointment_time');

    // ตั้งค่าวันที่ขั้นต่ำเป็นวันนี้
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);

    serviceOptions.forEach(option => {
        option.addEventListener('click', function() {
            // แสดงฟอร์มและซ่อน placeholder
            bookingForm.style.display = 'block';
            bookingPlaceholder.style.display = 'none';
            
            // ทำให้ตัวเลือกอื่นไม่ active
            serviceOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');

            // อัปเดตข้อมูลในฟอร์ม
            const serviceId = this.dataset.id;
            const serviceName = this.dataset.name;
            const servicePrice = parseFloat(this.dataset.price).toLocaleString('th-TH');
            
            serviceIdInput.value = serviceId;
            serviceSummary.innerHTML = `<strong>บริการที่เลือก:</strong> ${serviceName}<br><strong>ราคาเริ่มต้น:</strong> ฿${servicePrice}`;
        });
    });

    function generateTimeSlots() {
        timeSelect.innerHTML = ''; // Clear old options
        const now = new Date();
        const selectedDate = new Date(dateInput.value + 'T00:00:00');
        const isToday = selectedDate.toDateString() === now.toDateString();
        
        // เวลาทำการ 10:00 - 19:00 (รอบสุดท้าย)
        for (let hour = 10; hour <= 19; hour++) {
            if (isToday && hour <= now.getHours()) {
                continue; // ถ้าเป็นวันนี้ ให้ข้ามเวลาที่ผ่านมาแล้ว
            }
            const timeString = `${hour.toString().padStart(2, '0')}:00`;
            const option = new Option(timeString, timeString);
            timeSelect.add(option);
        }
    }
    
    dateInput.addEventListener('change', generateTimeSlots);
    // เรียกใช้ครั้งแรกเผื่อมีการกำหนดค่าเริ่มต้น
    if(dateInput.value) generateTimeSlots();
});
</script>

<?php require 'footer.php'; ?>