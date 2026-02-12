<?php
require_once __DIR__ . '/../../config.php';

$headers = function_exists('getallheaders') ? getallheaders() : [];
$authHeader = $headers['Authorization'] ?? ($headers['authorization'] ?? null);
$token = $_GET['token'] ?? $_POST['token'] ?? $authHeader;
$userId = null;

// Extract token from Authorization header if prefixed with Bearer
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
        }
    }
}

if (!$userId) {
    sendResponse(false, null, 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get shipments for this client
    $sql_client = "SELECT id FROM clients WHERE user_id = ?";
    $stmt_client = $conn->prepare($sql_client);
    $stmt_client->bind_param('i', $userId);
    $stmt_client->execute();
    $client_result = $stmt_client->get_result()->fetch_assoc();
    
    if (!$client_result) {
        sendResponse(true, []);
    }
    
    $client_id = $client_result['id'];
    
    $sql = "SELECT id, external_id, pickup, delivery, truck_type, weight_lbs, status, created_at FROM shipments WHERE client_id = ? ORDER BY created_at DESC LIMIT 20";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $client_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $shipments = [];
    while ($row = $result->fetch_assoc()) {
        $shipments[] = $row;
    }
    
    sendResponse(true, $shipments);
} 
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new shipment request
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        sendResponse(false, null, 'Invalid JSON payload');
    }
    
    // Get client's client_id
    $sql_client = "SELECT id FROM clients WHERE user_id = ?";
    $stmt_client = $conn->prepare($sql_client);
    $stmt_client->bind_param('i', $userId);
    $stmt_client->execute();
    $client_result = $stmt_client->get_result()->fetch_assoc();
    
    if (!$client_result) {
        sendResponse(false, null, 'Client profile not found');
    }
    
    $client_id = $client_result['id'];
    $pickup = $data['pickup'] ?? '';
    $delivery = $data['delivery'] ?? '';
    $distance = intval($data['distance'] ?? 0);
    $weight = intval($data['weight'] ?? 0);
    $cargoType = $data['cargoType'] ?? '';
    $description = $data['description'] ?? '';
    $fragile = !empty($data['fragile']) ? 1 : 0;
    $temperature = !empty($data['temperature']) ? 1 : 0;
    $truckType = $data['truckType'] ?? '';
    $urgency = $data['urgency'] ?? 'standard';
    
    // Generate external ID
    $external_id = 'SHP-' . strtoupper(substr(md5(microtime()), 0, 8));
    
        $sql = "INSERT INTO shipments (external_id, client_id, pickup, delivery, truck_type, weight_lbs, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
        sendResponse(false, null, 'Prepare failed: ' . $conn->error);
        }

        // types: s=string, i=int -> external_id(s), client_id(i), pickup(s), delivery(s), truck_type(s), weight_lbs(i)
        $stmt->bind_param('sisssi', $external_id, $client_id, $pickup, $delivery, $truckType, $weight);
    
    if ($stmt->execute()) {
        $shipment_id = $conn->insert_id;
        
        // Store additional details in a notes field or create a separate table
        // For now, we'll update with truck_type
        $sql_update = "UPDATE shipments SET truck_type = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param('si', $truckType, $shipment_id);
        $stmt_update->execute();
        
        sendResponse(true, [
            'id' => $shipment_id,
            'external_id' => $external_id,
            'status' => 'pending',
            'message' => 'Shipment request created successfully'
        ]);
    } else {
        sendResponse(false, null, 'Failed to create shipment: ' . $stmt->error);
    }
} else {
    sendResponse(false, null, 'Invalid request method');
}
?>
