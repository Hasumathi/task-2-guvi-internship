<?php
// Database credentials
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'simple_users_db');

// Redis settings
define('REDIS_SERVER', '127.0.0.1');
define('REDIS_PORT', 6379);

// Create a new MySQLi connection
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($mysqli->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $mysqli->connect_error]));
}

// Create a new Redis client instance
$redis = new Redis();

try {
    $redis->connect(REDIS_SERVER, REDIS_PORT);
} catch (RedisException $e) {
    die(json_encode(["success" => false, "message" => "Redis connection failed: " . $e->getMessage()]));
}
?>