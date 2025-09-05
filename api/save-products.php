<?php
header('Content-Type: application/json');
include 'config.dp.php'; // ปรับ path ให้ตรงกับไฟล์ config ของคุณ

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$id = $_POST['id'] ?? '';
$name = trim($_POST['name'] ?? '');
$price = trim($_POST['price'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');

if (!$id || !$name || !$price || !$description || !$category) {
    echo json_encode(['status'=>'error','message'=>'กรอกข้อมูลไม่ครบ']);
    exit;
}

try {
    // โหลดข้อมูลเดิม
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) {
        echo json_encode(['status'=>'error','message'=>'ไม่พบสินค้านี้']);
        exit;
    }

    $imagePath = $product['image'] ?? 'products/default.jpg';

    // ตรวจสอบว่ามีไฟล์อัปโหลดใหม่หรือไม่
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $uploadDir = __DIR__ . '/../products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = uniqid() . '.' . $ext;
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            $imagePath = 'products/' . $fileName;
        }
    }

    // อัปเดตสินค้า
    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, category = ?, image = ? WHERE id = ?");
    $stmt->execute([$name, $price, $description, $category, $imagePath, $id]);

    echo json_encode(['status'=>'success','message'=>'อัปเดตสินค้าสำเร็จ']);
} catch (PDOException $e) {
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
?>
