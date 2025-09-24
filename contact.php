<?php require 'header.php'; // เรียกใช้ส่วนหัวเว็บ ?>

<style>
    /* ใช้ CSS variables จาก header เพื่อความสอดคล้อง */
    body {
        background-color: #f8f9fa; /* เปลี่ยนพื้นหลังเป็นสีเทาที่อ่อนมากๆ */
    }
    .contact-page-container {
        max-width: 1140px;
        margin: 4rem auto;
        padding: 0 1rem;
    }

    /* --- ส่วนหัวของหน้า --- */
    .page-title-section {
        text-align: center;
        margin-bottom: 3rem;
    }
    .page-title-section h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    .page-title-section p {
        font-size: 1.1rem;
        color: #555;
        max-width: 550px;
        margin: 0 auto;
    }

    /* --- Layout หลักแบบ Grid --- */
    .contact-content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* แบ่ง 2 คอลัมน์เท่ากัน */
        gap: 2.5rem;
        align-items: stretch; /* ทำให้ความสูงของการ์ดเท่ากัน */
    }

    /* --- การ์ด (ใช้กับทั้งฟอร์มและข้อมูล) --- */
    .content-card {
        background: #fff;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
    }
    .content-card h2 {
        margin-top: 0;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        color: var(--dark-color);
    }

    /* --- ดีไซน์ฟอร์มที่ลงตัวขึ้น --- */
    .contact-form { flex-grow: 1; display: flex; flex-direction: column; }
    .form-row { display: flex; gap: 1.5rem; }
    .form-group { margin-bottom: 1.5rem; flex: 1; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #444; }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-family: 'Kanit', sans-serif;
        box-sizing: border-box;
        background-color: #fdfdfd;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-group input:focus, .form-group textarea:focus {
        outline: none;
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }
    .contact-form .form-group:last-of-type {
         flex-grow: 1;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
        background-color: var(--secondary-color);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        margin-top: auto; /* ดันปุ่มลงล่างสุด */
        transition: background-color 0.3s, transform 0.2s;
    }
    .submit-btn:hover {
        background-color: #0a58ca;
        transform: translateY(-3px);
    }
    .success-message {
        padding: 1rem; background-color: #d1e7dd; color: #0f5132;
        border: 1px solid #badbcc; border-radius: 8px; margin-bottom: 1.5rem;
    }
    
    /* --- ดีไซน์ข้อมูลติดต่อที่ลงตัวขึ้น --- */
    .info-group { margin-top: auto; } /* จัดกลุ่มข้อมูลลงล่าง */
    .info-item { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.2rem; font-size: 0.95rem; }
    .info-item .icon { font-size: 1.2rem; color: var(--secondary-color); width: 25px; text-align: center; }
    .info-item p { margin: 0; line-height: 1.6; color: #333; }
    
    .map-container {
        border-radius: 8px;
        overflow: hidden;
        aspect-ratio: 16 / 9; /* ทำให้แผนที่มีสัดส่วนคงที่ */
    }
    .map-container iframe { width: 100%; height: 100%; border: 0; }

    /* --- Responsive --- */
    @media (max-width: 900px) {
        .contact-content-grid { grid-template-columns: 1fr; }
        .form-row { flex-direction: column; gap: 0; }
    }
</style>

<main class="container contact-page-container">
    <div class="page-title-section">
        <h1>ติดต่อ ONE IT</h1>
        <p>เราพร้อมให้ความช่วยเหลือและตอบทุกคำถามของคุณ</p>
    </div>

    <div class="contact-content-grid">
        <div class="content-card">
            <h2>ข้อมูลของเรา</h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3844.205739814886!2d103.5113978758872!3d16.441998529207455!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3122915839b2e32d%3A0x1731738c8f85f190!2z4Lih4Lir4Liy4Lin4Li04LiX4Lii4Liy4Lil4Lix4Lii4LmA4LiX4LiE4LiZ4Li04LiE4Li44Lih4Lir4Liy4Liq4LiV4Lij4LmM!5e0!3m2!1sth!2sth!4v1727193014902!5m2!1sth!2sth" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="info-group">
                <div class="info-item">
                    <span class="icon">📍</span>
                    <p>ม.กาฬสินธุ์ (พื้นที่ในเมือง) ถ.ถีนานนท์ ต.กาฬสินธุ์ อ.เมือง จ.กาฬสินธุ์ 46000</p>
                </div>
                <div class="info-item">
                    <span class="icon">📞</span>
                    <p>02-123-4567, 081-234-5678</p>
                </div>
                <div class="info-item">
                    <span class="icon">✉️</span>
                    <p>contact@oneit.shop</p>
                </div>
            </div>
        </div>

        <div class="content-card">
             <form action="submit_contact.php" method="POST" class="contact-form">
                <h2>ส่งข้อความถึงเรา</h2>

                <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="success-message">✓ ส่งข้อความของคุณเรียบร้อยแล้ว!</div>
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">ชื่อของคุณ</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">อีเมล</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="subject">หัวข้อ</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="form-group">
                    <label for="message">ข้อความ</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="submit-btn">ส่งข้อความ</button>
            </form>
        </div>
    </div>
</main>

<?php require 'footer.php'; // เรียกใช้ส่วนท้ายเว็บ ?>