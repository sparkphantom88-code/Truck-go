<?php
// Database migration - Run this once to add status column
require_once __DIR__ . '/config.php';

// Check if status column exists
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");

if ($result->num_rows == 0) {
    // Add status column
    $sql = "ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Status column added successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add status column: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => true, 'message' => 'Status column already exists']);
}
?>
