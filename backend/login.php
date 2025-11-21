<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$data = get_json_input();

$email    = $data['email']    ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
    send_json(['error' => 'Email and password are required'], 400);
}

$stmt = $conn->prepare('SELECT id, first_name, second_name, email, phone, national_id, password_hash, is_admin, is_owner FROM users WHERE email = ? LIMIT 1');
if (!$stmt) {
    send_json(['error' => 'Failed to prepare statement: ' . $conn->error], 500);
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !verify_password($password, $user['password_hash'])) {
    send_json(['error' => 'Invalid email or password'], 401);
}

// For simplicity, we won't implement JWT here; instead we'll return user info
send_json([
    'token' => (string)$user['id'],
    'user' => [
        'id'          => (int)$user['id'],
        'first_name'  => $user['first_name'],
        'second_name' => $user['second_name'],
        'email'       => $user['email'],
        'phone'       => $user['phone'],
        'national_id' => $user['national_id'],
        'is_admin'    => (bool)$user['is_admin'],
        'is_owner'    => (bool)$user['is_owner'],
    ]
], 200);


