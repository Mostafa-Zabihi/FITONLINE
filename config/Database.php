<?php
class Database {
    private $host = "localhost";
    private $db_name = "fitonline_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            // Aktiviert Fehlermeldungen für PDO
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Erzwingt UTF-8
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Verbindungsfehler: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>