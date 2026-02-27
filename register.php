<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->name) &&
    !empty($data->email) &&
    !empty($data->password)
) {
    // Check if email already exists
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $data->email);
    $stmt->execute();

    if($stmt->rowCount() > 0) {
        http_response_code(409); // Conflict
        echo json_encode(array("success" => false, "message" => "An account with this email already exists."));
        exit();
    }

    // Hash password
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);

    // Create user
    $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $db->prepare($query);

    // Sanitize
    $name = htmlspecialchars(strip_tags($data->name));
    $email = htmlspecialchars(strip_tags($data->email));

    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password_hash);

    if($stmt->execute()) {
        http_response_code(201); // Created
        echo json_encode(array("success" => true, "message" => "User was created."));
    } else {
        http_response_code(503); // Service Unavailable
        echo json_encode(array("success" => false, "message" => "Unable to create user."));
    }
} else {
    http_response_code(400); // Bad Request
    echo json_encode(array("success" => false, "message" => "Incomplete data. Please provide name, email, and password."));
}
?>