<?php
require_once 'config.php';

if (!isset($_GET['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Order ID required']);
    exit;
}

$orderId = intval($_GET['order_id']);

$conn = getDBConnection();

try {
    // Get order details
    $sql = "SELECT o.order_id, o.total_amount, o.status, o.estimated_time, o.order_date,
                   c.name as customer_name, c.phone, o.delivery_address
            FROM orders o
            JOIN customers c ON o.customer_id = c.customer_id
            WHERE o.order_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
        exit;
    }
    
    $order = $result->fetch_assoc();
    
    // Get order items
    $sql = "SELECT oi.quantity, oi.price, mi.name
            FROM order_items oi
            JOIN menu_items mi ON oi.item_id = mi.item_id
            WHERE oi.order_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'name' => $row['name'],
            'quantity' => (int)$row['quantity'],
            'price' => (float)$row['price']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => [
            'order_id' => (int)$order['order_id'],
            'total' => (float)$order['total_amount'],
            'status' => $order['status'],
            'estimated_time' => (int)$order['estimated_time'],
            'order_date' => $order['order_date'],
            'customer' => [
                'name' => $order['customer_name'],
                'phone' => $order['phone'],
                'address' => $order['delivery_address']
            ],
            'items' => $items
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error tracking order: ' . $e->getMessage()
    ]);
}

$conn->close();
?>