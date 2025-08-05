<?php
require_once __DIR__ . '/../../config/database.php';

class AdminModel {
    private $db;

    public function __construct() {
        $this->db = new database();
    }

    // Lấy admin theo ma_quan_tri
    public function layAdminTheoMa($ma_quan_tri) {
        $this->db->query("SELECT * FROM quan_tri_vien WHERE ma_quan_tri = :ma_quan_tri");
        $this->db->bind(':ma_quan_tri', $ma_quan_tri);
        return $this->db->single();
    }

    // // Cập nhật mật khẩu mới
    // public function doiMatKhau($ma_quan_tri, $mat_khau_moi) {
    //     $this->db->query("UPDATE quan_tri_vien SET mat_khau = :mat_khau WHERE ma_quan_tri = :ma_quan_tri");
    //     $this->db->bind(':mat_khau', password_hash($mat_khau_moi, PASSWORD_DEFAULT)); // mã hóa mật khẩu
    //     $this->db->bind(':ma_quan_tri', $ma_quan_tri);
    //     return $this->db->execute();

        public function doiMatKhau($ma_quan_tri, $mat_khau_moi) {
    // Mã hóa mật khẩu mới
    $mat_khau_hash = password_hash($mat_khau_moi, PASSWORD_DEFAULT);

    $this->db->query("UPDATE quan_tri_vien SET mat_khau = :mat_khau WHERE ma_quan_tri = :ma_quan_tri");
    $this->db->bind(':mat_khau', $mat_khau_hash);
    $this->db->bind(':ma_quan_tri', $ma_quan_tri);

    return $this->db->execute();  // trả về true nếu thành công, false nếu thất bại
}

    }
