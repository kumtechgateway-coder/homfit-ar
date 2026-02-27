<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // For API endpoints (like fetch requests from admin.js), return a JSON error
    // Also check for Accept: application/json header which fetch() often sends
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') ||
              (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

    if ($isAjax) {
        http_response_code(403); // Forbidden
        header('Content-Type: application/json');
        echo json_encode(array("success" => false, "message" => "Forbidden. Admin access required."));
        exit();
    } else {
        // For direct page access, redirect to the login page
        header('Location: login.php?redirect=admin');
        exit();
    }
}
?>