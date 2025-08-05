<?php
// app/core/Database.php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "shophoa";
    public $conn; // Đặt ở đây, đầu tiên

        private $dbh; // Database Handler
    private $stmt; // Statement
    private $error;

    public function __construct() {
        // Set DSN (Data Source Name)
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;
        $options = [
            PDO::ATTR_PERSISTENT => true, // Giúp kiểm tra kết nối để tối ưu hiệu suất
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Bật chế độ báo lỗi exception
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci" // Đặt bộ mã hóa
        ];

        // Tạo instance PDO
        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            echo $this->error;
            die(); // Dừng ứng dụng nếu không kết nối được database
        }
    }

    // Chuẩn bị câu lệnh với truy vấn SQL
    public function query($sql) {
        $this->stmt = $this->dbh->prepare($sql);
    }

    // Bind các giá trị vào câu lệnh đã chuẩn bị
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    // Thực thi câu lệnh đã chuẩn bị
    // public function execute() {
    //     return $this->stmt->execute();
    // }

    // Lấy tất cả các kết quả dưới dạng đối tượng
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy một kết quả duy nhất dưới dạng đối tượng
    public function single() {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_OBJ);
    }

    // Lấy số hàng bị ảnh hưởng bởi câu lệnh DML (INSERT, UPDATE, DELETE)
    public function rowCount() {
        return $this->stmt->rowCount();
    }

    // public function getConnection() {
    //     return $this->conn;
    // }

    public function execute() {
    try {
        return $this->stmt->execute();
    } catch (PDOException $e) {
        echo '❌ PDO Lỗi: ' . $e->getMessage();
        return false;
    }
}

     public function getConnection() {
            if ($this->conn === null) {
               $this->conn = new PDO("mysql:host=$this->host;dbname=$this->dbname;charset=utf8", $this->user, $this->pass);

                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            return $this->conn;
        }

}