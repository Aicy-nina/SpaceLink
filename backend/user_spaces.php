<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);

$stmt = $conn->prepare('SELECT * FROM spaces WHERE owner_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$spaces = [];
while ($row = $result->fetch_assoc()) {
    $row['hourly_price'] = (float)$row['hourly_price'];
    $row['daily_price'] = (float)$row['daily_price'];
    $row['capacity'] = (int)$row['capacity'];
    $row['availability'] = (bool)$row['availability'];
    $row['special_features'] = decode_special_features($row['special_features']);
    $spaces[] = $row;
}

send_json($spaces);


