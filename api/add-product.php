<?php
header('Content-Type: application/json; charset=utf-8');
include 'config.dp.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$price = trim($_POST['price'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? ''); // ✅ รับตรง ๆ
$imagePath = null;

if (!$name || !$price || !$description || !$category) {
    echo json_encode(['status'=>'error','message'=>'กรอกข้อมูลไม่ครบ']);
    exit;
}

try {
    // ✅ อัปโหลดไฟล์
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $uploadDir = __DIR__ . '/../products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = uniqid() . '.' . $ext;
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            $imagePath = "products/" . $fileName;
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO products (name, price, description, category, image, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->execute([$name, $price, $description, $category, $imagePath]);

    echo json_encode(['status'=>'success','message'=>'เพิ่มสินค้าสำเร็จ']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
