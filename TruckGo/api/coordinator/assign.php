<?php
require_once __DIR__ . '/../../config.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'coordinator') {
    sendResponse(false, null, 'Unauthorized - coordinator access only');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, null, 'Invalid request method');
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) sendResponse(false, null, 'Invalid JSON payload');

$shipment_id = intval($data['shipment_id'] ?? 0);
$driver_id = intval($data['driver_id'] ?? 0);

if (!$shipment_id || !$driver_id) {
    sendResponse(false, null, 'shipment_id and driver_id are required');
}

// Verify coordinator exists and get coordinator id
$sql_coord = "SELECT id FROM coordinators WHERE user_id = ?";
$stmt_coord = $conn->prepare($sql_coord);
$stmt_coord->bind_param('i', $user['id']);
$stmt_coord->execute();
$coord_result = $stmt_coord->get_result()->fetch_assoc();
if (!$coord_result) sendResponse(false, null, 'Coordinator profile not found');
$coordinator_id = $coord_result['id'];

// Verify shipment exists and is pending
$sql_check = "SELECT id, status FROM shipments WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param('i', $shipment_id);
$stmt_check->execute();
$sh = $stmt_check->get_result()->fetch_assoc();
if (!$sh) sendResponse(false, null, 'Shipment not found');
if ($sh['status'] !== 'pending') sendResponse(false, null, 'Shipment is not pending');

// Verify driver exists
$sql_driver = "SELECT id, status FROM drivers WHERE id = ?";
$stmt_driver = $conn->prepare($sql_driver);
$stmt_driver->bind_param('i', $driver_id);
$stmt_driver->execute();
$drv = $stmt_driver->get_result()->fetch_assoc();
if (!$drv) sendResponse(false, null, 'Driver not found');

// Assign shipment
$sql_upd = "UPDATE shipments SET driver_id = ?, coordinator_id = ?, status = 'assigned', updated_at = NOW() WHERE id = ?";
$stmt_upd = $conn->prepare($sql_upd);
$stmt_upd->bind_param('iii', $driver_id, $coordinator_id, $shipment_id);
if (!$stmt_upd->execute()) {
    sendResponse(false, null, 'Failed to assign shipment: ' . $stmt_upd->error);
}

// Optionally update driver status to busy
$sql_drv_upd = "UPDATE drivers SET status = 'busy' WHERE id = ?";
$stmt_drv_upd = $conn->prepare($sql_drv_upd);
$stmt_drv_upd->bind_param('i', $driver_id);
$stmt_drv_upd->execute();

sendResponse(true, ['message' => 'Shipment assigned']);

?>
