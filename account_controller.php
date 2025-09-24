<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db_connect.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
if (!isset($_SESSION['user_id'])) {
    // ถ้าไม่ได้ล็อกอิน ให้ส่งกลับไปหน้า login
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? null; // รับ action จากทั้ง POST และ GET

// --- จัดการการอัปเดตโปรไฟล์ ---
if ($action === 'update_profile_pic' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. ตรวจสอบว่ามีไฟล์ถูกส่งมาหรือไม่ และไม่มี error
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        
        $file = $_FILES['profile_image'];
        $upload_dir = 'uploads/'; // โฟลเดอร์ที่เก็บไฟล์
        
        // 2. สร้างชื่อไฟล์ใหม่ที่ไม่ซ้ำกัน เพื่อป้องกันการเขียนทับ
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = 'profile_' . $user_id . '_' . uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $new_filename;

        // 3. ตรวจสอบว่าเป็นไฟล์รูปภาพจริงหรือไม่ และมีนามสกุลที่อนุญาต
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file['type'], $allowed_types) && in_array($file_extension, $allowed_extensions)) {
            
            // 4. ย้ายไฟล์ไปยังโฟลเดอร์ uploads
            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                
                // 5. อัปเดต path รูปภาพใหม่ลงในฐานข้อมูล
                $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                $stmt->bind_param("si", $target_path, $user_id);
                $stmt->execute();
                
                // อัปเดตสำเร็จ กลับไปหน้าบัญชี
                header('Location: account.php?status=upload_success');
                exit();

            } else {
                // หากย้ายไฟล์ไม่สำเร็จ (อาจเกิดจาก permission ของโฟลเดอร์)
                header('Location: account.php?error=move_file_failed');
                exit();
            }

        } else {
            // หากไฟล์ไม่ใช่รูปภาพที่อนุญาต
            header('Location: account.php?error=invalid_file_type');
            exit();
        }

    } else {
        // หากไม่มีไฟล์ส่งมา หรือไฟล์มีปัญหา
        header('Location: account.php?error=no_file_uploaded');
        exit();
    }
}

// --- จัดการการเพิ่มที่อยู่ ---
if ($action === 'add_address' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address_line = $_POST['address_line'];

    $stmt = $conn->prepare("INSERT INTO addresses (user_id, full_name, phone, address_line) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $full_name, $phone, $address_line);
    $stmt->execute();

    header('Location: account.php?status=address_added');
    exit();
}

// --- จัดการการลบที่อยู่ ---
if ($action === 'delete_address' && isset($_GET['id'])) {
    $address_id = $_GET['id'];
    
    // ควรมีการตรวจสอบก่อนว่าที่อยู่นี้เป็นของผู้ใช้ที่ล็อกอินอยู่จริงหรือไม่
    $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $address_id, $user_id);
    $stmt->execute();

    header('Location: account.php?status=address_deleted');
    exit();
}


// ถ้าไม่มี action ใดๆ ตรงกับเงื่อนไข ให้กลับไปหน้าหลัก
header('Location: index.php');
exit();

?>