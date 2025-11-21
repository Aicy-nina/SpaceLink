<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PATCH' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(['error' => 'Method not allowed'], 405);
}

$conn = get_db_connection();
$auth = require_auth($conn);
if (!$auth['is_admin'] && !$auth['is_owner']) {
    send_json(['error' => 'Unauthorized'], 403);
}

$data = get_json_input();
$id = $data['id'] ?? null;
$closed = isset($data['closed']) ? (bool)$data['closed'] : null;

if (!$id || $closed === null) {
    send_json(['error' => 'id and closed fields are required'], 400);
}

$stmt = $conn->prepare('UPDATE admin_requests SET closed = ? WHERE id = ?');
$closed_int = $closed ? 1 : 0;
$stmt->bind_param('ii', $closed_int, $id);
$stmt->execute();

send_json(['message' => 'Admin status updated successfully']);


