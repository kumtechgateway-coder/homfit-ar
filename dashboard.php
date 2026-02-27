<?php
include_once 'auth_admin.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

include_once 'database.php';

$database = new Database();
$db = $database->getConnection();

// Helper function for growth calculation
function calculateGrowth($current, $previous) {
    if ($previous == 0) {
        return $current > 0 ? 100 : 0;
    }
    return round((($current - $previous) / $previous) * 100, 1);
}

// Date ranges
$currentMonthStart = date('Y-m-01');
$lastMonthStart = date('Y-m-01', strtotime('-1 month'));
$lastMonthEnd = date('Y-m-t', strtotime('-1 month'));

// 1. Orders
$query = "SELECT COUNT(*) as total FROM orders";
$stmt = $db->prepare($query);
$stmt->execute();
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM orders WHERE created_at >= :start";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $currentMonthStart);
$stmt->execute();
$currentMonthOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM orders WHERE created_at >= :start AND created_at <= :end";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $lastMonthStart);
$stmt->bindParam(':end', $lastMonthEnd);
$stmt->execute();
$lastMonthOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$orderGrowth = calculateGrowth($currentMonthOrders, $lastMonthOrders);

// 2. Revenue
$query = "SELECT SUM(total_amount) as total FROM orders";
$stmt = $db->prepare($query);
$stmt->execute();
$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$query = "SELECT SUM(total_amount) as total FROM orders WHERE created_at >= :start";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $currentMonthStart);
$stmt->execute();
$currentMonthRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$query = "SELECT SUM(total_amount) as total FROM orders WHERE created_at >= :start AND created_at <= :end";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $lastMonthStart);
$stmt->bindParam(':end', $lastMonthEnd);
$stmt->execute();
$lastMonthRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$revenueGrowth = calculateGrowth($currentMonthRevenue, $lastMonthRevenue);

// 3. Customers
$query = "SELECT COUNT(*) as total FROM users";
$stmt = $db->prepare($query);
$stmt->execute();
$totalCustomers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM users WHERE created_at >= :start";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $currentMonthStart);
$stmt->execute();
$currentMonthCustomers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$query = "SELECT COUNT(*) as total FROM users WHERE created_at >= :start AND created_at <= :end";
$stmt = $db->prepare($query);
$stmt->bindParam(':start', $lastMonthStart);
$stmt->bindParam(':end', $lastMonthEnd);
$stmt->execute();
$lastMonthCustomers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$customerGrowth = calculateGrowth($currentMonthCustomers, $lastMonthCustomers);

// 4. Low Stock
$query = "SELECT COUNT(*) as total FROM products WHERE stock < 10";
$stmt = $db->prepare($query);
$stmt->execute();
$lowStockCount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

echo json_encode([
    "totalOrders" => (int)$totalOrders,
    "orderGrowth" => $orderGrowth,
    "totalRevenue" => (float)$totalRevenue,
    "revenueGrowth" => $revenueGrowth,
    "totalCustomers" => (int)$totalCustomers,
    "customerGrowth" => $customerGrowth,
    "lowStockCount" => (int)$lowStockCount
]);
?>