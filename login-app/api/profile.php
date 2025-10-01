<?php
require_once 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $user_id = $_GET['user_id'] ?? null;
    
    if ($user_id) {
        $sql = "SELECT id, username, age, dob, contact, created_at FROM users WHERE id = ?";
        
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($user = $result->fetch_assoc()) {
                echo json_encode(["success" => true, "user" => $user]);
            } else {
                echo json_encode(["success" => false, "message" => "User not found."]);
            }
            $stmt->close();
        }
    } else {
        echo json_encode(["success" => false, "message" => "User ID required."]);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $age = $_POST['age'] ?? null;
    $dob = $_POST['dob'] ?? null;
    $contact = $_POST['contact'] ?? null;
    
    $sql = "UPDATE users SET age = ?, dob = ?, contact = ? WHERE id = ?";
    
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("issi", $age, $dob, $contact, $user_id);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Profile updated successfully!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update profile."]);
        }
        $stmt->close();
    }
}
$mysqli->close();
?>
