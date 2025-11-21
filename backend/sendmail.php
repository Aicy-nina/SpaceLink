<?php
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$data = get_json_input();

$first = $data['first_name'] ?? 'Space Owner';
$email = $data['email'] ?? '';

send_json(['message' => "Notification queued for {$first} ({$email})."]);


