<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($method == 'GET') {
    if ($id) {
        // Get single promotion
        $query = "SELECT * FROM promotions WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($row);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Promotion not found."));
        }
    } else {
        // List all promotions
        $query = "SELECT * FROM promotions ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $promotions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($promotions);
    }
} elseif ($method == 'POST') {
    // Create or Update
    include_once 'auth_admin.php';
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->code) && isset($data->discount_percent)) {
        try {
            if (isset($data->id) && !empty($data->id)) {
                // Update
                $query = "UPDATE promotions SET code = :code, discount_percent = :discount, status = :status WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $data->id);
            } else {
                // Create
                $query = "INSERT INTO promotions (code, discount_percent, status, created_at) VALUES (:code, :discount, :status, NOW())";
                $stmt = $db->prepare($query);
            }

            $status = isset($data->status) ? $data->status : 'Active';

            $stmt->bindParam(':code', $data->code);
            $stmt->bindParam(':discount', $data->discount_percent);
            $stmt->bindParam(':status', $status);

            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Promotion saved."));
            } else {
                throw new Exception("Failed to save promotion.");
            }
        } catch (Exception $e) {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Incomplete data."));
    }
} elseif ($method == 'DELETE') {
    include_once 'auth_admin.php';
    if ($id) {
        $query = "DELETE FROM promotions WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Promotion deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to delete promotion."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "ID is required."));
    }
}
?>