<?php
header("Content-Type: application/json; charset=UTF-8");
require_once 'config.dp.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name'] ?? '');

if ($name === '') {
    echo json_encode(["status" => "error", "message" => "กรุณากรอกชื่อหมวดหมู่"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);

    echo json_encode(["status" => "success", "message" => "เพิ่มหมวดหมู่เรียบร้อย"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "บันทึกไม่สำเร็จ: ".$e->getMessage()]);
}
