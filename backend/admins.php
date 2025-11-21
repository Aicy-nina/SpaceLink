<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);

if (!$user['is_admin'] && !$user['is_owner']) {
    send_json(['error' => 'Unauthorized'], 403);
}

$result = $conn->query('SELECT id, first_name, second_name, email, phone, national_id, closed, created_at FROM admin_requests ORDER BY created_at DESC');
$requests = [];
while ($row = $result->fetch_assoc()) {
    $row['closed'] = (bool)$row['closed'];
    $requests[] = $row;
}

send_json($requests);


