<?php
ob_start();
// Prevent HTML error output
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Helper to handle file upload
function handleUpload($file, $targetDir = 'uploads/') {
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
    
    // Validate file type
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'glb', 'gltf', 'usdz'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, $allowedExtensions)) {
        return null;
    }

    $filename = uniqid() . '_' . basename($file['name']);
    $targetPath = $targetDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $targetPath;
    }
    return null;
}

try {
    require_once __DIR__ . '/db_connect.php';

    // Ensure notifications table exists
    $conn->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $action = $_GET['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];

    // Role-based Access Control
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        ob_clean();
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized access']);
        exit;
    }

    if ($method === 'GET') {
        switch ($action) {
            case 'dashboard':
                $stats = [];
                
                // Orders Stats
                $stats['total_orders'] = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
                $orders_30d = $conn->query("SELECT COUNT(*) FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
                $prev_orders = $stats['total_orders'] - $orders_30d;
                $stats['orders_growth'] = ($prev_orders > 0) ? round(($orders_30d / $prev_orders) * 100, 1) : 0;

                // Revenue Stats
                $stats['revenue'] = $conn->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?: 0;
                $revenue_30d = $conn->query("SELECT SUM(total_amount) FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn() ?: 0;
                $prev_revenue = $stats['revenue'] - $revenue_30d;
                $stats['revenue_growth'] = ($prev_revenue > 0) ? round(($revenue_30d / $prev_revenue) * 100, 1) : 0;

                // Customer Stats
                $stats['customers'] = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
                $customers_30d = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
                $prev_customers = $stats['customers'] - $customers_30d;
                $stats['customers_growth'] = ($prev_customers > 0) ? round(($customers_30d / $prev_customers) * 100, 1) : 0;

                $stats['low_stock'] = $conn->query("SELECT COUNT(*) FROM products WHERE stock < 5")->fetchColumn();

                $recent_orders = $conn->query("SELECT o.id, u.name as customer, o.total_amount as total, o.status, o.created_at as date FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                
                // Top products based on actual sales
                $top_products = $conn->query("
                    SELECT p.name, p.image, p.price, p.stock, COALESCE(SUM(oi.quantity), 0) as sold 
                    FROM products p 
                    LEFT JOIN order_items oi ON p.id = oi.product_id 
                    GROUP BY p.id, p.name, p.image, p.price, p.stock
                    ORDER BY sold DESC 
                    LIMIT 5
                ")->fetchAll(PDO::FETCH_ASSOC);

                // Recent Activities (Fetched from DB)
                $activities = $conn->query("SELECT id, type, message, created_at as timestamp, is_read FROM notifications ORDER BY created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
                
                $formatted_activities = [];
                foreach($activities as $a) {
                    $formatted_activities[] = [
                        'id' => $a['id'],
                        'type' => $a['type'],
                        'message' => $a['message'],
                        'timestamp' => $a['timestamp'],
                        'unread' => (bool)!$a['is_read']
                    ];
                }

                echo json_encode(['stats' => $stats, 'recent_orders' => $recent_orders, 'top_products' => $top_products, 'notifications' => $formatted_activities]);
                break;

            case 'products':
                $stmt = $conn->query("SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                // Ensure correct data types for frontend
                foreach ($products as &$p) {
                    $p['id'] = (int)$p['id'];
                    $p['price'] = (float)$p['price'];
                    $p['stock'] = (int)$p['stock'];
                    $p['category_id'] = $p['category_id'] ? (int)$p['category_id'] : null;
                }
                echo json_encode($products);
                break;

            case 'orders':
                $stmt = $conn->query("SELECT o.id, o.created_at as date, o.total_amount as total, o.status, u.name as customer, (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
                break;

            case 'categories':
                $stmt = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) as count FROM categories c ORDER BY name");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
                break;
            
            case 'notifications':
                $activities = $conn->query("SELECT id, type, message, created_at as timestamp, is_read FROM notifications ORDER BY created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);
                
                $formatted_activities = [];
                foreach($activities as $a) {
                    $formatted_activities[] = [
                        'id' => $a['id'],
                        'type' => $a['type'],
                        'message' => $a['message'],
                        'timestamp' => $a['timestamp'],
                        'unread' => (bool)!$a['is_read']
                    ];
                }
                echo json_encode($formatted_activities);
                break;

            case 'customers':
                $stmt = $conn->query("SELECT u.id, u.name, u.email, u.created_at as joined, (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as orders, COALESCE((SELECT SUM(total_amount) FROM orders WHERE user_id = u.id), 0) as spent FROM users u WHERE role = 'customer'");
                echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
                break;

            case 'team':
                echo json_encode($conn->query("SELECT * FROM team_members")->fetchAll(PDO::FETCH_ASSOC));
                break;

            case 'promotions':
                echo json_encode($conn->query("SELECT * FROM promotions")->fetchAll(PDO::FETCH_ASSOC));
                break;

            case 'settings':
                $settings = [];
                $stmt = $conn->query("SELECT * FROM settings");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
                echo json_encode($settings);
                break;
        }
    } elseif ($method === 'POST') {
        $type = $_POST['type'] ?? '';
        
        if ($type === 'save_product') {
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'];
            $desc = $_POST['description'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $cat_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            $original_price = !empty($_POST['original_price']) ? $_POST['original_price'] : null;
            $material = $_POST['material'] ?? '';
            $dimensions = $_POST['dimensions'] ?? '';
            $ar_enabled = $_POST['ar_enabled'] ?? 0;

            $imagePath = (isset($_FILES['image']) && $_FILES['image']['error'] === 0) ? handleUpload($_FILES['image']) : null;
            $modelPath = (isset($_FILES['model']) && $_FILES['model']['error'] === 0) ? handleUpload($_FILES['model']) : null;

            if ($id) {
                $sql = "UPDATE products SET name=?, description=?, price=?, stock=?, category_id=?, original_price=?, material=?, dimensions=?, ar_enabled=?";
                $params = [$name, $desc, $price, $stock, $cat_id ?: null, $original_price, $material, $dimensions, $ar_enabled];
                if ($imagePath) { $sql .= ", image=?"; $params[] = $imagePath; }
                if ($modelPath) { $sql .= ", model_src=?"; $params[] = $modelPath; }
                $sql .= " WHERE id=?";
                $params[] = $id;
                $conn->prepare($sql)->execute($params);
            } else {
                $sql = "INSERT INTO products (name, description, price, stock, category_id, original_price, material, dimensions, ar_enabled, image, model_src) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $conn->prepare($sql)->execute([$name, $desc, $price, $stock, $cat_id ?: null, $original_price, $material, $dimensions, $ar_enabled, $imagePath, $modelPath]);
            }
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'delete_product') {
            $conn->prepare("DELETE FROM products WHERE id = ?")->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }

        elseif ($type === 'save_category') {
            $id = $_POST['id'] ?? null;
            $name = $_POST['name'];
            $desc = $_POST['description'];
            $imagePath = (isset($_FILES['image']) && $_FILES['image']['error'] === 0) ? handleUpload($_FILES['image']) : null;
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

            if ($id) {
                $sql = "UPDATE categories SET name=?, slug=?, description=?";
                $params = [$name, $slug, $desc];
                if ($imagePath) { $sql .= ", image=?"; $params[] = $imagePath; }
                $sql .= " WHERE id=?";
                $params[] = $id;
                $conn->prepare($sql)->execute($params);
                // Add Notification
                $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('info', ?, 0)")->execute(["Category '$name' updated"]);
            } else {
                $conn->prepare("INSERT INTO categories (name, slug, description, image) VALUES (?, ?, ?, ?)")->execute([$name, $slug, $desc, $imagePath]);
                // Add Notification
                $conn->prepare("INSERT INTO notifications (type, message, is_read) VALUES ('info', ?, 0)")->execute(["New category '$name' added"]);
            }
            echo json_encode(['success' => true]);
        }

        elseif ($type === 'delete_category') {
            $conn->prepare("DELETE FROM categories WHERE id = ?")->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }

        elseif ($type === 'update_order_status') {
            $conn->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$_POST['status'], $_POST['id']]);
            echo json_encode(['success' => true]);
        }

        elseif ($type === 'restock') {
            $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?")->execute([$_POST['qty'], $_POST['id']]);
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'save_settings') {
            foreach ($_POST as $key => $value) {
                if ($key === 'type') continue;
                if ($key === 'about_story_image' && isset($_FILES['about_story_image'])) continue; // Handled separately if needed
                
                $stmt = $conn->prepare("SELECT id FROM settings WHERE setting_key = ?");
                $stmt->execute([$key]);
                if ($stmt->fetch()) {
                    $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?")->execute([$value, $key]);
                } else {
                    $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)")->execute([$key, $value]);
                }
            }
            // Handle about image specifically if present
            if (isset($_FILES['about_story_image']) && $_FILES['about_story_image']['error'] === 0) {
                $path = handleUpload($_FILES['about_story_image']);
                if ($path) {
                    $key = 'about_story_image';
                    $stmt = $conn->prepare("SELECT id FROM settings WHERE setting_key = ?");
                    $stmt->execute([$key]);
                    if ($stmt->fetch()) {
                        $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?")->execute([$path, $key]);
                    } else {
                        $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)")->execute([$key, $path]);
                    }
                }
            }
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'save_team') {
             $name = $_POST['name'];
             $role = $_POST['role'];
             $imagePath = (isset($_FILES['image']) && $_FILES['image']['error'] === 0) ? handleUpload($_FILES['image']) : null;
             $conn->prepare("INSERT INTO team_members (name, role, image) VALUES (?, ?, ?)")->execute([$name, $role, $imagePath]);
             echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'delete_team') {
            $conn->prepare("DELETE FROM team_members WHERE id = ?")->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'save_promotion') {
            $conn->prepare("INSERT INTO promotions (code, discount_percent) VALUES (?, ?)")->execute([$_POST['code'], $_POST['discount']]);
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'delete_promotion') {
            $conn->prepare("DELETE FROM promotions WHERE id = ?")->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }
        
        elseif ($type === 'delete_customer') {
            // Usually we soft delete or just delete
            // Here we delete by ID, but frontend sends email. Let's fix frontend to send ID or handle email here.
            // Assuming frontend sends ID now or we fetch by email.
            // Let's assume frontend sends ID for safety, or we handle email.
            if (isset($_POST['id'])) {
                $conn->prepare("DELETE FROM users WHERE id = ?")->execute([$_POST['id']]);
            } elseif (isset($_POST['email'])) {
                $conn->prepare("DELETE FROM users WHERE email = ?")->execute([$_POST['email']]);
            }
            echo json_encode(['success' => true]);
        }
        elseif ($type === 'save_admin_profile') {
         $name = $_POST['name'];
         $email = $_POST['email'];
         $password = $_POST['password'];

         // Validate input (you might want more robust validation)
         if (empty($name) || empty($email)) {
             http_response_code(400);
             echo json_encode(['success' => false, 'error' => 'Name and email are required.']);
             exit;
         }

         // Basic email validation
         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
             http_response_code(400);
             echo json_encode(['success' => false, 'error' => 'Invalid email format.']);
             exit;
         }

         $sql = "UPDATE users SET name = ?, email = ?";
         $params = [$name, $email];

         // Update password only if provided
         if (!empty($password)) {
             $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
             $sql .= ", password = ?";
             $params[] = $hashedPassword;
         }

         $sql .= " WHERE id = ?";
         $params[] = $_SESSION['user_id']; // Assuming the admin's ID is stored in the session

         $stmt = $conn->prepare($sql);

         if ($stmt->execute($params)) {
             echo json_encode(['success' => true, 'message' => 'Admin profile updated successfully.']);
         } else {
             http_response_code(500);
             echo json_encode(['success' => false, 'error' => 'Failed to update admin profile.']);
         }
        }
        elseif ($type === 'mark_notifications_read') {
            $conn->query("UPDATE notifications SET is_read = 1");
            echo json_encode(['success' => true]);
        }
        elseif ($type === 'delete_notification') {
            $conn->prepare("DELETE FROM notifications WHERE id = ?")->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($type === 'clear_notifications') {
            $conn->query("DELETE FROM notifications");
            echo json_encode(['success' => true]);
        }
    }
} catch (Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>