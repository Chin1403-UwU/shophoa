<?php

class User
{
    private $db;

    public function __construct()
    {
        global $conn; // Lấy biến kết nối CSDL từ database.php
        $this->db = $conn;
    }

    public function getAllUsers()
    {
        $stmt = $this->db->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Các phương thức khác: addUser, updateUser, deleteUser...
}