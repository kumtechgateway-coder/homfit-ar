<?php
// Disable error display to prevent HTML injection into JSON
ini_set('display_errors', 0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
include_once 'auth_admin.php';
include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

try {
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : null;

if ($method == 'GET') {
    $read_at = isset($_SESSION['notifications_read_at']) ? $_SESSION['notifications_read_at'] : null;
    $cleared_at = isset($_SESSION['notifications_cleared_at']) ? $_SESSION['notifications_cleared_at'] : null;
    
    $notifications = [];
    
    // 1. Low Stock Notifications
    $query = "SELECT name, stock, created_at FROM products WHERE stock < 10 LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $notifications[] = [
            "id" => "stock_" . uniqid(),
            "message" => "Low stock alert: " . $row['name'] . " (" . $row['stock'] . " left)",
            "type" => "warning",
            "created_at" => !empty($row['created_at']) ? $row['created_at'] : date('Y-m-d H:i:s'),
            "is_read" => 0
        ];
    }
    
    // 2. Recent Orders
    $query = "SELECT id, total_amount, created_at FROM orders ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $notifications[] = [
            "id" => "order_" . $row['id'],
            "message" => "New order #ORD-" . str_pad($row['id'], 4, '0', STR_PAD_LEFT) . " received (" . number_format($row['total_amount']) . " FCFA)",
            "type" => "success",
            "created_at" => !empty($row['created_at']) ? $row['created_at'] : date('Y-m-d H:i:s'),
            "is_read" => 0
        ];
    }
    
    // 3. New Customers
    $query = "SELECT name, created_at FROM users ORDER BY created_at DESC LIMIT 3";
    $stmt = $db->prepare($query);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $notifications[] = [
            "id" => "user_" . uniqid(),
            "message" => "New customer registered: " . $row['name'],
            "type" => "info",
            "created_at" => !empty($row['created_at']) ? $row['created_at'] : date('Y-m-d H:i:s'),
            "is_read" => 0
        ];
    }
    
    // Filter and apply read status
    $final_notifications = [];
    foreach ($notifications as $n) {
        // Skip cleared notifications
        if ($cleared_at && $n['created_at'] <= $cleared_at) {
            continue;
        }
        
        // Mark as read if older than read_at timestamp
        if ($read_at && $n['created_at'] <= $read_at) {
            $n['is_read'] = 1;
        }
        $final_notifications[] = $n;
    }
    
    // Sort by date desc
    usort($final_notifications, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    echo json_encode($final_notifications);

} elseif ($method == 'POST' && $action == 'read_all') {
    $_SESSION['notifications_read_at'] = date('Y-m-d H:i:s');
    echo json_encode(["success" => true, "message" => "All notifications marked as read"]);

} elseif ($method == 'DELETE' && $action == 'clear_all') {
    $_SESSION['notifications_cleared_at'] = date('Y-m-d H:i:s');
    echo json_encode(["success" => true, "message" => "Notifications cleared"]);
}
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Notification error: " . $e->getMessage()]);
}
?>