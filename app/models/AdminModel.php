<?php
require_once __DIR__ . '/../../config/database.php'; // nếu bạn dùng file này

class AdminModel {
    private $db;

    public function __construct() {
        $this->db = new database(); // bạn đã dùng class Database rồi đúng không?
    }

    public function layAdminTheoTenDangNhap($username) {
        $this->db->query("SELECT * FROM quan_tri_vien WHERE ten_dang_nhap = :username");
        $this->db->bind(':username', $username);
        return $this->db->single(); // trả về 1 object admin
    }
}


