<?php
header('Content-Type: application/json');
session_start();
include_once 'config.dp.php'; // ต้องใช้ $pdo

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

$category_name = trim($_POST['category_name'] ?? '');
if (empty($category_name)) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกชื่อหมวดหมู่']);
    exit;
}

if (mb_strlen($category_name) > 100) {
    echo json_encode(['status' => 'error', 'message' => 'ชื่อหมวดหมู่ยาวเกินไป']);
    exit;
}

$category_name = htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8');

try {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$category_name]);
    echo json_encode(['status' => 'success', 'message' => 'เพิ่มหมวดหมู่สำเร็จ']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>