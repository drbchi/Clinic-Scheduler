<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'np03cs4s240101';
    private $username = 'np03cs4s240101';
    private $password = 'ri7FJXd6EI';
    private $conn;

    public function connect() {
        if ($this->conn) return $this->conn; // reuse connection

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }

        return $this->conn;
    }
}
?>
