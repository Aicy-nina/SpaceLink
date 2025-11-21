<?php
require_once __DIR__ . '/config.php';

function get_db_connection(): mysqli
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'Database connection failed: ' . $conn->connect_error
        ]);
        exit;
    }

    // Set charset
    $conn->set_charset('utf8mb4');

    return $conn;
}


