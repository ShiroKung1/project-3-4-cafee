<?php
include_once "config.dp.php";

$data = json_decode(file_get_contents("php://input"), true);
$id   = $data["id"] ?? 0;

if ($id == 0) {
    echo json_encode(["status"=>"error","message"=>"ไม่พบ ID"]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
$stmt->bindParam(1, $id, PDO::PARAM_INT);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success","message"=>"ลบสำเร็จ"]);
} else {
    echo json_encode(["status"=>"error","message"=>"ลบไม่สำเร็จ"]);
}
