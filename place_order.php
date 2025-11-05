<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['customer']) || !isset($input['items']) || empty($input['items'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid order data']);
    exit;
}

$customer = $input['customer'];
$items = $input['items'];
$totalAmount = $input['total'];

// Validate customer data
if (empty($customer['name']) || empty($customer['phone']) || empty($customer['address'])) {
    echo json_encode(['success' => false, 'message' => 'Customer details are incomplete']);
    exit;
}

$conn = getDBConnection();
$conn->begin_transaction();

try {
    // Check if customer exists, if not create new
    $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE phone = ?");
    $stmt->bind_param("s", $customer['phone']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $customerData = $result->fetch_assoc();
        $customerId = $customerData['customer_id'];
        
        // Update customer info
        $stmt = $conn->prepare("UPDATE customers SET name = ?, address = ? WHERE customer_id = ?");
        $stmt->bind_param("ssi", $customer['name'], $customer['address'], $customerId);
        $stmt->execute();
    } else {
        // Insert new customer
        $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $customer['name'], $customer['phone'], $customer['address']);
        $stmt->execute();
        $customerId = $conn->insert_id;
    }
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, delivery_address, status, estimated_time) VALUES (?, ?, ?, 'preparing', 30)");
    $stmt->bind_param("ids", $customerId, $totalAmount, $customer['address']);
    $stmt->execute();
    $orderId = $conn->insert_id;
    
    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)");
    
    foreach ($items as $item) {
        $stmt->bind_param("iiid", $orderId, $item['id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }
    
    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully',
        'data' => [
            'order_id' => $orderId,
            'customer_id' => $customerId,
            'status' => 'preparing',
            'estimated_time' => 30
        ]
    ]);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Error placing order: ' . $e->getMessage()
    ]);
}

$conn->close();
?>