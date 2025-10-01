<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $db_username, $hashed_password);
            $stmt->fetch();
            
            if (password_verify($password, $hashed_password)) {
                $session_id = uniqid();
                $user_data = json_encode(['id' => $id, 'username' => $db_username]);
                $redis->setex("session:$session_id", 3600, $user_data);
                
                echo json_encode(["success" => true, "message" => "Login successful!", "session_id" => $session_id]);
            } else {
                echo json_encode(["success" => false, "message" => "Incorrect username or password."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "Incorrect username or password."]);
        }
        $stmt->close();
    }
}
$mysqli->close();
?>