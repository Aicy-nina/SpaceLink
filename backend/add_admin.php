<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$auth = require_auth($conn);

if (!$auth['is_admin'] && !$auth['is_owner']) {
    send_json(['error' => 'Unauthorized'], 403);
}

$data = get_json_input();
$request_id = $data['id'] ?? null;
if (!$request_id) {
    send_json(['error' => 'Request id is required'], 400);
}

$stmt = $conn->prepare('SELECT * FROM admin_requests WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $request_id);
$stmt->execute();
$result = $stmt->get_result();
$request = $result->fetch_assoc();
if (!$request) {
    send_json(['error' => 'Admin request not found'], 404);
}

$check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$check->bind_param('s', $request['email']);
$check->execute();
$existing = $check->get_result()->fetch_assoc();
if ($existing) {
    send_json(['error' => 'User already exists'], 400);
}

$insert = $conn->prepare('INSERT INTO users (first_name, second_name, email, password_hash, phone, national_id, is_admin, is_owner) VALUES (?, ?, ?, ?, ?, ?, 1, 1)');
$insert->bind_param(
    'ssssss',
    $request['first_name'],
    $request['second_name'],
    $request['email'],
    $request['password_hash'],
    $request['phone'],
    $request['national_id']
);
$insert->execute();

send_json(['success' => 'Space owner approved successfully']);


