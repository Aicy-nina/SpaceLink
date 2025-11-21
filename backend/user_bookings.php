<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);

$stmt = $conn->prepare('SELECT b.*, s.name AS space_name FROM bookings b JOIN spaces s ON b.space_id = s.id WHERE b.user_id = ? ORDER BY b.booking_date DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
while ($row = $result->fetch_assoc()) {
    $row['total_amount'] = (float)$row['total_amount'];
    $bookings[] = $row;
}

send_json($bookings);


