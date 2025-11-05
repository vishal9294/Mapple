<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['order_id']) || !isset($input['status'])) {
    echo json_encode(['success' => false, 'message' => 'Order ID and status required']);
    exit;
}

$orderId = intval($input['order_id']);
$status = $input['status'];
$estimatedTime = isset($input['estimated_time']) ? intval($input['estimated_time']) : null;

// Validate status
$validStatuses = ['preparing', 'outfordelivery', 'delivered', 'cancelled'];
if (!in_array($status, $validStatuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

$conn = getDBConnection();

try {
    if ($estimatedTime !== null) {
        $stmt = $conn->prepare("UPDATE orders SET status = ?, estimated_time = ? WHERE order_id = ?");
        $stmt->bind_param("sii", $status, $estimatedTime, $orderId);
    } else {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $status, $orderId);
    }
    
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Order status updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Order not found or no changes made'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error updating order: ' . $e->getMessage()
    ]);
}

$conn->close();
?>