<?php
require_once __DIR__ . '/../../config.php';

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

// Ensure status column exists
$statusColumnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($statusColumnCheck->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role");
}

// Get statistics
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $type = $_GET['type'] ?? 'stats';
    
    if ($type === 'stats') {
        // Get user counts
        $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
        $total_drivers = $conn->query("SELECT COUNT(*) as count FROM drivers")->fetch_assoc()['count'];
        $total_clients = $conn->query("SELECT COUNT(*) as count FROM clients")->fetch_assoc()['count'];
        $total_coordinators = $conn->query("SELECT COUNT(*) as count FROM coordinators")->fetch_assoc()['count'];
        $total_shipments = $conn->query("SELECT COUNT(*) as count FROM shipments")->fetch_assoc()['count'];
        
        sendResponse(true, [
            'totalUsers' => $total_users,
            'totalDrivers' => $total_drivers,
            'totalClients' => $total_clients,
            'totalCoordinators' => $total_coordinators,
            'totalShipments' => $total_shipments
        ]);
    } 
    elseif ($type === 'drivers') {
        $sql = "SELECT u.id, u.username, u.status, d.full_name, d.phone, d.license_no, d.vehicle_type, d.status as driver_status 
                FROM users u 
                LEFT JOIN drivers d ON u.id = d.user_id 
                WHERE u.role = 'driver' 
                ORDER BY u.created_at DESC";
        $result = $conn->query($sql);
        $drivers = [];
        
        while ($row = $result->fetch_assoc()) {
            $drivers[] = $row;
        }
        
        sendResponse(true, ['drivers' => $drivers]);
    } 
    elseif ($type === 'clients') {
        $sql = "SELECT u.id, u.username, u.status, c.company, c.contact_name, c.contact_phone, c.email 
                FROM users u 
                LEFT JOIN clients c ON u.id = c.user_id 
                WHERE u.role = 'client' 
                ORDER BY u.created_at DESC";
        $result = $conn->query($sql);
        $clients = [];
        
        while ($row = $result->fetch_assoc()) {
            $clients[] = $row;
        }
        
        sendResponse(true, ['clients' => $clients]);
    } 
    elseif ($type === 'coordinators') {
        $sql = "SELECT u.id, u.username, u.status, c.full_name, c.phone, c.region 
                FROM users u 
                LEFT JOIN coordinators c ON u.id = c.user_id 
                WHERE u.role = 'coordinator' 
                ORDER BY u.created_at DESC";
        $result = $conn->query($sql);
        $coordinators = [];
        
        while ($row = $result->fetch_assoc()) {
            $coordinators[] = $row;
        }
        
        sendResponse(true, ['coordinators' => $coordinators]);
    }
    elseif ($type === 'shipments') {
        $sql = "SELECT s.id, s.external_id, s.pickup, s.delivery, s.status, u.username as driver 
                FROM shipments s 
                LEFT JOIN drivers d ON s.driver_id = d.id 
                LEFT JOIN users u ON d.user_id = u.id 
                ORDER BY s.created_at DESC LIMIT 20";
        $result = $conn->query($sql);
        $shipments = [];
        
        while ($row = $result->fetch_assoc()) {
            $shipments[] = $row;
        }
        
        sendResponse(true, ['shipments' => $shipments]);
    }
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
