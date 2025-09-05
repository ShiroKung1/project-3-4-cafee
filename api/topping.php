<?php
header('Content-Type: application/json; charset=UTF-8');

// ✅ Allow CORS
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// ✅ Handle preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'config.dp.php';


$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $result = $pdo->query("SELECT * FROM toppings ORDER BY id DESC");
            $toppings = $result->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status'=>1, 'data'=>$toppings]);
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $name = trim($data['name'] ?? '');
            $price = floatval($data['price'] ?? 0);

            if ($name !== '' && $price > 0) {
                $stmt = $pdo->prepare("INSERT INTO toppings (name, price) VALUES (?, ?)");
                $stmt->execute([$name, $price]);
                echo json_encode(['status'=>1, 'message'=>'เพิ่มท็อปปิ้งเรียบร้อย']);
            } else {
                echo json_encode(['status'=>0, 'message'=>'กรุณากรอกข้อมูลให้ถูกต้อง']);
            }
            break;

        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $id = intval($data['id'] ?? 0);
            $name = trim($data['name'] ?? '');
            $price = floatval($data['price'] ?? 0);

            if ($id && $name !== '' && $price > 0) {
                $stmt = $pdo->prepare("UPDATE toppings SET name=?, price=? WHERE id=?");
                $stmt->execute([$name, $price, $id]);
                echo json_encode(['status'=> $stmt->rowCount() ? 1 : 0,
                                  'message'=> $stmt->rowCount() ? 'แก้ไขเรียบร้อย' : 'ไม่พบข้อมูล']);
            } else {
                echo json_encode(['status'=>0, 'message'=>'ข้อมูลไม่ครบหรือไม่ถูกต้อง']);
            }
            break;

        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            $id = intval($data['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("DELETE FROM toppings WHERE id=?");
                $stmt->execute([$id]);
                echo json_encode(['status'=> $stmt->rowCount() ? 1 : 0,
                                  'message'=> $stmt->rowCount() ? 'ลบเรียบร้อย' : 'ไม่พบข้อมูล']);
            } else {
                echo json_encode(['status'=>0,'message'=>'ID ไม่ถูกต้อง']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['status'=>0,'message'=>'Method not allowed']);
    }
} catch (PDOException $e) {
    echo json_encode(['status'=>0,'message'=>'DB Error: '.$e->getMessage()]);
}
