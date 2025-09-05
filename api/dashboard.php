<?php
include "config.dp.php"; // เชื่อมต่อ DB

header('Content-Type: application/json; charset=utf-8');

$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

try {
    // รวมยอดขายวันนี้
    $stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT o.id) as orders_today, 
               COALESCE(SUM(o.total),0) as revenue_today 
        FROM orders o
        WHERE DATE(o.created_at) = ?
    ");
    $stmt->execute([$date]);
    $summary = $stmt->fetch(PDO::FETCH_ASSOC);

    // รายการออเดอร์วันนี้
    $stmt = $pdo->prepare("
        SELECT oi.id, oi.name, oi.subtotal as total, o.created_at
        FROM order_items oi
        INNER JOIN orders o ON oi.order_id = o.id
        WHERE DATE(o.created_at) = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$date]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "orders_today"   => $summary['orders_today'],
        "revenue_today"  => $summary['revenue_today'],
        "orders"         => $orders
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        "status"  => "error", 
        "message" => $e->getMessage()
    ]);
}
