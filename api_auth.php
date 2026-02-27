<?php
ob_start();
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once __DIR__ . '/db_connect.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Helper to send JSON response
function sendResponse($success, $data = [], $code = 200) {
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success], $data));
    exit;
}

try {
    if ($method === 'POST') {
        // Handle JSON input or Form data
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) $input = $_POST;

        if ($action === 'login') {
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($email) || empty($password)) {
                sendResponse(false, ['message' => 'Email and password are required'], 400);
            }

            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                
                sendResponse(true, ['user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'profile_image' => $user['profile_image']
                ]]);
            } else {
                sendResponse(false, ['message' => 'Invalid email or password'], 401);
            }
        } 
        elseif ($action === 'signup') {
            $name = $input['name'] ?? '';
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                sendResponse(false, ['message' => 'All fields are required'], 400);
            }

            // Check if email exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                sendResponse(false, ['message' => 'Email already registered'], 409);
            }

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer'; // Default role

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword, $role]);
            $userId = $conn->lastInsertId();

            // Add Notification
            $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('info', ?, 0)")->execute(["New customer $name joined"]);

            // Auto login
            $_SESSION['user_id'] = $userId;
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $name;

            sendResponse(true, ['user' => [
                'id' => $userId,
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'profile_image' => 'default-avatar.png'
            ]]);
        }
        elseif ($action === 'logout') {
            session_unset();
            session_destroy();
            sendResponse(true, ['message' => 'Logged out successfully']);
        }
    } 
    elseif ($method === 'GET') {
        if ($action === 'check_session') {
            if (isset($_SESSION['user_id'])) {
                $stmt = $conn->prepare("SELECT id, name, email, role, profile_image, points FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    sendResponse(true, ['isLoggedIn' => true, 'user' => $user]);
                } else {
                    session_destroy();
                    sendResponse(true, ['isLoggedIn' => false]);
                }
            } else {
                sendResponse(true, ['isLoggedIn' => false]);
            }
        }
    }
} catch (Throwable $e) {
    ob_clean();
    sendResponse(false, ['message' => 'Database error: ' . $e->getMessage()], 500);
}
?>