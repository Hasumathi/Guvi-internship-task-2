<?php
// Database configuration for cloud deployment
$host = $_ENV['DB_HOST'] ?? 'localhost';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';
$database = $_ENV['DB_NAME'] ?? 'simple_users_db';

// Create MySQL connection
try {
    $mysqli = new mysqli($host, $username, $password, $database);
    if ($mysqli->connect_error) {
        throw new Exception("Connection failed: " . $mysqli->connect_error);
    }
} catch (Exception $e) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $e->getMessage()]));
}

// Redis configuration (optional for cloud)
$redis = null;
if (extension_loaded('redis')) {
    try {
        $redis = new Redis();
        $redis->connect($_ENV['REDIS_HOST'] ?? 'localhost', $_ENV['REDIS_PORT'] ?? 6379);
    } catch (Exception $e) {
        // Redis is optional, continue without it
        $redis = null;
    }
}
?>
