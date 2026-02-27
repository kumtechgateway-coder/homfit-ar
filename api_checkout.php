<?php
ob_start();
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

try {
    require_once __DIR__ . '/db_connect.php';

    // Ensure custom_dimensions column exists in order_items
    try {
        $conn->exec("ALTER TABLE order_items ADD COLUMN custom_dimensions VARCHAR(50) DEFAULT NULL");
    } catch (Exception $e) {
        // Column likely exists, ignore error
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Please login to checkout']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $cartItems = $input['items'] ?? [];
        $totalAmount = $input['total'] ?? 0;
        $shippingAddress = $input['shipping_address'] ?? 'Not Provided';
        $paymentMethod = $input['payment_method'] ?? 'Not Specified';
        $pointsUsed = isset($input['points_used']) ? (int)$input['points_used'] : 0;
        $userId = $_SESSION['user_id'];

        if (empty($cartItems)) {
            echo json_encode(['success' => false, 'message' => 'Cart is empty']);
            exit;
        }

        $conn->beginTransaction();

        // Handle Points Redemption
        if ($pointsUsed > 0) {
            $stmtPoints = $conn->prepare("UPDATE users SET points = points - ? WHERE id = ? AND points >= ?");
            $stmtPoints->execute([$pointsUsed, $userId, $pointsUsed]);
            if ($stmtPoints->rowCount() === 0) {
                throw new Exception("Insufficient points balance.");
            }
        }

        // Award Points (1 point per 100 FCFA spent)
        $pointsEarned = floor($totalAmount / 100);

        // Create Order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method, points_used) VALUES (?, ?, 'Pending', ?, ?, ?)");
        $stmt->execute([$userId, $totalAmount, $shippingAddress, $paymentMethod, $pointsUsed]);
        $orderId = $conn->lastInsertId();

        // Create Order Items and Update Stock
        $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase, custom_dimensions) VALUES (?, ?, ?, ?, ?)");
        $stmtStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

        // Add Notification
        $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('order', ?, 0)")->execute(["New order #$orderId received"]);

        foreach ($cartItems as $item) {
            $customDims = isset($item['custom_dimensions']) ? $item['custom_dimensions'] : null;
            $stmtItem->execute([$orderId, $item['id'], $item['quantity'], $item['price'], $customDims]);
            
            $stmtStock->execute([$item['quantity'], $item['id'], $item['quantity']]);
            if ($stmtStock->rowCount() == 0) {
                throw new Exception("Insufficient stock for product: " . $item['name']);
            }
        }

        // Update user points with earned points
        $conn->prepare("UPDATE users SET points = points + ? WHERE id = ?")->execute([$pointsEarned, $userId]);

        $conn->commit();
        echo json_encode(['success' => true, 'order_id' => $orderId]);
    }
} catch (Throwable $e) {
    if (isset($conn) && $conn->inTransaction()) $conn->rollBack();
    ob_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Order failed: ' . $e->getMessage()]);
}
?>