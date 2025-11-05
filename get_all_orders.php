<?php
require_once 'config.php';

$conn = getDBConnection();

try {
    // Get all orders with customer details
    $sql = "SELECT o.order_id, o.total_amount, o.status, o.estimated_time, o.order_date, o.delivery_address,
                   c.name as customer_name, c.phone
            FROM orders o
            JOIN customers c ON o.customer_id = c.customer_id
            ORDER BY o.order_date DESC
            LIMIT 100";
    
    $result = $conn->query($sql);
    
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
            'total_amount' => (float)$order['total_amount'],
            'status' => $order['status'],
            'estimated_time' => (int)$order['estimated_time'],
            'order_date' => $order['order_date'],
            'customer_name' => $order['customer_name'],
            'phone' => $order['phone'],
            'delivery_address' => $order['delivery_address'],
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
        'message' => 'Error fetching orders: ' . $e->getMessage()
    ]);
}

$conn->close();
?>