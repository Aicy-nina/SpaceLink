<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$auth_user = require_auth($conn);

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($user_id <= 0 || $user_id !== (int)$auth_user['id']) {
    send_json(['error' => 'Unauthorized access'], 403);
}

$data = get_json_input();
if (!$data) {
    send_json(['error' => 'No data provided'], 400);
}

$fields = [];
$values = [];
$allowed = ['first_name', 'second_name', 'email', 'phone'];

foreach ($allowed as $field) {
    if (isset($data[$field])) {
        if ($field === 'phone') {
            $phone = preg_replace('/\D+/', '', $data[$field]);
            if (!validate_phone($phone)) {
                send_json(['error' => 'Phone number must be exactly 10 digits'], 400);
            }
            $fields[] = "$field = ?";
            $values[] = $phone;
        } else {
            $fields[] = "$field = ?";
            $values[] = trim($data[$field]);
        }
    }
}

if (empty($fields)) {
    send_json(['error' => 'No valid fields to update'], 400);
}

$values[] = $user_id;
$placeholders = implode(', ', $fields);
$stmt = $conn->prepare("UPDATE users SET $placeholders WHERE id = ?");

$types = str_repeat('s', count($fields)) . 'i';
$stmt->bind_param($types, ...$values);
$stmt->execute();

send_json(['success' => 'User updated successfully']);


