<?php
header('Content-Type: application/json');

// Database config (change if needed)
$DB_HOST = getenv("DB_HOST") ?: "127.0.0.1";
$DB_NAME = getenv("DB_NAME") ?: "jfc_orders";
$DB_USER = getenv("DB_USER") ?: "root";
$DB_PASS = getenv("DB_PASS") ?: "";
$DB_PORT = getenv("DB_PORT") ?: "3306";

// JSON fallback file
$jsonFile = __DIR__ . '/../storage/orders.json';

// Try DB connection
try {
    $pdo = new PDO("mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_number VARCHAR(20),
        customer_name VARCHAR(255),
        customer_phone VARCHAR(32),
        order_mode VARCHAR(32),
        payment_method VARCHAR(32),
        items TEXT,
        subtotal DECIMAL(10,2),
        gst DECIMAL(10,2),
        total DECIMAL(10,2),
        status VARCHAR(50) DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        completed_at TIMESTAMP NULL
    )");
} catch (Exception $e) {
    $pdo = null; // fallback mode
}

// Helper: load JSON fallback
function loadJson($file) {
    if (!file_exists($file)) return [];
    return json_decode(file_get_contents($file), true) ?: [];
}

// Helper: save JSON fallback
function saveJson($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Read order
    $data = json_decode(file_get_contents("php://input"), true);
    $customer = $data['customer_name'] ?? 'Anonymous';
    $customer_phone = $data['customer_phone'] ?? '';
    $order_mode = $data['order_mode'] ?? '';
    $payment_method = $data['payment_method'] ?? '';
    $items = $data['items'] ?? [];
    $status = 'Pending';

    // Generate order number
    $orderNumber = 'JFC' . mt_rand(100000, 999999);

    // Calculate totals
    $subtotal = 0;
    foreach ($items as $it) {
        $subtotal += ($it['price'] ?? 0) * ($it['quantity'] ?? 1);
    }
    $gst = round($subtotal * 0.18, 2);
    $total = $subtotal + $gst;

    // Build new order object
    $newOrder = [
        "id" => $orderNumber,
        "orderNumber" => $orderNumber,
        "customerName" => $customer,
        "customerPhone" => $customer_phone,
        "orderMode" => $order_mode,
        "paymentMethod" => $payment_method,
        "items" => $items,
        "subtotal" => $subtotal,
        "gst" => $gst,
        "total" => $total,
        "status" => $status,
        "createdAt" => date('Y-m-d H:i:s')
    ];

    if ($pdo) {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_phone, order_mode, payment_method, items, subtotal, gst, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$orderNumber, $customer, $customer_phone, $order_mode, $payment_method, json_encode($items), $subtotal, $gst, $total, $status]);
    } else {
        $orders = loadJson($jsonFile);
        $orders[] = $newOrder;
        saveJson($jsonFile, $orders);
    }

    echo json_encode([
        "success" => true,
        "order" => $newOrder
    ]);
    exit;
}

if ($method === 'GET') {
    if ($pdo) {
        $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($orders as &$o) {
            $o['items'] = json_decode($o['items'], true);
        }
    } else {
        $orders = loadJson($jsonFile);
    }
    echo json_encode([
        "success" => true,
        "orders" => $orders
    ]);
    exit;
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? null;
    $status = $data['status'] ?? null;

    if (!$id || !$status) {
        echo json_encode(["success" => false, "message" => "Missing id or status"]);
        exit;
    }

    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE orders SET status=?, completed_at=IF(?='Completed', NOW(), completed_at) WHERE order_number=?");
        $stmt->execute([$status, $status, $id]);
        echo json_encode(["success" => true, "message" => "Order updated in DB"]);
    } else {
        $orders = loadJson($jsonFile);
        foreach ($orders as &$order) {
            if ($order['orderNumber'] == $id) {
                $order['status'] = $status;
                if ($status === 'Completed') {
                    $order['completedAt'] = date('Y-m-d H:i:s');
                }
            }
        }
        saveJson($jsonFile, $orders);
        echo json_encode(["success" => true, "message" => "Order updated"]);
    }
    exit;
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);