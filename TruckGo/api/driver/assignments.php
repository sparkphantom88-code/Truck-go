<?php
require_once __DIR__ . '/../../config.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'driver') {
    sendResponse(false, null, 'Unauthorized - driver access only');
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get assigned shipments for this driver
    $sql = "SELECT * FROM shipments WHERE driver_id = ? ORDER BY created_at DESC LIMIT 20";
    $stmt = $conn->prepare($sql);
    
    // Get driver's user_id first
    $sql_driver = "SELECT id FROM drivers WHERE user_id = ?";
    $stmt_driver = $conn->prepare($sql_driver);
    $stmt_driver->bind_param('i', $user['id']);
    $stmt_driver->execute();
    $driver_result = $stmt_driver->get_result()->fetch_assoc();
    
    if (!$driver_result) {
        sendResponse(true, []);
    }
    
    $driver_id = $driver_result['id'];
    $stmt->bind_param('i', $driver_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $shipments = [];
    while ($row = $result->fetch_assoc()) {
        $shipments[] = $row;
    }
    
    sendResponse(true, $shipments);
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
