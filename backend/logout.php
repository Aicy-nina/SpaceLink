<?php
require_once __DIR__ . '/helpers.php';

// With no server-side sessions, logout is handled fully on the client
send_json(['success' => 'Logged out (client should clear stored user data)'], 200);


