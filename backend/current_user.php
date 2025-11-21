<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$user = require_auth($conn);

send_json([
    'id'          => (int)$user['id'],
    'first_name'  => $user['first_name'],
    'second_name' => $user['second_name'],
    'email'       => $user['email'],
    'phone'       => $user['phone'],
    'national_id' => $user['national_id'],
    'role'        => (bool)$user['is_admin'],
    'owner'       => (bool)$user['is_owner']
]);
