<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;
    $items = isset($_GET['items']) ? $_GET['items'] : null;
    $recent = isset($_GET['recent']) ? $_GET['recent'] : null;

    if ($id && $items) {
        // Security Check: Verify ownership or admin status
        $checkQuery = "SELECT user_id FROM orders WHERE id = ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(1, $id);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            $orderOwner = $checkStmt->fetch(PDO::FETCH_ASSOC)['user_id'];
            if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $orderOwner && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
                http_response_code(403);
                echo json_encode(array("message" => "Unauthorized access to order items."));
                exit();
            }
        }

        // Get items for a specific order
        $query = "SELECT oi.*, p.name as product_name, p.image as product_image 
                  FROM order_items oi 
                  LEFT JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Map price for admin.js expectation
        foreach ($order_items as &$item) {
            $item['price_at_purchase'] = $item['price'];
        }
        
        echo json_encode($order_items);
    } elseif ($id) {
        // Get single order details
        $query = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Security Check: Verify ownership or admin status
            if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $row['user_id'] && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
                http_response_code(403);
                echo json_encode(array("message" => "Unauthorized access to order details."));
                exit();
            }

            if (!isset($row['order_id']) || empty($row['order_id'])) {
                $row['order_id'] = '#ORD-' . str_pad($row['id'], 4, '0', STR_PAD_LEFT);
            }
            
            // Get item count
            $countQuery = "SELECT SUM(quantity) as count FROM order_items WHERE order_id = ?";
            $countStmt = $db->prepare($countQuery);
            $countStmt->bindParam(1, $id);
            $countStmt->execute();
            $countRow = $countStmt->fetch(PDO::FETCH_ASSOC);
            $row['items_count'] = $countRow['count'] ? $countRow['count'] : 0;

            echo json_encode($row);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Order not found."));
        }
    } elseif ($user_id) {
        // Security Check: Users can only list their own orders
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $user_id && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
            http_response_code(403);
            echo json_encode(array("message" => "Unauthorized access to user orders."));
            exit();
        }

        // Get orders for a specific user
        $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($orders as &$order) {
            $order['order_id'] = '#ORD-' . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
        }
        
        echo json_encode($orders);
    } elseif ($recent) {
        // Security: Only admins can get recent orders for dashboard
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
            exit();
        }
        // Get recent orders
        $query = "SELECT o.*, u.name as customer_name 
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC LIMIT 5";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($orders as &$order) {
            $order['order_id'] = '#ORD-' . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
        }
        
        echo json_encode($orders);
    } else {
        // List all orders
        // Security: Only admins can list all orders
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
            exit();
        }
        $query = "SELECT o.*, u.name as customer_name 
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($orders as &$order) {
            $order['order_id'] = '#ORD-' . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
            
            $countQuery = "SELECT SUM(quantity) as count FROM order_items WHERE order_id = ?";
            $countStmt = $db->prepare($countQuery);
            $countStmt->bindParam(1, $order['id']);
            $countStmt->execute();
            $countRow = $countStmt->fetch(PDO::FETCH_ASSOC);
            $order['items_count'] = $countRow['count'] ? $countRow['count'] : 0;
        }
        
        echo json_encode(array("orders" => $orders, "total" => count($orders)));
    }
} elseif ($method == 'POST') {
    // Security Check: Require login
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(array("success" => false, "message" => "Authentication required."));
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));

    // Force user_id from session to prevent spoofing
    $data->user_id = $_SESSION['user_id'];

    if (
        isset($data->user_id) &&
        isset($data->total_amount) &&
        isset($data->items) &&
        is_array($data->items)
    ) {
        try {
            $db->beginTransaction();

            $query = "INSERT INTO orders (user_id, total_amount, status, payment_method, shipping_address, created_at) VALUES (?, ?, 'Pending', ?, ?, NOW())";
            $stmt = $db->prepare($query);
            
            $payment_method = isset($data->payment_method) ? $data->payment_method : 'Cash on Delivery';
            $shipping_address = isset($data->shipping_address) ? $data->shipping_address : '';
            
            $stmt->bindParam(1, $data->user_id);
            $stmt->bindParam(2, $data->total_amount);
            $stmt->bindParam(3, $payment_method);
            $stmt->bindParam(4, $shipping_address);
            
            if ($stmt->execute()) {
                $order_id = $db->lastInsertId();

                $itemQuery = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $itemStmt = $db->prepare($itemQuery);

                foreach ($data->items as $item) {
                    $itemStmt->bindParam(1, $order_id);
                    $itemStmt->bindParam(2, $item->product_id);
                    $itemStmt->bindParam(3, $item->quantity);
                    $itemStmt->bindParam(4, $item->price);
                    $itemStmt->execute();
                }

                $db->commit();
                
                http_response_code(201);
                echo json_encode(array("success" => true, "message" => "Order placed successfully.", "order_id" => $order_id));
            } else {
                throw new Exception("Unable to create order.");
            }
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to place order. " . $e->getMessage()));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Incomplete data."));
    }
}
?>