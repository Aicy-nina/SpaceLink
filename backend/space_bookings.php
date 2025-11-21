<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);
if (!$user['is_owner'] && !$user['is_admin']) {
    send_json(['error' => 'Unauthorized'], 403);
}

$space_id = isset($_GET['space_id']) ? (int)$_GET['space_id'] : 0;
if ($space_id <= 0) {
    send_json(['error' => 'space_id query parameter is required'], 400);
}

$stmt = $conn->prepare('SELECT b.*, u.first_name, u.second_name, u.email FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.space_id = ? ORDER BY b.booking_date DESC');
$stmt->bind_param('i', $space_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
while ($row = $result->fetch_assoc()) {
    $row['total_amount'] = (float)$row['total_amount'];
    $bookings[] = $row;
}

send_json($bookings);


