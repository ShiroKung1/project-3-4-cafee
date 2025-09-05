<?php
header('Content-Type: application/json');
include 'config.dp.php';

$id = $_POST['id'] ?? 0;
if(!$id) {
    echo json_encode(['status'=>'error','message'=>'ID ไม่ถูกต้อง']);
    exit;
}

// ลบรูปภาพก่อน
$stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if($product) {
    @unlink('../uploads/' . $product['image']);
}

// ลบจากฐานข้อมูล
$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
if($stmt->execute([$id])) {
    echo json_encode(['status'=>'success','message'=>'ลบสินค้าเรียบร้อย']);
} else {
    echo json_encode(['status'=>'error','message'=>'เกิดข้อผิดพลาด']);
}
