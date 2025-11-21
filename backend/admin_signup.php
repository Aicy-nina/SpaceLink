<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();

$first_name  = trim($_POST['first_name']  ?? '');
$second_name = trim($_POST['second_name'] ?? '');
$email       = trim($_POST['email']       ?? '');
$password    = $_POST['password']    ?? '';
$phone       = preg_replace('/\D+/', '', $_POST['phone'] ?? '');
$national_id = trim($_POST['national_id'] ?? '');

if (!$first_name || !$second_name || !$email || !$password || !$phone || !$national_id) {
    send_json(['error' => 'All fields are required'], 400);
}

if (!validate_phone($phone)) {
    send_json(['error' => 'Phone number must be exactly 10 digits'], 400);
}

// Check existing admin request
$stmt = $conn->prepare('SELECT id FROM admin_requests WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    send_json(['error' => 'Email already registered'], 400);
}
$stmt->close();

// Check existing user
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    send_json(['error' => 'Email already registered'], 400);
}
$stmt->close();

$password_hash = hash_password($password);

$stmt = $conn->prepare('INSERT INTO admin_requests (first_name, second_name, email, password_hash, phone, national_id) VALUES (?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    send_json(['error' => 'Failed to prepare statement: ' . $conn->error], 500);
}

$stmt->bind_param('ssssss', $first_name, $second_name, $email, $password_hash, $phone, $national_id);

if ($stmt->execute()) {
    send_json(['success' => 'Admin request created successfully.'], 201);
} else {
    send_json(['error' => 'Failed to create admin request: ' . $stmt->error], 500);
}


