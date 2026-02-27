<?php
session_start(); // Keep session start for GET, as it's public
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Fetch all settings
    $query = "SELECT setting_key, setting_value FROM settings";
    
    try {
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $settings = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        echo json_encode($settings);
    } catch (Exception $e) {
        echo json_encode(array());
    }
} elseif ($method == 'POST' || $method == 'PUT') {
    // Security: Only admins can update settings
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
        exit();
    }

    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!empty($data)) {
        try {
            $db->beginTransaction();
            
            $query = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) 
                      ON DUPLICATE KEY UPDATE setting_value = :value";
            $stmt = $db->prepare($query);
            
            foreach ($data as $key => $value) {
                $stmt->bindValue(':key', $key);
                $stmt->bindValue(':value', $value);
                $stmt->execute();
            }
            
            $db->commit();
            echo json_encode(array("success" => true, "message" => "Settings updated."));
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to update settings."));
        }
    } else {
        echo json_encode(array("success" => true, "message" => "No changes made."));
    }
}
?>