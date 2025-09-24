<?php require 'header.php'; ?>
<style>
    /* ใช้ CSS variables จาก header เพื่อให้สีสอดคล้องกัน */
    body {
        background-color: #f4f7fc; /* สีพื้นหลังอ่อนๆ */
    }
    .auth-page-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 2rem 1rem;
    }
    .auth-card {
        max-width: 900px;
        width: 100%;
        background-color: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1.2fr; /* แบ่ง 2 คอลัมน์ */
    }

    /* --- ฝั่งโปรโมชั่น (ซ้าย) --- */
    .auth-promo {
        background: linear-gradient(135deg, var(--secondary-color), #0042a1);
        color: #fff;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }
    .auth-promo img.logo {
        max-width: 80px;
        margin: 0 auto 1rem auto;
    }
    .auth-promo h2 {
        font-size: 1.8rem;
        margin-top: 0;
        margin-bottom: 0.5rem;
    }
    .auth-promo p {
        font-size: 1rem;
        opacity: 0.8;
    }

    /* --- ฝั่งฟอร์ม (ขวา) --- */
    .auth-form-wrapper {
        padding: 3rem;
    }
    .auth-form-wrapper h1 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
        color: var(--dark-color);
    }
    .auth-form-wrapper .subtitle {
        color: #777;
        margin-bottom: 2rem;
    }

    /* --- ปรับปรุงฟอร์ม --- */
    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }
    .form-group label {
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }
    .form-control {
        width: 100%;
        padding: 0.8rem 1rem 0.8rem 2.5rem; /* เพิ่ม padding ซ้ายสำหรับไอคอน */
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 1rem;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
    }
    .form-group .icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(20%);
        opacity: 0.4;
    }
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }
    .btn.w-100 { width: 100%; padding: 0.9rem; font-size: 1.1rem; border-radius: 8px; }
    .auth-footer { text-align: center; margin-top: 1.5rem; color: #777; }
    .auth-footer a { color: var(--secondary-color); font-weight: 500; }

    /* --- Responsive --- */
    @media (max-width: 768px) {
        .auth-card {
            grid-template-columns: 1fr; /* เปลี่ยนเป็น 1 คอลัมน์บนมือถือ */
        }
        .auth-promo {
            display: none; /* ซ่อนฝั่งโปรโมชั่นบนมือถือ */
        }
        .auth-form-wrapper { padding: 2rem; }
    }
</style>

<div class="auth-page-wrapper">
    <div class="auth-card">
        <div class="auth-promo">
            <img src="images/logo.png.png" alt="ONE IT Logo" class="logo">
            <h2>ยินดีต้อนรับสู่ ONE IT</h2>
            <p>ที่สุดของร้านค้า IT และ Gaming ครบวงจรสำหรับคุณ</p>
        </div>

        <div class="auth-form-wrapper">
            <h1>เข้าสู่ระบบ</h1>
            <p class="subtitle">กรุณากรอกข้อมูลเพื่อเข้าสู่บัญชีของคุณ</p>
            
            <form action="auth_controller.php" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="email">อีเมล</label>
                    <span class="icon">📧</span>
                    <input type="email" id="email" name="email" class="form-control" placeholder="example@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">รหัสผ่าน</label>
                    <span class="icon">🔒</span>
                    <input type="password" id="password" name="password" class="form-control" placeholder="กรอกรหัสผ่านของคุณ" required>
                </div>

                <div class="form-options">
                    <label><input type="checkbox" name="remember"> จดจำฉันไว้ในระบบ</label>
                    <a href="#">ลืมรหัสผ่าน?</a>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
            </form>
            
            <p class="auth-footer">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิกที่นี่</a></p>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>