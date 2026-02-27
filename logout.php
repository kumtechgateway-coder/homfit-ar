<?php
session_start();

// Destroy the session
session_unset();
session_destroy();

// Return success
header('Content-Type: application/json');
echo json_encode(['success' => true]);
?>