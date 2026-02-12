<?php
// TruckGo Database Configuration
header('Content-Type: application/json');
// Note: In production, replace '*' with your specific domain (e.g., 'https://yourdomain.com')
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'truckgo');
define('JWT_SECRET', 'your_jwt_secret_key_change_this');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]));
}

$conn->set_charset("utf8");

// Helper function to send JSON response
function sendResponse($success, $data = null, $error = null) {
    $response = ['success' => $success];
    if ($data) $response['data'] = $data;
    if ($error) $response['error'] = $error;
    echo json_encode($response);
    exit();
}

// Helper function to create JWT token
function createToken($userId, $username, $role) {
    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
    // Token expires in 24 hours (86400 seconds)
    $payload = json_encode([
        'id' => $userId, 
        'username' => $username, 
        'role' => $role, 
        'iat' => time(),
        'exp' => time() + 86400  // 24-hour expiration
    ]);
    
    $header_encoded = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
    $payload_encoded = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    
    $signature = hash_hmac('sha256', "$header_encoded.$payload_encoded", JWT_SECRET, true);
    $signature_encoded = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    
    return "$header_encoded.$payload_encoded.$signature_encoded";
}

// Helper function to verify JWT token
function verifyToken($token) {
    $parts = explode('.', $token);
    if (count($parts) != 3) return false;
    
    list($header_encoded, $payload_encoded, $signature_encoded) = $parts;
    
    $signature = hash_hmac('sha256', "$header_encoded.$payload_encoded", JWT_SECRET, true);
    $signature_expected = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    
    if ($signature_encoded !== $signature_expected) return false;
    
    $payload = json_decode(base64_decode(strtr($payload_encoded, '-_', '+/')), true);
    return $payload;
}

// Get current user from Authorization header
function getCurrentUser() {
    $headers = getallheaders();
    $auth_header = $headers['Authorization'] ?? '';
    
    if (preg_match('/Bearer\s+(.+)/', $auth_header, $matches)) {
        return verifyToken($matches[1]);
    }
    return null;
}
?>
