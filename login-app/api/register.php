<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Step 1: Check if the username already exists
    $sql_check = "SELECT id FROM users WHERE username = ?";
    if ($stmt_check = $mysqli->prepare($sql_check)) {
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            // User already exists, return a specific error
            echo json_encode(["success" => false, "message" => "Username already exists. Please choose another one."]);
            $stmt_check->close();
            $mysqli->close();
            exit();
        }
        $stmt_check->close();
    }

    // Step 2: If the username is unique, proceed with registration
    $sql_insert = "INSERT INTO users (username, password) VALUES (?, ?)";
    
    if ($stmt_insert = $mysqli->prepare($sql_insert)) {
        $stmt_insert->bind_param("ss", $username, $hashed_password);
        
        if ($stmt_insert->execute()) {
            echo json_encode(["success" => true, "message" => "Registration successful!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Something went wrong. Please try again."]);
        }
        $stmt_insert->close();
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $mysqli->error]);
    }
}
$mysqli->close();
?>