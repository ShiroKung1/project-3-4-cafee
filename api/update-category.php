<?php
require_once "../api/config.dp.php"; // เชื่อม DB

$data = json_decode(file_get_contents("php://input"), true);
$id   = $data["id"] ?? 0;
$name = trim($data["name"] ?? "");

if ($id == 0 || $name == "") {
    echo json_encode(["status"=>"error","message"=>"ข้อมูลไม่ถูกต้อง"]);
    exit;
}

$stmt = $pdo->prepare("UPDATE categories SET name=? WHERE id=?");
if ($stmt->execute([$name, $id])) {
    echo json_encode(["status"=>"success","message"=>"แก้ไขสำเร็จ"]);
} else {
    echo json_encode(["status"=>"error","message"=>"แก้ไขไม่สำเร็จ"]);
}
