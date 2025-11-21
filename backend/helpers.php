<?php

function send_json($data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function hash_password(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

function get_json_input(): array
{
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function validate_phone(string $phone): bool
{
    return preg_match('/^\d{10}$/', $phone) === 1;
}

function getallheaders_lower(): array
{
    $headers = getallheaders();
    $normalized = [];
    foreach ($headers as $key => $value) {
        $normalized[strtolower($key)] = $value;
    }
    return $normalized;
}

function get_authorized_user(mysqli $conn): ?array
{
    $headers = getallheaders_lower();
    $authorization = $headers['authorization'] ?? '';
    if (!preg_match('/Bearer\s+(\d+)/i', $authorization, $matches)) {
        return null;
    }
    $user_id = (int)$matches[1];
    $stmt = $conn->prepare('SELECT id, first_name, second_name, email, phone, national_id, is_admin, is_owner FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

function require_auth(mysqli $conn): array
{
    $user = get_authorized_user($conn);
    if (!$user) {
        send_json(['error' => 'Unauthorized'], 401);
    }
    return $user;
}

function decode_special_features(?string $value): array
{
    if (!$value) {
        return [];
    }
    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : [];
}

function encode_special_features($value): string
{
    if (is_array($value)) {
        return json_encode($value);
    }
    if (is_string($value)) {
        $parts = array_map('trim', explode(',', $value));
        return json_encode(array_values(array_filter($parts, fn($item) => $item !== '')));
    }
    return json_encode([]);
}



