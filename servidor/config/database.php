<?php
class Database {
    private $host = "localhost";
    private $db_name = "veterinaria_antioquia";
    private $username = "root";
    private $password = "1211"; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            // Devolvemos JSON en lugar de usar die() para no romper la comunicación con el cliente
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error de BD: " . $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}

?>
