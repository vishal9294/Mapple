<?php
require_once 'config.php';

$conn = getDBConnection();

try {
    $sql = "SELECT item_id, name, price, category, image_url, is_available 
            FROM menu_items 
            WHERE is_available = 1 
            ORDER BY category, name";
    
    $result = $conn->query($sql);
    
    $menuItems = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $menuItems[] = [
                'id' => (int)$row['item_id'],
                'name' => $row['name'],
                'price' => (float)$row['price'],
                'category' => $row['category'],
                'image' => $row['image_url'],
                'available' => (bool)$row['is_available']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $menuItems
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching menu: ' . $e->getMessage()
    ]);
}

$conn->close();
?>