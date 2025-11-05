<?php
require_once 'config.php';

if (!isset($_GET['phone'])) {
    echo json_encode(['success' => false, 'message' => 'Phone number required']);
    exit;
}

$phone = $_GET['phone'];

$conn = getDBConnection();

try {
    // Get customer ID
    $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => true, 'data' => []]);
        exit;
    }
    
    $customer = $result->fetch_assoc();
    $customerId = $customer['customer_id'];
    
    // Get all orders
    $sql = "SELECT o.order_id, o.total_amount, o.status, o.order_date
            FROM orders o
            WHERE o.customer_id = ?
            ORDER BY o.order_date DESC
            LIMIT 50";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $orders = [];
    while ($order = $result->fetch_assoc()) {
        $orderId = $order['order_id'];
        
        // Get items for this order
        $itemsSql = "SELECT oi.quantity, oi.price, mi.name
                     FROM order_items oi
                     JOIN menu_items mi ON oi.item_id = mi.item_id
                     WHERE oi.order_id = ?";
        
        $itemsStmt = $conn->prepare($itemsSql);
        $itemsStmt->bind_param("i", $orderId);
        $itemsStmt->execute();
        $itemsResult = $itemsStmt->get_result();
        
        $items = [];
        while ($item = $itemsResult->fetch_assoc()) {
            $items[] = [
                'name' => $item['name'],
                'quantity' => (int)$item['quantity'],
                'price' => (float)$item['price']
            ];
        }
        
        $orders[] = [
            'order_id' => (int)$order['order_id'],
            'total' => (float)$order['total_amount'],
            'status' => $order['status'],
            'order_date' => $order['order_date'],
            'items' => $items
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $orders
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching order history: ' . $e->getMessage()
    ]);
}

$conn->close();
?>