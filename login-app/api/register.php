<?php
require_once 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("ss", $username, $hashed_password);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Registration successful!"]);
        } else {
            if ($mysqli->errno == 1062) {
                echo json_encode(["success" => false, "message" => "Username already exists."]);
            } else {
                echo json_encode(["success" => false, "message" => "Something went wrong. Please try again."]);
            }
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $mysqli->error]);
    }
}
$mysqli->close();
?>
