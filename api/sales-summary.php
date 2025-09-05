<?php
header("Content-Type: application/json; charset=UTF-8");
include "config.dp.php";

try {
    $summary = [];
    $orders = [];
    $deliveryStats = [];

    if (isset($_GET['date'])) {
        // ---------------- รายวัน ----------------
        $date = $_GET['date'];
        $startDay = $date . " 00:00:00";
        $endDay   = $date . " 23:59:59";

        // สรุปยอดรวม
        $stmt = $pdo->prepare("SELECT COUNT(*) as total_orders, IFNULL(SUM(total),0) as total_revenue 
                               FROM orders 
                               WHERE created_at BETWEEN ? AND ?");
        $stmt->execute([$startDay, $endDay]);
        $summary = $stmt->fetch(PDO::FETCH_ASSOC);

        // นับ delivery แยกตามประเภท
        $stmt = $pdo->prepare("SELECT delivery_method, COUNT(*) as count 
                               FROM orders 
                               WHERE created_at BETWEEN ? AND ?
                               GROUP BY delivery_method");
        $stmt->execute([$startDay, $endDay]);
        $deliveryStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // รายการออเดอร์
        $stmt = $pdo->prepare("SELECT o.id, o.total, o.created_at, o.delivery_method, 
                                      GROUP_CONCAT(oi.name SEPARATOR ', ') as products
                               FROM orders o
                               LEFT JOIN order_items oi ON o.id = oi.order_id
                               WHERE o.created_at BETWEEN ? AND ?
                               GROUP BY o.id
                               ORDER BY o.created_at DESC");
        $stmt->execute([$startDay, $endDay]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "mode" => "day",
            "date" => $date,
            "summary" => $summary,
            "delivery" => $deliveryStats,
            "orders" => $orders
        ], JSON_UNESCAPED_UNICODE);

    } elseif (isset($_GET['month'])) {
        // ---------------- รายเดือน ----------------
        $month = $_GET['month'];
        $startMonth = $month . "-01 00:00:00";
        $endMonth   = date("Y-m-t 23:59:59", strtotime($month . "-01"));

        // สรุปยอดรวม
        $stmt = $pdo->prepare("SELECT COUNT(*) as total_orders, IFNULL(SUM(total),0) as total_revenue 
                               FROM orders 
                               WHERE created_at BETWEEN ? AND ?");
        $stmt->execute([$startMonth, $endMonth]);
        $summary = $stmt->fetch(PDO::FETCH_ASSOC);

        // นับ delivery แยกตามประเภท
        $stmt = $pdo->prepare("SELECT delivery_method, COUNT(*) as count 
                               FROM orders 
                               WHERE created_at BETWEEN ? AND ?
                               GROUP BY delivery_method");
        $stmt->execute([$startMonth, $endMonth]);
        $deliveryStats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // รายการออเดอร์
        $stmt = $pdo->prepare("SELECT o.id, o.total, o.created_at, o.delivery_method, 
                                      GROUP_CONCAT(oi.name SEPARATOR ', ') as products
                               FROM orders o
                               LEFT JOIN order_items oi ON o.id = oi.order_id
                               WHERE o.created_at BETWEEN ? AND ?
                               GROUP BY o.id
                               ORDER BY o.created_at DESC");
        $stmt->execute([$startMonth, $endMonth]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "mode" => "month",
            "month" => $month,
            "summary" => $summary,
            "delivery" => $deliveryStats,
            "orders" => $orders
        ], JSON_UNESCAPED_UNICODE);

    } else {
        echo json_encode(["status" => "error", "message" => "กรุณาใส่ date=YYYY-MM-DD หรือ month=YYYY-MM"]);
    }

} catch (Exception $e) {
    echo json_encode(["status"=>"error","message"=>$e->getMessage()]);
}
