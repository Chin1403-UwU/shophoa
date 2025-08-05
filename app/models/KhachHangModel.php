<?php
class KhachHangModel {
    private $db;

    public function __construct() {
        $this->db = new database(); // Phải chắc chắn class Database tồn tại
    }

    public function createKhachHang($ten, $phai, $email, $diachi, $dienthoai, $matkhau) {
        $this->db->query("INSERT INTO khach_hang (ten_khach_hang, phai, email, dia_chi, dien_thoai, matKhau) 
                          VALUES (:ten, :phai, :email, :diachi, :dienthoai, :matkhau)");

        $this->db->bind(':ten', $ten);
        $this->db->bind(':phai', $phai);
        $this->db->bind(':email', $email);
        $this->db->bind(':diachi', $diachi);
        $this->db->bind(':dienthoai', $dienthoai);
        $this->db->bind(':matkhau', $matkhau);

        return $this->db->execute(); // 🔥 QUAN TRỌNG
    }

    public function getKhachHangByEmail($email) {
    $this->db->query("SELECT * FROM khach_hang WHERE email = :email");
    $this->db->bind(':email', $email);
    return $this->db->single(); // trả về null nếu không có
}

}
