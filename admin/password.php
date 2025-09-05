<?php
include_once "../api/config.dp.php";

// ตัวอย่าง: สมัคร admin ใหม่
$username = "admincafee58";
$plainPassword = "123456"; // 🔑 รหัสผ่านจริงที่กรอกมา

// เข้ารหัสก่อนเก็บ
$hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);

// บันทึกลงฐานข้อมูล
$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->execute([$username, $hashedPassword]);

echo "✅ Admin ถูกสร้างแล้ว";
