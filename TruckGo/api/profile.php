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

if (!$userId) {
    sendResponse(false, null, 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Fetch profile
    if ($userRole === 'driver') {
        $sql = "SELECT u.id, u.username, d.full_name, d.phone, d.license_no, d.vehicle_type, d.plate 
                FROM users u 
                LEFT JOIN drivers d ON u.id = d.user_id 
                WHERE u.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $profile = $result->fetch_assoc();
        
        if ($profile) {
            sendResponse(true, [
                'username' => $profile['username'],
                'fullName' => $profile['full_name'],
                'phone' => $profile['phone'],
                'licenseNo' => $profile['license_no'],
                'vehicleType' => $profile['vehicle_type'],
                'plate' => $profile['plate']
            ]);
        } else {
            sendResponse(false, null, 'Profile not found');
        }
    } elseif ($userRole === 'client') {
        $sql = "SELECT u.id, u.username, c.company, c.contact_name, c.contact_phone, c.email 
                FROM users u 
                LEFT JOIN clients c ON u.id = c.user_id 
                WHERE u.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $profile = $result->fetch_assoc();
        
        if ($profile) {
            sendResponse(true, [
                'username' => $profile['username'],
                'company' => $profile['company'],
                'contactName' => $profile['contact_name'],
                'contactPhone' => $profile['contact_phone'],
                'email' => $profile['email']
            ]);
        } else {
            sendResponse(false, null, 'Profile not found');
        }
    } elseif ($userRole === 'coordinator') {
        $sql = "SELECT u.id, u.username, c.full_name, c.phone, c.region 
                FROM users u 
                LEFT JOIN coordinators c ON u.id = c.user_id 
                WHERE u.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $profile = $result->fetch_assoc();
        
        if ($profile) {
            sendResponse(true, [
                'username' => $profile['username'],
                'fullName' => $profile['full_name'],
                'phone' => $profile['phone'],
                'region' => $profile['region']
            ]);
        } else {
            sendResponse(false, null, 'Profile not found');
        }
    } elseif ($userRole === 'admin') {
        $sql = "SELECT u.id, u.username, u.email FROM users WHERE id = ? AND role = 'admin'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $profile = $result->fetch_assoc();
        
        if ($profile) {
            sendResponse(true, [
                'username' => $profile['username'],
                'email' => $profile['email'],
                'phone' => $profile['phone'] ?? ''
            ]);
        } else {
            sendResponse(false, null, 'Profile not found');
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update profile
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($userRole === 'driver') {
        $fullName = $data['fullName'] ?? '';
        $phone = $data['phone'] ?? '';
        $licenseNo = $data['licenseNo'] ?? '';
        $vehicleType = $data['vehicleType'] ?? '';
        $plate = $data['plate'] ?? '';
        
        $sql = "UPDATE drivers SET full_name = ?, phone = ?, license_no = ?, vehicle_type = ?, plate = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssssi', $fullName, $phone, $licenseNo, $vehicleType, $plate, $userId);
        
        if ($stmt->execute()) {
            sendResponse(true, ['message' => 'Profile updated successfully']);
        } else {
            sendResponse(false, null, 'Update failed: ' . $stmt->error);
        }
    } elseif ($userRole === 'client') {
        $company = $data['company'] ?? '';
        $contactName = $data['contactName'] ?? '';
        $contactPhone = $data['contactPhone'] ?? '';
        $email = $data['email'] ?? '';
        
        $sql = "UPDATE clients SET company = ?, contact_name = ?, contact_phone = ?, email = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssi', $company, $contactName, $contactPhone, $email, $userId);
        
        if ($stmt->execute()) {
            sendResponse(true, ['message' => 'Profile updated successfully']);
        } else {
            sendResponse(false, null, 'Update failed: ' . $stmt->error);
        }
    } elseif ($userRole === 'coordinator') {
        $fullName = $data['fullName'] ?? '';
        $phone = $data['phone'] ?? '';
        $region = $data['region'] ?? '';
        
        $sql = "UPDATE coordinators SET full_name = ?, phone = ?, region = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssi', $fullName, $phone, $region, $userId);
        
        if ($stmt->execute()) {
            sendResponse(true, ['message' => 'Profile updated successfully']);
        } else {
            sendResponse(false, null, 'Update failed: ' . $stmt->error);
        }
    } elseif ($userRole === 'admin') {
        $email = $data['email'] ?? '';
        $phone = $data['phone'] ?? '';
        
        $sql = "UPDATE users SET email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $email, $userId);
        
        if ($stmt->execute()) {
            sendResponse(true, ['message' => 'Profile updated successfully']);
        } else {
            sendResponse(false, null, 'Update failed: ' . $stmt->error);
        }
    }
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
