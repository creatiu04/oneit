<style>
        .main-footer {
            background-color: var(--dark-color);
            color: #ccc;
            padding: 3rem 0 0 0;
            margin-top: 4rem;
        }
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            padding: 0 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        .footer-column h4 {
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
        }
        .footer-column h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 50px;
            height: 2px;
            background-color: var(--secondary-color);
        }
        .footer-column p {
            line-height: 1.8;
            font-size: 0.95rem;
        }
        .footer-column ul {
            list-style: none;
            padding: 0;
        }
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        .footer-column ul a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s, padding-left 0.3s;
        }
        .footer-column ul a:hover {
            color: #fff;
            padding-left: 5px;
        }
        .footer-bottom {
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 3rem;
            background-color: #1a1a1a;
            font-size: 0.9rem;
        }
    </style>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-column">
                <h4>เกี่ยวกับ ONE IT</h4>
                <p>ONE IT คือร้านค้าไอทีออนไลน์ชั้นนำ จำหน่ายสมาร์ทโฟนและอุปกรณ์เสริมของแท้ ประกันศูนย์เต็ม พร้อมบริการหลังการขายที่น่าประทับใจ</p>
            </div>
            <div class="footer-column">
                <h4>ลิงก์ด่วน</h4>
                <ul>
                    <li><a href="index.php">หน้าแรก</a></li>
                    <li><a href="promotions.php">โปรโมชั่น</a></li>
                    <li><a href="service.php">บริการของเรา</a></li>
                    <li><a href="contact.php">ติดต่อเรา</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>ติดต่อเรา</h4>
                <p>
                    <strong>ที่อยู่:</strong> 62/1 ถนนเกษตรสมบูรณ์ ตำบลกาฬสินธุ์ อำเภอเมืองกาฬสินธุ์ กาฬสินธุ์ 46000<br>
                    <strong>โทรศัพท์:</strong> 02-123-4567<br>
                    <strong>อีเมล:</strong> contact@oneit.shop
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> ONE IT. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>