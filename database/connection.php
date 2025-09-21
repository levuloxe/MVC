<?php
<?php
/**
 * Database Connection Class
 * Job Fair MVC System - Database connection management
 */

class DatabaseConnection {
    private static $instance = null;
    private $connection;
    private $host;
    private $database;
    private $username;
    private $password;
    private $charset;

    /**
     * Constructor - Initialize database configuration
     */
    private function __construct() {
        // Load configuration
        $this->host = defined('DB_HOST') ? DB_HOST : 'localhost';
        $this->database = defined('DB_NAME') ? DB_NAME : 'job_fair_mvc';
        $this->username = defined('DB_USER') ? DB_USER : (defined('DB_USERNAME') ? DB_USERNAME : 'root');
        $this->password = defined('DB_PASS') ? DB_PASS : (defined('DB_PASSWORD') ? DB_PASSWORD : '');
        $this->charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';
    }

    /**
     * Get singleton instance
     * @return DatabaseConnection
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     * @return PDO
     * @throws Exception
     */
    public function getConnection() {
        if ($this->connection === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->database};charset={$this->charset}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->charset} COLLATE {$this->charset}_unicode_ci",
                    PDO::ATTR_PERSISTENT => defined('DB_PERSISTENT') ? DB_PERSISTENT : false,
                    PDO::ATTR_TIMEOUT => defined('DB_TIMEOUT') ? DB_TIMEOUT : 30
                ];

                $this->connection = new PDO($dsn, $this->username, $this->password, $options);
                
                // Set timezone
                $this->connection->exec("SET time_zone = '+07:00'");
                
                // Log successful connection (in development only)
                if (defined('DEBUG') && DEBUG) {
                    error_log("Database connected successfully to {$this->database}");
                }

            } catch (PDOException $e) {
                // Log error
                error_log("Database Connection Error: " . $e->getMessage());
                
                // Throw custom exception
                if (defined('DEBUG') && DEBUG) {
                    throw new Exception("Database Connection Failed: " . $e->getMessage());
                } else {
                    throw new Exception("Database connection failed. Please contact administrator.");
                }
            }
        }

        return $this->connection;
    }

    /**
     * Test database connection
     * @return bool
     */
    public function testConnection() {
        try {
            $pdo = $this->getConnection();
            $stmt = $pdo->query("SELECT 1 as test");
            $result = $stmt->fetch();
            return $result['test'] == 1;
        } catch (Exception $e) {
            error_log("Database Test Failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get database information
     * @return array
     */
    public function getDatabaseInfo() {
        try {
            $pdo = $this->getConnection();
            return [
                'host' => $this->host,
                'database' => $this->database,
                'charset' => $this->charset,
                'server_version' => $pdo->getAttribute(PDO::ATTR_SERVER_VERSION),
                'connection_status' => $pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS),
                'server_info' => $pdo->getAttribute(PDO::ATTR_SERVER_INFO),
                'client_version' => $pdo->getAttribute(PDO::ATTR_CLIENT_VERSION)
            ];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Execute prepared statement
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     * @throws Exception
     */
    public function prepare($sql, $params = []) {
        try {
            $pdo = $this->getConnection();
            $stmt = $pdo->prepare($sql);
            
            if (!empty($params)) {
                $stmt->execute($params);
            }
            
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " | SQL: " . $sql);
            throw new Exception("Database query failed: " . $e->getMessage());
        }
    }

    /**
     * Execute query and return all results
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Execute query and return single row
     * @param string $sql
     * @param array $params
     * @return array|false
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Execute query and return single value
     * @param string $sql
     * @param array $params
     * @return mixed
     */
    public function fetchColumn($sql, $params = []) {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetchColumn();
    }

    /**
     * Insert record and return last insert ID
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function insert($sql, $params = []) {
        $this->prepare($sql, $params);
        return $this->getConnection()->lastInsertId();
    }

    /**
     * Update/Delete record and return affected rows
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function execute($sql, $params = []) {
        $stmt = $this->prepare($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Begin transaction
     * @return bool
     */
    public function beginTransaction() {
        try {
            return $this->getConnection()->beginTransaction();
        } catch (Exception $e) {
            error_log("Transaction Begin Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Commit transaction
     * @return bool
     */
    public function commit() {
        try {
            return $this->getConnection()->commit();
        } catch (Exception $e) {
            error_log("Transaction Commit Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Rollback transaction
     * @return bool
     */
    public function rollback() {
        try {
            return $this->getConnection()->rollBack();
        } catch (Exception $e) {
            error_log("Transaction Rollback Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if table exists
     * @param string $tableName
     * @return bool
     */
    public function tableExists($tableName) {
        try {
            $sql = "SHOW TABLES LIKE ?";
            $stmt = $this->prepare($sql, [$tableName]);
            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Get table columns
     * @param string $tableName
     * @return array
     */
    public function getTableColumns($tableName) {
        try {
            $sql = "DESCRIBE `{$tableName}`";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Get database size in MB
     * @return float
     */
    public function getDatabaseSize() {
        try {
            $sql = "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb 
                    FROM information_schema.tables 
                    WHERE table_schema = ?";
            return (float)$this->fetchColumn($sql, [$this->database]);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Get table row count
     * @param string $tableName
     * @return int
     */
    public function getTableRowCount($tableName) {
        try {
            $sql = "SELECT COUNT(*) FROM `{$tableName}`";
            return (int)$this->fetchColumn($sql);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Optimize database tables
     * @return bool
     */
    public function optimizeTables() {
        try {
            $tables = ['users', 'jobs', 'applications', 'companies'];
            foreach ($tables as $table) {
                if ($this->tableExists($table)) {
                    $this->getConnection()->exec("OPTIMIZE TABLE `{$table}`");
                }
            }
            return true;
        } catch (Exception $e) {
            error_log("Table Optimization Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create database backup (simplified)
     * @return string|false Backup content or false on failure
     */
    public function createBackup() {
        try {
            $tables = ['users', 'jobs', 'applications', 'companies'];
            $backup = "-- JobFair MVC Database Backup\n";
            $backup .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
            $backup .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

            foreach ($tables as $table) {
                if (!$this->tableExists($table)) continue;

                // Get table structure
                $createTable = $this->fetchOne("SHOW CREATE TABLE `{$table}`");
                if ($createTable) {
                    $backup .= "DROP TABLE IF EXISTS `{$table}`;\n";
                    $backup .= $createTable['Create Table'] . ";\n\n";

                    // Get table data
                    $rows = $this->fetchAll("SELECT * FROM `{$table}`");
                    if (!empty($rows)) {
                        $columns = array_keys($rows[0]);
                        $backup .= "INSERT INTO `{$table}` (`" . implode('`, `', $columns) . "`) VALUES\n";

                        $values = [];
                        foreach ($rows as $row) {
                            $rowValues = [];
                            foreach ($row as $value) {
                                $rowValues[] = $this->getConnection()->quote($value);
                            }
                            $values[] = '(' . implode(', ', $rowValues) . ')';
                        }

                        $backup .= implode(",\n", $values) . ";\n\n";
                    }
                }
            }

            $backup .= "SET FOREIGN_KEY_CHECKS = 1;\n";
            return $backup;

        } catch (Exception $e) {
            error_log("Backup Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Execute SQL file
     * @param string $filePath
     * @return bool
     */
    public function executeSQLFile($filePath) {
        try {
            if (!file_exists($filePath)) {
                throw new Exception("SQL file not found: {$filePath}");
            }

            $sql = file_get_contents($filePath);
            $statements = array_filter(array_map('trim', explode(';', $sql)));

            $pdo = $this->getConnection();
            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $pdo->exec($statement);
                }
            }

            return true;
        } catch (Exception $e) {
            error_log("SQL File Execution Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check database health
     * @return array
     */
    public function checkHealth() {
        $health = [
            'connection' => false,
            'tables_exist' => false,
            'can_write' => false,
            'size_mb' => 0,
            'issues' => []
        ];

        try {
            // Test connection
            $pdo = $this->getConnection();
            $health['connection'] = true;

            // Check required tables
            $requiredTables = ['users', 'jobs', 'applications', 'companies'];
            $existingTables = 0;

            foreach ($requiredTables as $table) {
                if ($this->tableExists($table)) {
                    $existingTables++;
                } else {
                    $health['issues'][] = "Table '{$table}' is missing";
                }
            }

            $health['tables_exist'] = ($existingTables === count($requiredTables));

            // Test write capability
            try {
                $pdo->exec("CREATE TEMPORARY TABLE test_write (id INT)");
                $pdo->exec("DROP TEMPORARY TABLE test_write");
                $health['can_write'] = true;
            } catch (Exception $e) {
                $health['can_write'] = false;
                $health['issues'][] = "Cannot write to database: " . $e->getMessage();
            }

            // Get database size
            $health['size_mb'] = $this->getDatabaseSize();

            // Check for large database (warning if > 100MB)
            if ($health['size_mb'] > 100) {
                $health['issues'][] = "Database size is large ({$health['size_mb']} MB)";
            }

        } catch (Exception $e) {
            $health['connection'] = false;
            $health['issues'][] = "Connection failed: " . $e->getMessage();
        }

        return $health;
    }

    /**
     * Close connection
     */
    public function close() {
        $this->connection = null;
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize DatabaseConnection instance");
    }

    /**
     * Destructor - Clean up connection
     */
    public function __destruct() {
        $this->close();
    }
}

// ===== GLOBAL HELPER FUNCTIONS =====

/**
 * Get database connection instance
 * @return DatabaseConnection
 */
function getDBConnection() {
    return DatabaseConnection::getInstance();
}

/**
 * Get PDO connection (shortcut)
 * @return PDO
 */
function getPDO() {
    return getDBConnection()->getConnection();
}

/**
 * Execute query and return all results (shortcut)
 * @param string $sql
 * @param array $params
 * @return array
 */
function dbFetchAll($sql, $params = []) {
    return getDBConnection()->fetchAll($sql, $params);
}

/**
 * Execute query and return single row (shortcut)
 * @param string $sql
 * @param array $params
 * @return array|false
 */
function dbFetchOne($sql, $params = []) {
    return getDBConnection()->fetchOne($sql, $params);
}

/**
 * Execute query and return single value (shortcut)
 * @param string $sql
 * @param array $params
 * @return mixed
 */
function dbFetchColumn($sql, $params = []) {
    return getDBConnection()->fetchColumn($sql, $params);
}

/**
 * Insert record (shortcut)
 * @param string $sql
 * @param array $params
 * @return int
 */
function dbInsert($sql, $params = []) {
    return getDBConnection()->insert($sql, $params);
}

/**
 * Execute update/delete (shortcut)
 * @param string $sql
 * @param array $params
 * @return int
 */
function dbExecute($sql, $params = []) {
    return getDBConnection()->execute($sql, $params);
}

/**
 * Test database connection (shortcut)
 * @return bool
 */
function testDatabaseConnection() {
    try {
        return getDBConnection()->testConnection();
    } catch (Exception $e) {
        error_log("Database connection test failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get database health status
 * @return array
 */
function getDatabaseHealth() {
    return getDBConnection()->checkHealth();
}

// ===== AUTO-INITIALIZATION =====

// Test connection on first load (if not skipped)
if (!defined('SKIP_DB_TEST')) {
    try {
        if (defined('DEBUG') && DEBUG) {
            testDatabaseConnection();
        }
    } catch (Exception $e) {
        if (defined('DEBUG') && DEBUG) {
            echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border-radius: 5px;">';
            echo '<h4>Database Connection Error</h4>';
            echo '<p>' . $e->getMessage() . '</p>';
            echo '</div>';
        }
        error_log("Database initialization failed: " . $e->getMessage());
    }
}
?>