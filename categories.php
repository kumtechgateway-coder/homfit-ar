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

if ($method == 'GET') {
    if ($id) {
        // Get single category
        $query = "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c WHERE c.id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($row);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Category not found."));
        }
    } else {
        // List all categories
        $query = "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count FROM categories c ORDER BY c.name ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($categories);
    }
} elseif ($method == 'POST') {
    include_once 'auth_admin.php';
    
    $id = isset($_POST['id']) && !empty($_POST['id']) ? $_POST['id'] : null;
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';

    if (empty($name)) {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "Category name is required."));
        exit();
    }

    // Handle Image Upload
    $image_url = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/categories/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $file_name = uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_url = $target_file;
            }
        }
    }

    try {
        if ($id) {
            // Update
            $query = "UPDATE categories SET name = :name, description = :description";
            if ($image_url) {
                $query .= ", image = :image";
            }
            $query .= " WHERE id = :id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            if ($image_url) {
                $stmt->bindParam(':image', $image_url);
            }
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Category updated."));
            } else {
                throw new Exception("Failed to update category.");
            }
        } else {
            // Create
            $query = "INSERT INTO categories (name, description, image) VALUES (:name, :description, :image)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':image', $image_url);
            
            if ($stmt->execute()) {
                echo json_encode(array("success" => true, "message" => "Category created.", "id" => $db->lastInsertId()));
            } else {
                throw new Exception("Failed to create category.");
            }
        }
    } catch (Exception $e) {
        http_response_code(503);
        echo json_encode(array("success" => false, "message" => "Database error: " . $e->getMessage()));
    }
} elseif ($method == 'DELETE') {
    include_once 'auth_admin.php';
    
    if ($id) {
        $query = "DELETE FROM categories WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id);
        
        if ($stmt->execute()) {
            echo json_encode(array("success" => true, "message" => "Category deleted."));
        } else {
            http_response_code(503);
            echo json_encode(array("success" => false, "message" => "Unable to delete category."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("success" => false, "message" => "ID is required."));
    }
}
?>