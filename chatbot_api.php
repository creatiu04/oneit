<?php
header('Content-Type: application/json; charset=utf-8');
require 'db_connect.php';

$user_message = isset($_POST['message']) ? trim($_POST['message']) : '';
$response_text = 'ขออภัยครับ ผมไม่เข้าใจคำถามนี้ ลองถามคำถามอื่นดูนะครับ หรือติดต่อสอบถามได้ที่หน้า Contact Us ครับ'; // คำตอบเริ่มต้น
$found_answer = false;

if (!empty($user_message)) {
    // ===== 🎨 1. วิธีค้นหาในคลังความรู้แบบใหม่ (ฉลาดขึ้น) 🎨 =====
    $kb_result = $conn->query("SELECT keywords, response FROM knowledge_base");
    while ($row = $kb_result->fetch_assoc()) {
        // แตกคีย์เวิร์ดที่คั่นด้วยลูกน้ำออกมาเป็น Array
        $keywords_array = explode(',', $row['keywords']);
        
        // วนลูปเช็คทีละคีย์เวิร์ด
        foreach ($keywords_array as $keyword) {
            // ถ้าเจอคีย์เวิร์ดในประโยคที่ลูกค้าพิมพ์มา
            if (strpos(mb_strtolower($user_message, 'UTF-8'), trim(mb_strtolower($keyword, 'UTF-8'))) !== false) {
                $response_text = $row['response'];
                $found_answer = true;
                break; // หยุดค้นหาเมื่อเจอคำตอบแล้ว
            }
        }
        if ($found_answer) {
            break; // หยุด Loop หลักเมื่อเจอคำตอบ
        }
    }

    // ===== 2. ถ้ายังไม่เจอคำตอบจากคลังความรู้ ให้ค้นหาชื่อสินค้า =====
    if (!$found_answer) {
        $all_products = $conn->query("SELECT name, price, promo_price FROM products");
        while ($product = $all_products->fetch_assoc()) {
            // ถ้าเจอชื่อสินค้าในคำถาม
            if (strpos(mb_strtolower($user_message, 'UTF-8'), mb_strtolower($product['name'], 'UTF-8')) !== false) {
                if (!empty($product['promo_price']) && $product['promo_price'] > 0) {
                    $response_text = "ตอนนี้ " . $product['name'] . " มีโปรโมชั่น! ลดเหลือเพียง ฿" . number_format($product['promo_price']) . " จากปกติ ฿" . number_format($product['price']) . " ครับ สนใจรับเลยไหมครับ?";
                } else {
                    $response_text = "สินค้า " . $product['name'] . " ราคาอยู่ที่ ฿" . number_format($product['price']) . " ครับ";
                }
                $found_answer = true;
                break; // หยุดค้นหาเมื่อเจอ
            }
        }
    }
}

echo json_encode(['reply' => $response_text]);