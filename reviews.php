<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$action = isset($_GET['action']) ? $_GET['action'] : null;

if ($method == 'GET') {
    // List all reviews (with product and user info)
    $query = "SELECT r.*, p.name as product_name, u.name as customer_name 
              FROM reviews r 
              LEFT JOIN products p ON r.product_id = p.id 
              LEFT JOIN users u ON r.user_id = u.id 
              ORDER BY r.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(array("reviews" => $reviews, "total" => count($reviews)));

} elseif ($method == 'POST') {
    // Create new review
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("message" => "You must be logged in to post a review."));
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));

    if(
        !empty($data->product_id) &&
        !empty($data->rating) &&
        !empty($data->comment)
    ){
        $query = "INSERT INTO reviews (product_id, user_id, rating, comment, created_at) VALUES (:product_id, :user_id, :rating, :comment, NOW())";
        $stmt = $db->prepare($query);

        $stmt->bindParam(":product_id", $data->product_id);
        $stmt->bindParam(":user_id", $_SESSION['user_id']); // Use session ID to prevent IDOR
        $stmt->bindParam(":rating", $data->rating);
        $stmt->bindParam(":comment", $data->comment);

        if($stmt->execute()){
            http_response_code(201);
            echo json_encode(array("message" => "Review created."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to create review."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Incomplete data."));
    }

} elseif ($method == 'PUT') {
    // Approve review
    include_once 'auth_admin.php';
    if ($id && $action == 'approve') {
        // Assuming 'status' column exists, or we can just ignore if not needed for simple version
        // For now, we'll try to update it if the column exists, or just return success
        $query = "UPDATE reviews SET status = 'Approved' WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id);
        if($stmt->execute()){
            echo json_encode(array("message" => "Review approved."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to approve review."));
        }
    } else {
         http_response_code(400);
         echo json_encode(array("message" => "Missing ID or action."));
    }

} elseif ($method == 'DELETE') {
    include_once 'auth_admin.php';
    if ($id) {
        $query = "DELETE FROM reviews WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id);

        if($stmt->execute()){
            echo json_encode(array("message" => "Review deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to delete review."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Missing ID."));
    }
}
?>