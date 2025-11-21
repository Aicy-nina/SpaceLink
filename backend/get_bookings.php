<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$space_id = isset($_GET['space_id']) ? (int)$_GET['space_id'] : 0;
if ($space_id <= 0) {
    send_json(['error' => 'space_id query parameter is required'], 400);
}

$stmt = $conn->prepare('SELECT start_time, end_time FROM bookings WHERE space_id = ?');
$stmt->bind_param('i', $space_id);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

send_json(['bookings' => $bookings]);


