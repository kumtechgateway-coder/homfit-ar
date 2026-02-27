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
$search = isset($_GET['search']) ? $_GET['search'] : null;
$top_selling = isset($_GET['top_selling']) ? $_GET['top_selling'] : null;
$low_stock = isset($_GET['low_stock']) ? $_GET['low_stock'] : null;

if ($method == 'GET') {
    if ($id) {
    // Get single product details
    $query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $id);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $row['ar_enabled'] = (bool)$row['ar_enabled'];
        $row['price'] = (float)$row['price'];
        $row['stock'] = (int)$row['stock'];
        $row['original_price'] = $row['original_price'] ? (float)$row['original_price'] : null;
        
        // Fetch reviews
        $reviewQuery = "SELECT r.*, u.name as customer_name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC";
        $reviewStmt = $db->prepare($reviewQuery);
        $reviewStmt->bindParam(1, $id);
        $reviewStmt->execute();
        $reviews = [];
        while ($reviewRow = $reviewStmt->fetch(PDO::FETCH_ASSOC)) {
            $reviews[] = $reviewRow;
        }
        $row['reviews'] = $reviews;

        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Product not found."));
    }
} elseif ($search) {
    // Search products
    $searchTerm = "%{$search}%";
    $query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $searchTerm);
    $stmt->bindParam(2, $searchTerm);
    $stmt->bindParam(3, $searchTerm);
    $stmt->execute();
    
    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $row['ar_enabled'] = (bool)$row['ar_enabled'];
        $row['price'] = (float)$row['price'];
        $products[] = $row;
    }
    echo json_encode($products);
} elseif ($top_selling) {
    // Mock top selling logic (returns last 5 added products)
    $query = "SELECT * FROM products ORDER BY id DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $row['sold_count'] = rand(10, 100); // Mock data for admin dashboard
        $row['revenue'] = $row['price'] * $row['sold_count'];
        $products[] = $row;
    }
    echo json_encode($products);
} elseif ($low_stock) {
    // Low stock logic
    $query = "SELECT * FROM products WHERE stock < 10";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $products = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $products[] = $row;
    }
    echo json_encode($products);
} else {
    // List all products
    $query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products);
}
} elseif ($method == 'POST') {
    include_once 'auth_admin.php';
    
    $id = isset($_POST['id']) && !empty($_POST['id']) ? $_POST['id'] : null;
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : 0;
    
    if (empty($name) || empty($price)) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Name and Price are required."));
        exit();
    }

    // Handle Image Upload
    $image_url = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $file_name = uniqid() . '_img.' . $file_extension;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $file_name)) {
            $image_url = $target_dir . $file_name;
        }
    }

    // Handle 3D Model Upload
    $model_url = null;
    if (isset($_FILES['model']) && $_FILES['model']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/models/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES['model']['name'], PATHINFO_EXTENSION));
        $file_name = uniqid() . '_model.' . $file_extension;
        if (move_uploaded_file($_FILES['model']['tmp_name'], $target_dir . $file_name)) {
            $model_url = $target_dir . $file_name;
        }
    }

    // Prepare data
    $description = $_POST['description'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
    $original_price = !empty($_POST['original_price']) ? $_POST['original_price'] : null;
    $material = $_POST['material'] ?? '';
    $dimensions = $_POST['dimensions'] ?? '';
    $ar_enabled = isset($_POST['ar_enabled']) ? $_POST['ar_enabled'] : 0;

    try {
        if ($id) {
            // Update
            $query = "UPDATE products SET name=:name, description=:description, price=:price, stock=:stock, category_id=:category_id, original_price=:original_price, material=:material, dimensions=:dimensions, ar_enabled=:ar_enabled";
            if ($image_url) $query .= ", image=:image";
            if ($model_url) $query .= ", model_src=:model_src";
            $query .= " WHERE id=:id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
        } else {
            // Create
            $query = "INSERT INTO products (name, description, price, stock, category_id, original_price, material, dimensions, ar_enabled, image, model_src, created_at) VALUES (:name, :description, :price, :stock, :category_id, :original_price, :material, :dimensions, :ar_enabled, :image, :model_src, NOW())";
            $stmt = $db->prepare($query);
            
            // Bind image/model if creating (if null, bind null)
            $stmt->bindParam(':image', $image_url);
            $stmt->bindParam(':model_src', $model_url);
        }

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':stock', $stock);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':original_price', $original_price);
        $stmt->bindParam(':material', $material);
        $stmt->bindParam(':dimensions', $dimensions);
        $stmt->bindParam(':ar_enabled', $ar_enabled);

        // Bind image/model for update only if they exist
        if ($id) {
            if ($image_url) $stmt->bindParam(':image', $image_url);
            if ($model_url) $stmt->bindParam(':model_src', $model_url);
        }

        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Product saved successfully."));
        } else {
            throw new Exception("Failed to save product.");
        }
    } catch (Exception $e) {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
    }
} elseif ($method == 'DELETE') {
    include_once 'auth_admin.php';
    
    if ($id) {
        $query = "DELETE FROM products WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Product deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to delete product."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "ID is required."));
    }
}
?>