<?php
/**
 * Database Class - จัดการการเชื่อมต่อและ operations ฐานข้อมูล
 * PDO-based database connection with prepared statements
 */

class Database {
    private $host;
    private $dbname;
    private $username;
    private $password;
    private $charset;
    private $pdo;
    private static $instance = null;
    
    /**
     * Constructor - Initialize database configuration
     */
    public function __construct() {
        $this->host = DB_HOST ?? 'localhost';
        $this->dbname = DB_NAME ?? 'job_portal';
        $this->username = DB_USERNAME ?? 'root';
        $this->password = DB_PASSWORD ?? '';
        $this->charset = DB_CHARSET ?? 'utf8mb4';
        
        $this->connect();
    }
    
    /**
     * Singleton pattern - Get database instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Connect to database
     */
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->charset}",
                PDO::ATTR_PERSISTENT => true,
                PDO::ATTR_TIMEOUT => 30
            ];
            
            $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            $this->handleConnectionError($e);
        }
    }
    
    /**
     * Handle connection errors
     */
    private function handleConnectionError($e) {
        // Log error
        error_log("Database Connection Error: " . $e->getMessage());
        
        // Show user-friendly error in development
        if (defined('APP_ENV') && APP_ENV === 'development') {
            die("Database Connection Failed: " . $e->getMessage());
        }
        
        // Show generic error in production
        die("Database connection failed. Please try again later.");
    }
    
    /**
     * Get PDO instance
     */
    public function getConnection() {
        return $this->pdo;
    }
    
    /**
     * Execute SELECT query with parameters
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
            return false;
        }
    }
    
    /**
     * Execute SELECT query and return single row
     */
    public function queryOne($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
            return false;
        }
    }
    
    /**
     * Execute INSERT, UPDATE, DELETE queries
     */
    public function execute($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute($params);
            
            // Return insert ID for INSERT queries
            if (stripos(trim($sql), 'INSERT') === 0) {
                return $this->pdo->lastInsertId();
            }
            
            // Return affected rows for UPDATE/DELETE
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
            return false;
        }
    }
    
    /**
     * Execute multiple queries in transaction
     */
    public function transaction($queries) {
        try {
            $this->pdo->beginTransaction();
            $results = [];
            
            foreach ($queries as $query) {
                $sql = $query['sql'];
                $params = $query['params'] ?? [];
                
                if (stripos(trim($sql), 'SELECT') === 0) {
                    $results[] = $this->query($sql, $params);
                } else {
                    $results[] = $this->execute($sql, $params);
                }
            }
            
            $this->pdo->commit();
            return $results;
            
        } catch (PDOException $e) {
            $this->pdo->rollback();
            $this->handleQueryError($e, 'TRANSACTION', $queries);
            return false;
        }
    }
    
    /**
     * Get total count for pagination
     */
    public function count($sql, $params = []) {
        try {
            // Extract FROM clause and conditions
            $countSql = $this->buildCountQuery($sql);
            
            $stmt = $this->pdo->prepare($countSql);
            $stmt->execute($params);
            $result = $stmt->fetch();
            
            return (int) $result['total'];
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, $countSql, $params);
            return 0;
        }
    }
    
    /**
     * Build count query from SELECT query
     */
    private function buildCountQuery($sql) {
        // Simple count query builder
        // Find FROM clause
        $fromPos = stripos($sql, 'FROM');
        if ($fromPos === false) {
            throw new InvalidArgumentException('Invalid SQL: FROM clause not found');
        }
        
        $fromClause = substr($sql, $fromPos);
        
        // Remove ORDER BY and LIMIT clauses for count
        $fromClause = preg_replace('/\s+ORDER\s+BY\s+.*/i', '', $fromClause);
        $fromClause = preg_replace('/\s+LIMIT\s+.*/i', '', $fromClause);
        
        return "SELECT COUNT(*) as total " . $fromClause;
    }
    
    /**
     * Execute paginated query
     */
    public function paginate($sql, $params = [], $page = 1, $perPage = 10) {
        // Get total count
        $total = $this->count($sql, $params);
        
        // Calculate pagination
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        // Add LIMIT clause
        $paginatedSql = $sql . " LIMIT $perPage OFFSET $offset";
        
        // Get data
        $data = $this->query($paginatedSql, $params);
        
        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_next' => $page < $totalPages,
                'has_prev' => $page > 1
            ]
        ];
    }
    
    /**
     * Handle query errors
     */
    private function handleQueryError($e, $sql, $params = []) {
        $errorInfo = [
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'sql' => $sql,
            'params' => $params,
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'time' => date('Y-m-d H:i:s')
        ];
        
        // Log detailed error
        error_log("Database Query Error: " . json_encode($errorInfo));
        
        // Show error in development
        if (defined('APP_ENV') && APP_ENV === 'development') {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 10px; border-radius: 5px;'>";
            echo "<h4>Database Error</h4>";
            echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p><strong>SQL:</strong> " . htmlspecialchars($sql) . "</p>";
            if (!empty($params)) {
                echo "<p><strong>Parameters:</strong> " . htmlspecialchars(json_encode($params)) . "</p>";
            }
            echo "<p><strong>File:</strong> " . $e->getFile() . " (Line: " . $e->getLine() . ")</p>";
            echo "</div>";
        }
    }
    
    /**
     * Execute raw SQL query (use with caution)
     */
    public function raw($sql) {
        try {
            return $this->pdo->exec($sql);
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql);
            return false;
        }
    }
    
    /**
     * Check if table exists
     */
    public function tableExists($tableName) {
        try {
            $sql = "SHOW TABLES LIKE ?";
            $result = $this->query($sql, [$tableName]);
            return !empty($result);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Get table columns
     */
    public function getTableColumns($tableName) {
        try {
            $sql = "DESCRIBE " . $this->escapeIdentifier($tableName);
            return $this->query($sql);
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql);
            return [];
        }
    }
    
    /**
     * Escape table/column identifiers
     */
    public function escapeIdentifier($identifier) {
        // Remove backticks and escape
        $identifier = str_replace('`', '', $identifier);
        return "`" . $identifier . "`";
    }
    
    /**
     * Build WHERE clause from conditions array
     */
    public function buildWhereClause($conditions = [], &$params = []) {
        if (empty($conditions)) {
            return '';
        }
        
        $clauses = [];
        
        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                // Handle IN clause
                if (isset($value['in'])) {
                    $placeholders = str_repeat('?,', count($value['in']) - 1) . '?';
                    $clauses[] = "{$field} IN ($placeholders)";
                    $params = array_merge($params, $value['in']);
                }
                // Handle BETWEEN clause
                elseif (isset($value['between'])) {
                    $clauses[] = "{$field} BETWEEN ? AND ?";
                    $params[] = $value['between'][0];
                    $params[] = $value['between'][1];
                }
                // Handle LIKE clause
                elseif (isset($value['like'])) {
                    $clauses[] = "{$field} LIKE ?";
                    $params[] = $value['like'];
                }
                // Handle comparison operators
                elseif (isset($value['operator']) && isset($value['value'])) {
                    $operator = $value['operator'];
                    $clauses[] = "{$field} {$operator} ?";
                    $params[] = $value['value'];
                }
            } else {
                // Simple equality
                $clauses[] = "{$field} = ?";
                $params[] = $value;
            }
        }
        
        return 'WHERE ' . implode(' AND ', $clauses);
    }
    
    /**
     * Build ORDER BY clause
     */
    public function buildOrderClause($orderBy = []) {
        if (empty($orderBy)) {
            return '';
        }
        
        $clauses = [];
        
        foreach ($orderBy as $field => $direction) {
            $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
            $clauses[] = "{$field} {$direction}";
        }
        
        return 'ORDER BY ' . implode(', ', $clauses);
    }
    
    /**
     * Get database statistics
     */
    public function getStats() {
        try {
            $stats = [];
            
            // Database size
            $sql = "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS size_mb 
                    FROM information_schema.tables 
                    WHERE table_schema = ?";
            $result = $this->queryOne($sql, [$this->dbname]);
            $stats['size_mb'] = $result['size_mb'] ?? 0;
            
            // Table counts
            $tables = ['users', 'jobs', 'applications', 'companies'];
            foreach ($tables as $table) {
                if ($this->tableExists($table)) {
                    $result = $this->queryOne("SELECT COUNT(*) as count FROM " . $this->escapeIdentifier($table));
                    $stats["total_{$table}"] = $result['count'] ?? 0;
                }
            }
            
            return $stats;
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, 'STATS');
            return [];
        }
    }
    
    /**
     * Backup database (simple mysqldump wrapper)
     */
    public function backup($filename = null) {
        if (!$filename) {
            $filename = 'backup_' . $this->dbname . '_' . date('Y-m-d_H-i-s') . '.sql';
        }
        
        $backupPath = defined('BACKUP_PATH') ? BACKUP_PATH : sys_get_temp_dir();
        $fullPath = $backupPath . '/' . $filename;
        
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s %s > %s',
            escapeshellarg($this->username),
            escapeshellarg($this->password),
            escapeshellarg($this->host),
            escapeshellarg($this->dbname),
            escapeshellarg($fullPath)
        );
        
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0 && file_exists($fullPath)) {
            return $fullPath;
        }
        
        return false;
    }
    
    /**
     * Close database connection
     */
    public function close() {
        $this->pdo = null;
    }
    
    /**
     * Destructor - Clean up connection
     */
    public function __destruct() {
        $this->close();
    }
    
    /**
     * Debug: Get last executed query (for development)
     */
    public function getLastQuery() {
        // This would need to be implemented with query logging
        // For now, just return a placeholder
        return "Query logging not implemented";
    }
    
    /**
     * Health check
     */
    public function healthCheck() {
        try {
            $result = $this->queryOne("SELECT 1 as health");
            return $result && $result['health'] == 1;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get connection info
     */
    public function getConnectionInfo() {
        try {
            return [
                'host' => $this->host,
                'database' => $this->dbname,
                'charset' => $this->charset,
                'server_version' => $this->pdo->getAttribute(PDO::ATTR_SERVER_VERSION),
                'connection_status' => $this->pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS)
            ];
        } catch (Exception $e) {
            return [];
        }
    }
}
?>