<?php
$host = 'localhost';
$db_name = 'homfit_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $conn->exec("set names utf8");
} catch(PDOException $e) {
    // Return 500 error so the frontend knows something went wrong
    http_response_code(500);
    die(json_encode(['error' => "Database connection failed. Please try again later."]));
}
?>