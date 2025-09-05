<?php
header("Content-Type: application/json");
include_once "config.dp.php"; // ไฟล์เชื่อมต่อฐานข้อมูล

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

elseif ($action === 'add') {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = trim($data['name'] ?? '');

    if ($name === '') {
        echo json_encode(["status" => "error", "message" => "กรุณากรอกชื่อหมวดหมู่"]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
    echo json_encode(["status" => "success"]);
}

elseif ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}
