<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'database.php';

$method = $_SERVER['REQUEST_METHOD'];
session_start();

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($method == 'GET') {
    // Handle "me" alias for current session user
    if ($id == 'me') {
        if (isset($_SESSION['user_id'])) {
            $id = $_SESSION['user_id'];
        } else {
            http_response_code(401);
            echo json_encode(array("message" => "Unauthorized"));
            exit();
        }
    }

    if ($id) {
        // Security Check: Ensure user can only view their own profile (unless admin)
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_id'] != $id && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'))) {
            http_response_code(403);
            echo json_encode(array("message" => "Unauthorized access to user profile."));
            exit();
        }

        // Get specific user
        $query = "SELECT id, name, email, role, avatar, avatar as image, points, created_at FROM users WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            http_response_code(200);
            echo json_encode($row);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "User not found."));
        }
    } else {
        // List all users (for Admin Panel)
        // Security: Only admins can list all users
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
            exit();
        }

        // Pagination parameters
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = ($page - 1) * $limit;

        // Get total count for pagination
        $countQuery = "SELECT COUNT(*) as total FROM users";
        $countStmt = $db->prepare($countQuery);
        $countStmt->execute();
        $totalUsers = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Get paginated users
        $query = "SELECT id, name, email, role, created_at, (SELECT COUNT(*) FROM orders WHERE user_id = users.id) as order_count, (SELECT SUM(total_amount) FROM orders WHERE user_id = users.id) as total_spent FROM users LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(array("customers" => $users, "total" => $totalUsers, "page" => $page, "limit" => $limit));
    }
} elseif ($method == 'DELETE') {
    // Security: Only admins can delete users
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
        exit();
    }

    if ($id) {
        // Prevent deleting self
        if ($id == $_SESSION['user_id']) {
            http_response_code(400);
            echo json_encode(array("success" => false, "message" => "You cannot delete your own account."));
            exit();
        }

        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "User deleted successfully."));
        } else {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to delete user."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "ID is required."));
    }
}
?>