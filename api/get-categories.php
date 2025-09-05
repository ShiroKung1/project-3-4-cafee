<?php
header('Content-Type: application/json; charset=utf-8');

// ปิด warning, notice ไม่ให้หลุดไปปนกับ JSON
ini_set('display_errors', 0);
error_reporting(0);

include 'config.dp.php';

try {
    $result = $pdo->query("SELECT id, name FROM categories ORDER BY id DESC");

    $categories = [];
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $categories[] = $row;
    }

    echo json_encode($categories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $pdo = null;

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
