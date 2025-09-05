<?php
header('Content-Type: application/json; charset=utf-8');
include 'config.dp.php';

// ปิด warning/notice ไม่ให้หลุดไปกับ JSON
ini_set('display_errors', 0);
error_reporting(0);

$id = $_GET['id'] ?? '';

try {
    if ($id) {
        // ดึงสินค้าเดียว
        $stmt = $pdo->prepare("
            SELECT p.id, p.name, p.price, p.description, 
                   p.category, c.name AS category_name, p.image
            FROM products p
            LEFT JOIN categories c ON p.category = c.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // ตรวจสอบรูปภาพ
            $product['image'] = $product['image'] 
                ? "../" . $product['image']   // ตอนนี้ DB เก็บ "products/xxx.jpg"
                : "../products/no-image.png";

            http_response_code(200);
            echo json_encode($product, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'ไม่พบสินค้านี้']);
        }

    } else {
        // ดึงสินค้าทั้งหมด
        $stmt = $pdo->query("
            SELECT p.id, p.name, p.price, p.description, 
                   p.category, c.name AS category_name, p.image
            FROM products p
            LEFT JOIN categories c ON p.category = c.id
            ORDER BY p.id DESC
        ");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // เพิ่ม path รูปภาพเต็มให้แต่ละสินค้า
        foreach ($products as &$p) {
            $p['image'] = $p['image'] 
                ? "../" . $p['image'] 
                : "../products/no-image.png";
        }

        http_response_code(200);
        echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
