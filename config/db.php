<?php

$databaseUrl = getenv("DATABASE_URL");

if (!$databaseUrl) {
    die("Database configuration is missing.");
}

$db = parse_url($databaseUrl);

$servername = $db['host'];
$username   = rawurldecode($db['user']);
$password   = rawurldecode($db['pass']);
$database   = ltrim($db['path'], '/');
$port       = $db['port'] ?? 3306;

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

?>