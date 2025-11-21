<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$conn = get_db_connection();
$space_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($space_id <= 0) {
    send_json(['error' => 'Space id is required'], 400);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare('SELECT * FROM spaces WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $space_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $space = $result->fetch_assoc();
    if (!$space) {
        send_json(['error' => 'Space not found'], 404);
    }
    $space['hourly_price'] = (float)$space['hourly_price'];
    $space['daily_price'] = (float)$space['daily_price'];
    $space['capacity'] = (int)$space['capacity'];
    $space['availability'] = (bool)$space['availability'];
    $space['special_features'] = decode_special_features($space['special_features']);
    send_json($space);
}

if ($_SERVER['REQUEST_METHOD'] === 'PATCH' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth_user = require_auth($conn);
    $stmt = $conn->prepare('SELECT owner_id FROM spaces WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $space_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $space = $result->fetch_assoc();
    if (!$space) {
        send_json(['error' => 'Space not found'], 404);
    }
    if ((int)$space['owner_id'] !== (int)$auth_user['id']) {
        send_json(['error' => 'Unauthorized'], 403);
    }

    $data = get_json_input();
    if (!$data) {
        send_json(['error' => 'No data provided'], 400);
    }

    $fields = [];
    $values = [];
    $types = '';

    $mapping = [
        'name' => 's',
        'description' => 's',
        'location' => 's',
        'hourly_price' => 'd',
        'daily_price' => 'd',
        'capacity' => 'i',
        'image_url' => 's',
        'availability' => 'i'
    ];

    foreach ($mapping as $field => $type) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            if ($field === 'availability') {
                $values[] = $data[$field] ? 1 : 0;
            } else {
                $values[] = $data[$field];
            }
            $types .= $type;
        }
    }

    if (isset($data['special_features'])) {
        $fields[] = 'special_features = ?';
        $values[] = encode_special_features($data['special_features']);
        $types .= 's';
    }

    if (empty($fields)) {
        send_json(['error' => 'No valid fields to update'], 400);
    }

    $values[] = $space_id;
    $types .= 'i';

    $sql = 'UPDATE spaces SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $stmt->execute();
    send_json(['success' => 'Space updated successfully']);
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $auth_user = require_auth($conn);
    $stmt = $conn->prepare('SELECT owner_id FROM spaces WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $space_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $space = $result->fetch_assoc();
    if (!$space) {
        send_json(['error' => 'Space not found'], 404);
    }
    if ((int)$space['owner_id'] !== (int)$auth_user['id']) {
        send_json(['error' => 'Unauthorized'], 403);
    }
    $delete = $conn->prepare('DELETE FROM spaces WHERE id = ?');
    $delete->bind_param('i', $space_id);
    $delete->execute();
    send_json(['success' => 'Space deleted successfully']);
}

send_json(['error' => 'Method not allowed'], 405);


