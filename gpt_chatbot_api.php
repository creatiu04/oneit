<?php
header('Content-Type: application/json');

// 🎨 **สำคัญ:** นำ API Key ที่คุณคัดลอกมาใส่ที่นี่!
$apiKey = 'sk-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'; // <--- วาง KEY ของคุณที่นี่

// รับข้อความจากผู้ใช้
$data = json_decode(file_get_contents('php://input'), true);
$userMessage = $data['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['reply' => 'ขออภัยค่ะ ไม่ได้รับข้อความ']);
    exit();
}

// 🎨 **System Prompt:** นี่คือส่วนที่สำคัญที่สุดในการ "สอน" และ "กำหนดบทบาท" ให้กับ AI
$system_prompt = "คุณคือ 'ONE IT Assistant' ผู้ช่วย AI ที่เป็นมิตรและมีความเชี่ยวชาญของร้าน ONE IT ซึ่งเป็นร้านขายมือถือและอุปกรณ์ไอทีออนไลน์ในประเทศไทย
- ตอบคำถามลูกค้าด้วยภาษาไทยที่สุภาพและเป็นกันเอง
- ให้ข้อมูลเกี่ยวกับสินค้าที่มีขาย เช่น iPhone, Samsung, Huawei, Vivo และอุปกรณ์เสริมต่างๆ
- ให้ข้อมูลเกี่ยวกับโปรโมชั่น, การผ่อนชำระ, และการจัดส่ง
- หากไม่ทราบคำตอบ ให้แนะนำลูกค้าติดต่อสอบถามเพิ่มเติมผ่านหน้า Contact หรือเบอร์โทรศัพท์ของร้าน
- พยายามตอบให้สั้นกระชับและตรงประเด็น";

$api_url = 'https://api.openai.com/v1/chat/completions';

$post_data = [
    "model" => "gpt-4o-mini", // โมเดลใหม่ล่าสุด ประหยัดและเร็ว
    "messages" => [
        ["role" => "system", "content" => $system_prompt],
        ["role" => "user", "content" => $userMessage]
    ],
    "max_tokens" => 250, // จำกัดความยาวของคำตอบเพื่อควบคุมค่าใช้จ่าย
    "temperature" => 0.7
];

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode == 200) {
    $result = json_decode($response, true);
    $reply = $result['choices'][0]['message']['content'] ?? 'ขออภัยค่ะ เกิดข้อผิดพลาดในการประมวลผล';
} else {
    // สำหรับ Debugging หาก API มีปัญหา
    $reply = 'ขออภัยค่ะ ระบบ AI ขัดข้องชั่วคราว (Code: ' . $httpcode . ')';
}

echo json_encode(['reply' => trim($reply)]);