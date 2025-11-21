<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);
$data = get_json_input();

$required = ['space_id', 'start_time', 'end_time', 'total_amount'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        send_json(['error' => "Field '$field' is required"], 400);
    }
}

$space_id = (int)$data['space_id'];
$start_time = date('Y-m-d H:i:s', strtotime($data['start_time']));
$end_time = date('Y-m-d H:i:s', strtotime($data['end_time']));
$total_amount = (float)$data['total_amount'];

$stmt = $conn->prepare('INSERT INTO bookings (user_id, space_id, start_time, end_time, total_amount) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('iissd', $user['id'], $space_id, $start_time, $end_time, $total_amount);
$stmt->execute();

send_json(['message' => 'Booking added successfully!', 'booking_id' => $conn->insert_id], 201);
