<?php
class Database {
    private $host = "localhost";
    private $db_name = "homfit_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null; // Reset connection

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);

            // Set PDO attributes for improved error handling and security
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Raise exceptions on errors
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Disable emulated prepared statements for security
        } catch(PDOException $exception) {
            // Log the error message to a file or error reporting system instead of displaying it to the user
            error_log("Connection error: " . $exception->getMessage());

            // Provide a user-friendly error message
            http_response_code(503);
            die(json_encode(array("message" => "Database connection failed. Please contact support.")));
        }

        return $this->conn;
    }
}
?>