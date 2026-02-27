<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array("success" => false, "message" => "Unauthorized. Please login."));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Security: Prevent IDOR by ensuring user can only update their own account
    // unless they are an admin
    if ($id != $_SESSION['user_id'] && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
        http_response_code(403);
        echo json_encode(array("success" => false, "message" => "Forbidden. You cannot update this profile."));
        exit();
    }

    if (empty($id) || empty($name) || empty($email)) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "ID, Name and Email are required."));
        exit();
    }

    // Handle Avatar Upload
    $avatar_url = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/avatars/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $file_name;
            
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target_file)) {
                $avatar_url = "uploads/avatars/" . $file_name;
            }
        }
    }

    try {
        $query = "UPDATE users SET name = :name, email = :email";
        
        if (!empty($password)) {
            $query .= ", password = :password";
        }
        
        if ($avatar_url) {
            $query .= ", avatar = :avatar";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);
        
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hashed_password);
        }
        
        if ($avatar_url) {
            $stmt->bindParam(':avatar', $avatar_url);
        }
        
        if ($stmt->execute()) {
            $response = array("success" => true, "message" => "Profile updated successfully.");
            if ($avatar_url) {
                $response["avatar_url"] = $avatar_url;
            }
            echo json_encode($response);
        } else {
            throw new Exception("Failed to update profile.");
        }
    } catch (Exception $e) {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
    }
} else {
    http_response_code(405);
    echo json_encode(array("success" => false, "message" => "Method not allowed."));
}
?>