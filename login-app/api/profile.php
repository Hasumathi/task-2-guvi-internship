<?php
require_once 'config.php';
header('Content-Type: application/json');

// Get session ID from headers
$session_id = isset($_SERVER['HTTP_X_SESSION_ID']) ? $_SERVER['HTTP_X_SESSION_ID'] : '';

// Authenticate session against Redis
$user_data_json = $redis->get("session:$session_id");
if (!$user_data_json) {
    echo json_encode(["success" => false, "message" => "Session expired or invalid. Please log in again."]);
    exit();
}
$user_data = json_decode($user_data_json, true);
$user_id = $user_data['id'];

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Fetch profile data
    $sql = "SELECT username, age, dob, contact FROM users WHERE id = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user) {
            echo json_encode(["success" => true, "data" => $user]);
        } else {
            echo json_encode(["success" => false, "message" => "User not found."]);
        }
        $stmt->close();
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update profile data
    $input = json_decode(file_get_contents('php://input'), true);
    $age = $input['age'];
    $dob = $input['dob'];
    $contact = $input['contact'];
    
    $sql = "UPDATE users SET age = ?, dob = ?, contact = ? WHERE id = ?";
    
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("issi", $age, $dob, $contact, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Profile updated successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Update failed: " . $stmt->error]);
        }
        $stmt->close();
    }
}

$mysqli->close();
?>