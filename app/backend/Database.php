<?php
/**
 * Database Connection Class
 * Manages all database operations
 */

require_once __DIR__ . '/../../config/config.php';

class Database {
    private $connection;
    private $lastQuery;
    private $queryCount = 0;

    public function __construct() {
        try {
            $this->connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASSWORD,
                DB_NAME,
                DB_PORT
            );

            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }

            $this->connection->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    /**
     * Execute a SELECT query
     */
    public function select($query, $params = []) {
        return $this->execute($query, $params, 'select');
    }

    /**
     * Execute an INSERT query
     */
    public function insert($query, $params = []) {
        return $this->execute($query, $params, 'insert');
    }

    /**
     * Execute an UPDATE query
     */
    public function update($query, $params = []) {
        return $this->execute($query, $params, 'update');
    }

    /**
     * Execute a DELETE query
     */
    public function delete($query, $params = []) {
        return $this->execute($query, $params, 'delete');
    }

    /**
     * Core execute method
     */
    private function execute($query, $params = [], $type = 'select') {
        try {
            $this->lastQuery = $query;
            $this->queryCount++;

            if (empty($params)) {
                $result = $this->connection->query($query);
            } else {
                $stmt = $this->connection->prepare($query);
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $this->connection->error);
                }

                // Bind parameters
                $types = '';
                $bindParams = [];
                
                foreach ($params as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                    $bindParams[] = $param;
                }

                if ($types) {
                    $stmt->bind_param($types, ...$bindParams);
                }

                if (!$stmt->execute()) {
                    throw new Exception("Execute failed: " . $stmt->error);
                }

                if ($type === 'select') {
                    $result = $stmt->get_result();
                } else {
                    $result = $stmt->affected_rows;
                    $stmt->close();
                }
            }

            if ($type === 'select') {
                return $result;
            } else {
                return $result;
            }
        } catch (Exception $e) {
            if (APP_DEBUG) {
                die("Database Error: " . $e->getMessage());
            } else {
                die("An error occurred. Please try again.");
            }
        }
    }

    /**
     * Fetch all results as associative array
     */
    public function fetchAll($query, $params = []) {
        $result = $this->select($query, $params);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    /**
     * Fetch single row as associative array
     */
    public function fetchOne($query, $params = []) {
        $result = $this->select($query, $params);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->connection->insert_id;
    }

    /**
     * Get affected rows
     */
    public function affectedRows() {
        return $this->connection->affected_rows;
    }

    /**
     * Get total queries executed
     */
    public function getQueryCount() {
        return $this->queryCount;
    }

    /**
     * Get last executed query
     */
    public function getLastQuery() {
        return $this->lastQuery;
    }

    /**
     * Close database connection
     */
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    /**
     * Destructor
     */
    public function __destruct() {
        $this->close();
    }
}

// Create global database instance
$db = new Database();
