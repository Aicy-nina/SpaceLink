<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);
$data = get_json_input();

$required = ['booking_id', 'amount', 'tax'];
foreach ($required as $field) {
    if (!isset($data[$field])) {
        send_json(['error' => "Field '$field' is required"], 400);
    }
}

$booking_id = (int)$data['booking_id'];

$stmt = $conn->prepare('SELECT id FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $booking_id, $user['id']);
$stmt->execute();
$result = $stmt->get_result();
if (!$result->fetch_assoc()) {
    send_json(['error' => 'Booking not found'], 404);
}

$amount = (float)$data['amount'];
$tax = (float)$data['tax'];

$stmt = $conn->prepare('INSERT INTO payments (booking_id, amount, tax) VALUES (?, ?, ?)');
$stmt->bind_param('idd', $booking_id, $amount, $tax);
$stmt->execute();

send_json(['payment' => ['id' => $conn->insert_id]], 201);


