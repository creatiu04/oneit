<?php
session_start();
require 'db_connect.php';

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    // Logic การสมัครสมาชิก
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสผ่าน

    // (เพิ่มโค้ดตรวจสอบว่า username/email ซ้ำหรือไม่)

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    if ($stmt->execute()) {
        header('Location: login.php?status=reg_success');
    } else {
        header('Location: register.php?status=reg_error');
    }
    exit();
}

if ($action === 'login') {
    // Logic การเข้าสู่ระบบ
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
    } else {
        header('Location: login.php?status=login_error');
    }
    exit();
}
?>