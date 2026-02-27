<?php
ob_start();
ini_set('display_errors', 0);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

try {
    require_once __DIR__ . '/db_connect.php';

    $search = $_GET['search'] ?? '';
    $id = $_GET['id'] ?? '';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;
    $category_slug = $_GET['category'] ?? '';

    $query = "
        SELECT 
            p.*, 
            c.slug as category_slug, 
            c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
    ";
    
    $params = [];
    $whereClauses = [];

    if (!empty($id)) {
        $whereClauses[] = "p.id = ?";
        $params[] = $id;
    }

    if (!empty($search)) {
        $whereClauses[] = "(p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if (!empty($category_slug)) {
        $whereClauses[] = "c.slug = ?";
        $params[] = $category_slug;
    }
    
    if (!empty($whereClauses)) {
        $query .= " WHERE " . implode(' AND ', $whereClauses);
    }
    
    $query .= " ORDER BY p.created_at DESC";

    if ($limit > 0) {
        $query .= " LIMIT " . $limit;
    }
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Process data types
    foreach ($products as &$product) {
        $product['id'] = (int)$product['id'];
        $product['price'] = (float)$product['price'];
        $product['original_price'] = $product['original_price'] ? (float)$product['original_price'] : null;
        $product['stock'] = (int)$product['stock'];
        $product['ar_enabled'] = (bool)$product['ar_enabled'];

        $product['discount'] = 0;
        if ($product['original_price'] > $product['price']) {
            $product['discount'] = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
        }
    }
    echo json_encode($products);
} catch(Throwable $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>