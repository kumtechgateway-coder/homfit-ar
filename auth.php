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

if(isset($data->email) && isset($data->password)) {
    $email = $data->email;
    $password = $data->password;

    // Prepare query
    $query = "SELECT id, name, email, password, role, avatar, points, created_at FROM users WHERE email = ? LIMIT 0,1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $email);
    $stmt->execute();

    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify password
        if(password_verify($password, $row['password'])) {
             session_start();
             $_SESSION['user_id'] = $row['id'];
             $_SESSION['role'] = $row['role'];

             http_response_code(200);
             echo json_encode(array(
                 "success" => true,
                 "message" => "Login successful.",
                 "user" => array(
                     "id" => $row['id'],
                     "name" => $row['name'],
                     "email" => $row['email'],
                     "role" => $row['role'],
                     "avatar" => $row['avatar'],
                     "image" => $row['avatar'],
                     "points" => $row['points'],
                     "created_at" => $row['created_at']
                 )
             ));
        } else {
            http_response_code(401);
            echo json_encode(array("success" => false, "message" => "Invalid password."));
        }
    } else {
        http_response_code(401);
        echo json_encode(array("success" => false, "message" => "User not found."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Incomplete data."));
}
?>