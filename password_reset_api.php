<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'request') {
    if (empty($data->email)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Email is required."]);
        exit();
    }

    // Check if user exists
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $data->email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store token
        $query = "INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires_at)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':email', $data->email);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':expires_at', $expires_at);
        $stmt->execute();

        // In production, use mail() here. For localhost, we return the link in the response.
        $resetLink = "http://localhost/homfit/reset-password.php?token=" . $token;

        echo json_encode([
            "success" => true, 
            "message" => "Reset link generated (Check console/response for link in dev mode).",
            "debug_link" => $resetLink // REMOVE THIS LINE IN PRODUCTION
        ]);
    } else {
        // Security: Don't reveal if user exists or not
        echo json_encode(["success" => true, "message" => "If an account exists, a reset link has been sent."]);
    }

} elseif ($action === 'reset') {
    if (empty($data->token) || empty($data->password)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Token and password required."]);
        exit();
    }

    // Verify token
    $query = "SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $data->token);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $email = $row['email'];

        // Update password
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        $updateQuery = "UPDATE users SET password = :password WHERE email = :email";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(':password', $password_hash);
        $updateStmt->bindParam(':email', $email);
        
        if ($updateStmt->execute()) {
            // Delete used tokens for this email
            $delQuery = "DELETE FROM password_resets WHERE email = ?";
            $delStmt = $db->prepare($delQuery);
            $delStmt->bindParam(1, $email);
            $delStmt->execute();

            echo json_encode(["success" => true, "message" => "Password updated successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Failed to update password."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Invalid or expired token."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid action."]);
}
?>