<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($data['username'] ?? '');
    $password = trim($data['password'] ?? '');
    
    if (!$username || !$password) {
        sendResponse(false, null, 'Username and password required');
    }
    
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        sendResponse(false, null, 'Database error: ' . $conn->error);
    }
    
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        sendResponse(false, null, 'Invalid username or password');
    }
    
    $user = $result->fetch_assoc();
    
    if (!password_verify($password, $user['password'])) {
        sendResponse(false, null, 'Invalid username or password');
    }
    
    $token = createToken($user['id'], $user['username'], $user['role']);
    sendResponse(true, ['token' => $token, 'user' => ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']]]);
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
