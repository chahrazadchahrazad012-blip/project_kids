<?php
/**
 * Database Configuration
 * Secure database connection using PDO with error handling
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'fun_classes';
    private $username = 'root';
    private $password = '';
    private $conn;

    /**
     * Get database connection using PDO
     * @return PDO|null Database connection or null on failure
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // PDO connection with security options
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
                    PDO::MYSQL_ATTR_FOUND_ROWS => true
                ]
            );
        } catch(PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            return null;
        }
        
        return $this->conn;
    }

    /**
     * Close database connection
     */
    public function closeConnection() {
        $this->conn = null;
    }
}

/**
 * Get a new database connection
 * @return PDO|null
 */
function getDBConnection() {
    $database = new Database();
    return $database->getConnection();
}
?>