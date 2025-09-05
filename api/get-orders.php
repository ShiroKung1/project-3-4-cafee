<?php
header("Content-Type: application/json; charset=utf-8");

// เชื่อม DB
include 'config.dp.php'; // <-- ตรวจชื่อไฟล์ให้ถูกนะครับ

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    if ($id) {
        // ดึงออร์เดอร์เดียว
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // ดึงออร์เดอร์ทั้งหมด (แก้จาก order_time → created_at)
        $stmt = $pdo->prepare("SELECT * FROM orders ORDER BY created_at DESC");
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode($orders, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

$pdo = null;
