<?php
require_once __DIR__ . '/db_connect.php';

$adminEmail = 'admin@homfit.com';
$adminPassword = 'admin123';
$adminName = 'Admin User';

try {
    // Check if admin exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);

    if ($stmt->fetch()) {
        echo "Admin user '{$adminEmail}' already exists. No action taken.";
    } else {
        $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$adminName, $adminEmail, $hashedPassword]);
        echo "Default admin user '{$adminEmail}' with password '{$adminPassword}' created successfully.";
    }
} catch (PDOException $e) {
    http_response_code(500);
    die("Database error during seeding: " . $e->getMessage());
}
?>