<?php
class DbHelper {
    private $host = "localhost";
    private $db_name = "test"; 
    private $username = "root";
    private $password = ""; 
    private $conn;

    public function __construct() {
        $this->conn = null;
        try {
            // Thiết lập kết nối CSDL
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ); 
        } catch(PDOException $exception) {
            die("Lỗi kết nối CSDL: " . $exception->getMessage());
        }
    }

    // Hàm thực thi SELECT, INSERT, UPDATE, DELETE (dùng Prepared Statement)
    private function executeStatement($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function select($sql, $params = []) {
        $stmt = $this->executeStatement($sql, $params);
        return $stmt->fetchAll();
    }

    public function insert($sql, $params = []) {
        $this->executeStatement($sql, $params);
        return $this->conn->lastInsertId();
    }

    // HÀM UPDATE (Quan trọng để sửa Users/Categories/Products)
    public function update($sql, $params = []) {
        $stmt = $this->executeStatement($sql, $params);
        return $stmt->rowCount();
    }
    
    // HÀM DELETE (Quan trọng để xóa Users/Categories/Products)
    public function delete($sql, $params = []) {
        $stmt = $this->executeStatement($sql, $params);
        return $stmt->rowCount();
    }
}
?>