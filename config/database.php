<?php
/**
 * Database Configuration and Connection
 * Job Fair MVC System
 */

class Database {
    // Database configuration
    private $host = 'localhost';
    private $db_name = 'job_fair_mvc';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $conn;

    /**
     * Create database connection
     * @return PDO|null
     */
    public function connect() {
        $this->conn = null;
        
        try {
            // DSN (Data Source Name)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            // PDO options
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            // Create connection
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e) {
            // Log error (in production, don't show detailed error)
            error_log("Database Connection Error: " . $e->getMessage());
            die("Database connection failed. Please check configuration.");
        }
        
        return $this->conn;
    }
    
    /**
     * Test database connection
     * @return bool
     */
    public function testConnection() {
        try {
            $conn = $this->connect();
            if ($conn) {
                // Test with simple query
                $stmt = $conn->query("SELECT 1");
                return $stmt !== false;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get database info
     * @return array
     */
    public function getInfo() {
        return [
            'host' => $this->host,
            'database' => $this->db_name,
            'charset' => $this->charset
        ];
    }
}

/**
 * Global helper function to get database connection
 * @return PDO
 */
function getDatabase() {
    static $database = null;
    
    if ($database === null) {
        $database = new Database();
    }
    
    return $database->connect();
}

/**
 * Test database connection function
 * @return bool
 */
function testDatabaseConnection() {
    $database = new Database();
    return $database->testConnection();
}

// Auto-test connection when file is included (optional - comment out in production)
if (!defined('SKIP_DB_TEST')) {
    try {
        $db = getDatabase();
        if ($db) {
            // Connection successful
            // error_log("Database connection established successfully.");
        }
    } catch (Exception $e) {
        error_log("Database auto-test failed: " . $e->getMessage());
    }
}
?>