<?php
require_once __DIR__ . '/../config.php';

$token = $_GET['token'] ?? $_POST['token'] ?? (getallheaders()['Authorization'] ?? null);
$userId = null;
$userRole = null;

// Extract token from Authorization header
if ($token && strpos($token, 'Bearer ') === 0) {
    $token = substr($token, 7);
}

// Simple token verification
if ($token) {
    $parts = explode('.', $token);
    if (count($parts) == 3) {
        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
        if ($payload) {
            $userId = $payload['id'] ?? null;
            $userRole = $payload['role'] ?? null;
        }
    }
}

if (!$userId || $userRole !== 'admin') {
    sendResponse(false, null, 'Unauthorized - Admin access required');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    $targetUserId = $data['userId'] ?? null;
    
    if (!$targetUserId || $targetUserId == $userId) {
        sendResponse(false, null, 'Invalid user or cannot modify yourself');
    }
    
    if ($action === 'delete') {
        // Delete user and all related data
        $conn->begin_transaction();
        
        try {
            // Get user role first
            $roleResult = $conn->query("SELECT role FROM users WHERE id = $targetUserId");
            $userRow = $roleResult->fetch_assoc();
            $targetRole = $userRow['role'] ?? null;
            
            // Delete role-specific data
            if ($targetRole === 'driver') {
                $conn->query("DELETE FROM drivers WHERE user_id = $targetUserId");
            } elseif ($targetRole === 'client') {
                $conn->query("DELETE FROM clients WHERE user_id = $targetUserId");
            } elseif ($targetRole === 'coordinator') {
                $conn->query("DELETE FROM coordinators WHERE user_id = $targetUserId");
            }
            
            // Delete user
            $result = $conn->query("DELETE FROM users WHERE id = $targetUserId");
            
            if ($conn->affected_rows > 0) {
                $conn->commit();
                sendResponse(true, ['message' => 'User deleted successfully']);
            } else {
                $conn->rollback();
                sendResponse(false, null, 'User not found');
            }
        } catch (Exception $e) {
            $conn->rollback();
            sendResponse(false, null, 'Delete failed: ' . $e->getMessage());
        }
    } 
    elseif ($action === 'restrict') {
        // Add status column if it doesn't exist
        $checkColumn = $conn->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'users' AND COLUMN_NAME = 'status'");
        
        if ($checkColumn->num_rows == 0) {
            $conn->query("ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active'");
        }
        
        // Set user as restricted
        $result = $conn->query("UPDATE users SET status = 'restricted' WHERE id = $targetUserId");
        
        if ($conn->affected_rows > 0) {
            sendResponse(true, ['message' => 'User restricted successfully']);
        } else {
            sendResponse(false, null, 'User not found');
        }
    }
    elseif ($action === 'unrestrict') {
        // Set user as active
        $result = $conn->query("UPDATE users SET status = 'active' WHERE id = $targetUserId");
        
        if ($conn->affected_rows > 0) {
            sendResponse(true, ['message' => 'User unrestricted successfully']);
        } else {
            sendResponse(false, null, 'User not found');
        }
    }
    else {
        sendResponse(false, null, 'Invalid action');
    }
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
