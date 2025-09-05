<?php
session_start();
include '../api/config.dp.php'; // ตรวจสอบ path ให้ถูก

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['user_id'])) {
        die("❌ กรุณาเข้าสู่ระบบก่อน");
    }

    $user_id = $_SESSION['user_id'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        die("❌ รหัสผ่านใหม่ไม่ตรงกัน");
    }

    // ✅ ใช้ตาราง admin ไม่ใช่ users
    $stmt = $pdo->prepare("SELECT password FROM admin WHERE id = ?");
    $stmt->execute([$user_id]);
    $db_password = $stmt->fetchColumn();

    if (!$db_password || !password_verify($old_password, $db_password)) {
        die("❌ รหัสผ่านเดิมไม่ถูกต้อง");
    }

    // อัปเดต
    $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE id = ?");
    $stmt->execute([$new_hashed, $user_id]);

    if ($stmt->rowCount()) {
        echo "✅ เปลี่ยนรหัสผ่านเรียบร้อยแล้ว";
    } else {
        echo "❌ เกิดข้อผิดพลาด ลองใหม่อีกครั้ง";
    }
}
?>
