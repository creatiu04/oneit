<?php require 'header.php'; // เรียกใช้ส่วนหัวเว็บ ?>

<style>
    /* --- Hero Section --- */
    .service-hero {
        text-align: center;
        padding: 5rem 1rem;
        background-color: #fff;
        border-bottom: 1px solid #f0f0f0;
    }
    .service-hero h1 { font-size: 3.5rem; margin-bottom: 0.5rem; color: var(--dark-color); }
    .service-hero p { font-size: 1.2rem; color: #666; max-width: 700px; margin: 0 auto; }

    /* --- Accordion (Dropdown) Section --- */
    .service-accordion-section {
        max-width: 900px;
        margin: 4rem auto;
    }
    .accordion-item {
        background-color: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 1rem;
        overflow: hidden; /* สำคัญมากสำหรับ animation */
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .accordion-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .accordion-header:hover {
        background-color: #f8f9fa;
    }
    .accordion-title {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .accordion-title .icon {
        font-size: 2rem;
        color: var(--secondary-color);
        width: 40px; /* กำหนดขนาด icon ให้นิ่ง */
        text-align: center;
    }
    .accordion-title h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
    }
    .accordion-arrow {
        font-size: 1.5rem;
        transition: transform 0.4s ease;
    }
    
    /* --- Accordion Content --- */
    .accordion-content {
        max-height: 0; /* ซ่อนเนื้อหาไว้ตอนแรก */
        overflow: hidden;
        transition: max-height 0.5s ease, padding 0.5s ease;
    }
    .accordion-content-inner {
        padding: 0 2rem 2rem 2rem;
        border-top: 1px solid #f0f0f0;
        margin: 0 2rem;
        line-height: 1.8;
        color: #555;
    }

    /* --- Javascript-controlled class --- */
    .accordion-item.active .accordion-content {
        max-height: 500px; /* กำหนดความสูงสูงสุดเผื่อไว้ */
    }
    .accordion-item.active .accordion-arrow {
        transform: rotate(180deg);
    }

    /* --- Call to Action Section --- */
    .cta-section {
        text-align: center;
        margin: 5rem auto;
        padding: 4rem 1rem;
        border-radius: 12px;
        background: linear-gradient(45deg, var(--secondary-color), #0056b3);
        color: #fff;
    }
    .cta-section h2 { font-size: 2.5rem; margin-bottom: 1rem; }
    .cta-btn { /* ... style เดิม ... */ }
</style>

<main>
    <div class="service-hero">
        <h1>บริการของเรา</h1>
        <p>ให้เราดูแลอุปกรณ์ไอทีของคุณอย่างมืออาชีพ ด้วยทีมงานผู้เชี่ยวชาญและอะไหล่คุณภาพสูง</p>
    </div>

    <div class="container">
        <div class="service-accordion-section">
            <div class="accordion-item">
                <div class="accordion-header">
                    <div class="accordion-title">
                        <span class="icon">🔧</span>
                        <h3>ซ่อมมือถือและแท็บเล็ต</h3>
                    </div>
                    <span class="accordion-arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="accordion-content-inner">
                        <p>บริการซ่อมทุกอาการเสีย ไม่ว่าจะเป็นจอแตก, แบตเตอรี่เสื่อม, ปุ่มกดไม่ได้, ชาร์จไม่เข้า หรือปัญหาซอฟต์แวร์ ด้วยเครื่องมือที่ทันสมัยและทีมช่างผู้ชำนาญการ เรารับประกันงานซ่อมคุณภาพสูงพร้อมอะไหล่แท้หรือเกรดเทียบเท่าคุณภาพดี</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    <div class="accordion-title">
                        <span class="icon">💻</span>
                        <h3>ซ่อมคอมพิวเตอร์และโน้ตบุ๊ก</h3>
                    </div>
                    <span class="accordion-arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="accordion-content-inner">
                        <p>อัปเกรดเครื่องให้เร็วแรงขึ้น (เพิ่ม RAM, SSD), ลงโปรแกรม, แก้ไขปัญหาคอมช้าหรือค้าง, กำจัดไวรัสและมัลแวร์ เพื่อให้คอมพิวเตอร์ของคุณกลับมาทำงานได้เต็มประสิทธิภาพอีกครั้ง พร้อมให้คำปรึกษาการดูแลรักษา</p>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    <div class="accordion-title">
                        <span class="icon">📲</span>
                        <h3>ย้ายข้อมูลและตั้งค่าเครื่องใหม่</h3>
                    </div>
                    <span class="accordion-arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="accordion-content-inner">
                        <p>หมดกังวลเรื่องข้อมูลหายเมื่อซื้อเครื่องใหม่! เรามีบริการย้ายข้อมูลสำคัญทั้งหมดจากเครื่องเก่าไปยังเครื่องใหม่ของคุณอย่างปลอดภัยและครบถ้วน ไม่ว่าจะเป็นรายชื่อ, รูปภาพ, วิดีโอ, หรือแชทไลน์ พร้อมตั้งค่าการใช้งานเบื้องต้นให้พร้อมใช้งานทันที</p>
                    </div>
                </div>
            </div>

            </div>

        <div class="cta-section">
            <h2>สนใจบริการของเรา?</h2>
            <p>ติดต่อสอบถามรายละเอียดเพิ่มเติม หรือนำเครื่องเข้ามาประเมินราคาก่อนได้เลย</p>
            <a href="contact.php" class="cta-btn" style="display: inline-block; margin-top: 1.5rem; background-color: #fff; color: var(--secondary-color); padding: 1rem 3rem; font-size: 1.2rem; text-decoration: none; border-radius: 50px; transition: all 0.3s; font-weight: 600;">ติดต่อเราทันที</a>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', function () {
            // หา accordion item ตัวแม่
            const accordionItem = this.parentElement;
            
            // สลับ class 'active'
            accordionItem.classList.toggle('active');
        });
    });
});
</script>

<?php require 'footer.php'; // เรียกใช้ส่วนท้ายเว็บ ?>