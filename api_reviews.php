<?php
ob_start();
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

try {
    require_once __DIR__ . '/db_connect.php';

    $product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login to review']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$input['product_id'], $_SESSION['user_id'], $input['rating'], $input['comment']]);

        // Add Notification
        $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('message', ?, 0)")->execute(["New review posted by " . $_SESSION['name']]);

        echo json_encode(['success' => true]);
        exit;
    }

    if ($product_id > 0) {
        $stmt = $conn->prepare("
            SELECT r.*, u.name as user_name, u.profile_image
            FROM reviews r 
            LEFT JOIN users u ON r.user_id = u.id 
            WHERE r.product_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$product_id]);
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($reviews);
    } else {
        echo json_encode([]);
    }
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>