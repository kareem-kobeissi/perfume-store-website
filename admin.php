<?php
require_once 'database.php';
class Admin {
    private $conn;
    private $table = 'admins';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if user exists and passwords match (plain text)
        if ($user && $password === $user['password']) {
            return $user;
        }
        
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['admin_id']);
    }

    public function logout() {
        unset($_SESSION['admin_id']);
        session_destroy();
    }
}

?>