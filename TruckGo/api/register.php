<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($data['username'] ?? '');
    $password = trim($data['password'] ?? '');
    $role = trim($data['role'] ?? 'client');
    
    if (!$username || !$password) {
        sendResponse(false, null, 'Username and password required');
    }
    
    if (strlen($password) < 4) {
        sendResponse(false, null, 'Password must be at least 4 characters');
    }
    
    // Admin role validation
    if ($role === 'admin') {
        $adminCode = trim($data['adminCode'] ?? '');
        $correctCode = 'TRUCKGO_ADMIN_2024'; // Change this to your secret code
        
        if ($adminCode !== $correctCode) {
            sendResponse(false, null, 'Invalid admin code');
        }
    }
    
    // Check if username exists
    $sql_check = "SELECT id FROM users WHERE username = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param('s', $username);
    $stmt_check->execute();
    
    if ($stmt_check->get_result()->num_rows > 0) {
        sendResponse(false, null, 'Username already exists');
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert user
    $sql_insert = "INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, NOW())";
    $stmt_insert = $conn->prepare($sql_insert);
    
    if (!$stmt_insert) {
        sendResponse(false, null, 'Database error: ' . $conn->error);
    }
    
    $stmt_insert->bind_param('sss', $username, $hashed_password, $role);
    
    if ($stmt_insert->execute()) {
        $user_id = $conn->insert_id;
        
        // Insert profile data based on role
        if ($role === 'driver' && isset($data['profile'])) {
            $profile = $data['profile'];
            $fullName = $profile['fullName'] ?? '';
            $phone = $profile['phone'] ?? '';
            $licenseNo = $profile['driver']['licenseNo'] ?? '';
            $vehicleType = $profile['driver']['vehicleType'] ?? '';
            $plate = $profile['driver']['plate'] ?? '';
            
            $sql_driver = "INSERT INTO drivers (user_id, full_name, phone, license_no, vehicle_type, plate) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_driver = $conn->prepare($sql_driver);
            $stmt_driver->bind_param('isssss', $user_id, $fullName, $phone, $licenseNo, $vehicleType, $plate);
            $stmt_driver->execute();
        } elseif ($role === 'client' && isset($data['profile'])) {
            $profile = $data['profile'];
            $company = $profile['company'] ?? '';
            $contact_name = $profile['contactName'] ?? '';
            $contact_phone = $profile['contactPhone'] ?? '';
            $email = $profile['email'] ?? '';
            
            $sql_client = "INSERT INTO clients (user_id, company, contact_name, contact_phone, email) VALUES (?, ?, ?, ?, ?)";
            $stmt_client = $conn->prepare($sql_client);
            $stmt_client->bind_param('issss', $user_id, $company, $contact_name, $contact_phone, $email);
            $stmt_client->execute();
        } elseif ($role === 'coordinator' && isset($data['profile'])) {
            $profile = $data['profile'];
            $full_name = $profile['fullName'] ?? '';
            $phone = $profile['phone'] ?? '';
            $region = $profile['region'] ?? '';
            
            $sql_coord = "INSERT INTO coordinators (user_id, full_name, phone, region) VALUES (?, ?, ?, ?)";
            $stmt_coord = $conn->prepare($sql_coord);
            $stmt_coord->bind_param('isss', $user_id, $full_name, $phone, $region);
            $stmt_coord->execute();
        }
        
        sendResponse(true, ['id' => $user_id, 'username' => $username, 'role' => $role]);
    } else {
        sendResponse(false, null, 'Registration failed: ' . $stmt_insert->error);
    }
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
