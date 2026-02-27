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

    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';

    if ($method === 'GET') {
        if ($action === 'details') {
            // Fetch user info
            $stmt = $conn->prepare("SELECT name, email, points, profile_image, created_at FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Fetch stats (orders count and total spent)
            $stmt = $conn->prepare("SELECT COUNT(*) as count, SUM(total_amount) as total FROM orders WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $user['orders_count'] = $stats['count'];
            $user['total_spent'] = $stats['total'] ?? 0;
            
            // Calculate Loyalty Tier
            $points = (int)($user['points'] ?? 0);
            $tiers = [
                ['name' => 'Bronze', 'min' => 0],
                ['name' => 'Silver', 'min' => 500],
                ['name' => 'Gold', 'min' => 1000],
                ['name' => 'Platinum', 'min' => 2500]
            ];

            $currentTier = $tiers[0];
            $nextTier = null;

            foreach ($tiers as $i => $tier) {
                if ($points >= $tier['min']) {
                    $currentTier = $tier;
                    $nextTier = isset($tiers[$i + 1]) ? $tiers[$i + 1] : null;
                }
            }

            $user['tier_name'] = $currentTier['name'];
            $user['next_tier_name'] = $nextTier ? $nextTier['name'] : null;
            $user['points_needed'] = $nextTier ? ($nextTier['min'] - $points) : 0;
            $user['tier_progress'] = $nextTier ? round(($points - $currentTier['min']) / ($nextTier['min'] - $currentTier['min']) * 100) : 100;

            echo json_encode($user);
        } elseif ($action === 'orders') {
            // Fetch orders
            $stmt = $conn->prepare("SELECT id, created_at, status, total_amount FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user_id]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        } elseif ($action === 'points_history') {
            $stmt = $conn->prepare("SELECT id, created_at, total_amount, points_used FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user_id]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $history = [];
            foreach ($orders as $order) {
                // Earned (1 point per 100 FCFA)
                $earned = floor($order['total_amount'] / 100);
                if ($earned > 0) {
                    $history[] = [
                        'type' => 'earned',
                        'points' => (int)$earned,
                        'description' => "Earned from Order #" . str_pad($order['id'], 4, '0', STR_PAD_LEFT),
                        'date' => $order['created_at']
                    ];
                }
                // Redeemed
                if ($order['points_used'] > 0) {
                    $history[] = [
                        'type' => 'redeemed',
                        'points' => (int)$order['points_used'],
                        'description' => "Redeemed on Order #" . str_pad($order['id'], 4, '0', STR_PAD_LEFT),
                        'date' => $order['created_at']
                    ];
                }
            }
            echo json_encode($history);
        }
    } elseif ($method === 'POST') {
        if ($action === 'update_profile') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'] ?? '';
            
            $sql = "UPDATE users SET name = ?, email = ?";
            $params = [$name, $email];
            
            if (!empty($password)) {
                $sql .= ", password = ?";
                $params[] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            // Handle Avatar Upload
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                $targetDir = "uploads/";
                if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
                
                $fileName = uniqid() . "_" . basename($_FILES['avatar']['name']);
                $targetPath = $targetDir . $fileName;
                
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
                    $sql .= ", profile_image = ?";
                    $params[] = $targetPath;
                }
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $user_id;
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            // Update session name
            $_SESSION['name'] = $name;
            
            echo json_encode(['success' => true]);
        } elseif ($action === 'redeem_points') {
            $points = (int)$_POST['points'];
            
            $stmt = $conn->prepare("UPDATE users SET points = points - ? WHERE id = ? AND points >= ?");
            $stmt->execute([$points, $user_id, $points]);
            
            if ($stmt->rowCount() > 0) {
                // Add Notification
                $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('info', ?, 0)")->execute(["User " . $_SESSION['name'] . " redeemed $points points"]);
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Insufficient points']);
            }
        }
    }
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>