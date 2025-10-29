<?php
class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $port;
    private $conn;
    private $db_type;

    public function __construct() {
        $database_url = getenv('DATABASE_URL');
        
        if ($database_url) {
            $this->db_type = 'pgsql';
            $db_parts = parse_url($database_url);
            $this->host = $db_parts['host'] ?? 'localhost';
            $this->db_name = isset($db_parts['path']) ? ltrim($db_parts['path'], '/') : '';
            $this->username = $db_parts['user'] ?? '';
            $this->password = $db_parts['pass'] ?? '';
            $this->port = isset($db_parts['port']) ? $db_parts['port'] : '5432';
        } else {
            $this->db_type = 'mysql';
            $this->host = 'localhost';
            $this->db_name = 'psx_dashboard';
            $this->username = 'root';
            $this->password = '';
            $this->port = '3306';
        }
    }

    public function getConnection() {
        $this->conn = null;

        try {
            if ($this->db_type === 'pgsql') {
                $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            } else {
                $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            }
            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>