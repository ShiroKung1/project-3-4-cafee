    <?php
    header("Content-Type: application/json; charset=UTF-8");
    require_once "config.dp.php";

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || empty($data['cart'])) {
        echo json_encode(["status"=>"error","message"=>"ไม่มีข้อมูลสินค้า"]);
        exit;
    }

    $method  = $data['method']  ?? null;
    $payment = $data['payment'] ?? null;

    if (!$method || !$payment) {
        echo json_encode(["status"=>"error","message"=>"ข้อมูลการจัดส่งหรือการชำระเงินไม่ครบ"]);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // ✅ คำนวณราคารวม
        $total = 0;
        foreach ($data['cart'] as $item) {
            $price = (float)($item['price'] ?? 0);
            $qty   = (int)($item['qty'] ?? 0);
            $total += $price * $qty;
        }

        // ✅ บันทึกลงตาราง orders
        $stmt = $pdo->prepare("
            INSERT INTO orders (delivery_method, payment_method, total, created_at) 
            VALUES (?,?,?,NOW())
        ");
        $stmt->execute([$method, $payment, $total]);
        $order_id = $pdo->lastInsertId();

        // ✅ บันทึกสินค้าลง order_items (ไม่มี subtotal)
        $stmtItem = $pdo->prepare("
            INSERT INTO order_items 
            (order_id, product_id, name, size, sweet, ice, topping, price, qty) 
            VALUES (?,?,?,?,?,?,?,?,?)
        ");

        foreach ($data['cart'] as $item) {
            $stmtItem->execute([
                $order_id,
                $item['product_id'] ?? null,
                $item['name'] ?? '',
                $item['size'] ?? '-',
                $item['sweet'] ?? '-',
                $item['ice'] ?? '-',
                $item['topping'] ?? '-',
                (float)($item['price'] ?? 0),
                (int)($item['qty'] ?? 0)
            ]);
        }

        $pdo->commit();
        echo json_encode(["status"=>"success","order_id"=>$order_id]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(["status"=>"error","message"=>$e->getMessage()]);
    }
