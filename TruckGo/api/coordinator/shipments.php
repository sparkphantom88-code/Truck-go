<?php
require_once __DIR__ . '/../../config.php';

$user = getCurrentUser();
if (!$user || $user['role'] !== 'coordinator') {
    sendResponse(false, null, 'Unauthorized - coordinator access only');
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get coordinator's id
    $sql_coord = "SELECT id FROM coordinators WHERE user_id = ?";
    $stmt_coord = $conn->prepare($sql_coord);
    $stmt_coord->bind_param('i', $user['id']);
    $stmt_coord->execute();
    $coord_result = $stmt_coord->get_result()->fetch_assoc();

    if (!$coord_result) {
        sendResponse(true, []);
    }

    $coordinator_id = $coord_result['id'];

    // Return shipments assigned to this coordinator, plus any pending shipments
    $sql = "SELECT s.id, s.external_id, s.client_id, s.pickup, s.delivery, s.truck_type, s.weight_lbs, s.status, s.created_at,
                   c.contact_name AS client_name
            FROM shipments s
            LEFT JOIN clients c ON c.id = s.client_id
            WHERE (s.coordinator_id = ?)
               OR (s.status = 'pending')
            ORDER BY s.created_at DESC
            LIMIT 100";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        sendResponse(false, null, 'Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param('i', $coordinator_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $shipments = [];
    while ($row = $result->fetch_assoc()) {
        $shipments[] = $row;
    }

    sendResponse(true, $shipments);
} else {
    sendResponse(false, null, 'Invalid request method');
}

?>
