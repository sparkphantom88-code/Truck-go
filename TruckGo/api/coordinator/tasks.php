<?php
require_once __DIR__ . '/../../config.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'coordinator') {
    sendResponse(false, null, 'Unauthorized - coordinator access only');
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get coordination tasks for this coordinator
    $sql = "SELECT * FROM tasks WHERE coordinator_id = ? ORDER BY created_at DESC LIMIT 20";
    $stmt = $conn->prepare($sql);
    
    // Get coordinator's user_id first
    $sql_coord = "SELECT id FROM coordinators WHERE user_id = ?";
    $stmt_coord = $conn->prepare($sql_coord);
    $stmt_coord->bind_param('i', $user['id']);
    $stmt_coord->execute();
    $coord_result = $stmt_coord->get_result()->fetch_assoc();
    
    if (!$coord_result) {
        sendResponse(true, []);
    }
    
    $coordinator_id = $coord_result['id'];
    $stmt->bind_param('i', $coordinator_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    
    sendResponse(true, $tasks);
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
