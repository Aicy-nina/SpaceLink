<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$conn = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT s.*, u.first_name AS owner_first_name, u.second_name AS owner_second_name FROM spaces s JOIN users u ON s.owner_id = u.id ORDER BY s.created_at DESC');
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
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth_user = require_auth($conn);
    if (!$auth_user['is_owner']) {
        send_json(['error' => 'Only space owners can create spaces'], 403);
    }

    $data = get_json_input();
    $required = ['name', 'description', 'location', 'hourly_price', 'daily_price', 'capacity'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            send_json(['error' => "Field '$field' is required"], 400);
        }
    }

    $special_features = encode_special_features($data['special_features'] ?? []);

    $hourly_price = (float)$data['hourly_price'];
    $daily_price = (float)$data['daily_price'];
    $capacity = (int)$data['capacity'];
    $image_url = $data['image_url'] ?? '';

    $stmt = $conn->prepare('INSERT INTO spaces (name, description, location, hourly_price, daily_price, capacity, image_url, special_features, owner_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param(
        'sssddissi',
        $data['name'],
        $data['description'],
        $data['location'],
        $hourly_price,
        $daily_price,
        $capacity,
        $image_url,
        $special_features,
        $auth_user['id']
    );
    $stmt->execute();

    send_json(['success' => 'Space created successfully', 'id' => $conn->insert_id], 201);
}

send_json(['error' => 'Method not allowed'], 405);


