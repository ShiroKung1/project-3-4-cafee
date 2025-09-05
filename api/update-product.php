<?php
header('Content-Type: application/json');
include_once 'config.dp.php';

// ตรวจสอบ method
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

// รับค่าจากฟอร์ม
$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? '';
$price = $_POST['price'] ?? 0;
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? '';

// เช็ค id
if(!$id){
    echo json_encode(['status'=>'error','message'=>'ไม่พบ ID สินค้า']);
    exit;
}

// อัปเดตรูปภาพถ้ามี
$imagePath = '';
if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
    $fileName = time() . '_' . basename($_FILES['image']['name']);
    $targetDir = '../product/';
    $targetFile = $targetDir . $fileName;

    if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
        $imagePath = 'products/' . $fileName;
    } else {
        echo json_encode(['status'=>'error','message'=>'อัปโหลดรูปภาพล้มเหลว']);
        exit;
    }
}

try {
    if($imagePath){
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, category=?, image=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $category, $imagePath, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, category=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $category, $id]);
    }
    echo json_encode(['status'=>'success','message'=>'แก้ไขสินค้าสำเร็จ']);
} catch(PDOException $e){
    echo json_encode(['status'=>'error','message'=>'เกิดข้อผิดพลาด: '.$e->getMessage()]);
}

$pdo = null;
?>
