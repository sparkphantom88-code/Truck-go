<?php
require_once __DIR__ . '/../../config.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'coordinator') {
    sendResponse(false, null, 'Unauthorized - coordinator access only');
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, null, 'Invalid request method');
}

// Fetch drivers
$drivers = [];
$sql_drivers = "SELECT d.id, d.full_name, d.phone, d.license_no, d.vehicle_type, d.plate, d.status, u.username as username FROM drivers d LEFT JOIN users u ON u.id = d.user_id ORDER BY d.full_name ASC";
$res = $conn->query($sql_drivers);
while ($row = $res->fetch_assoc()) {
    $drivers[] = $row;
}

// Fetch clients
$clients = [];
$sql_clients = "SELECT c.id, c.company, c.contact_name, c.contact_phone, c.email, u.username as username FROM clients c LEFT JOIN users u ON u.id = c.user_id ORDER BY c.contact_name ASC";
$res2 = $conn->query($sql_clients);
while ($row = $res2->fetch_assoc()) {
    $clients[] = $row;
}

// Fetch pending shipments counts per client
$pending_by_client = [];
$sql_pending = "SELECT client_id, COUNT(*) as cnt FROM shipments WHERE status = 'pending' GROUP BY client_id";
$res3 = $conn->query($sql_pending);
while ($r = $res3->fetch_assoc()) {
    $pending_by_client[$r['client_id']] = intval($r['cnt']);
}

sendResponse(true, [
    'drivers' => $drivers,
    'clients' => $clients,
    'pending_by_client' => $pending_by_client
]);

?>
