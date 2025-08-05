<?php
class OrderModel {
    private $db;

    public function __construct() {
        require_once __DIR__ . '/../../config/database.php';
        $this->db = new database();
        // $conn = $db->getConnection();
    }

    public function getOrderById($ma_hoa_don) {
    $sql = "
        SELECT hd.*, kh.ten_khach_hang, kh.dien_thoai, kh.dia_chi, kh.email
        FROM hoa_don hd
        JOIN khach_hang kh ON hd.ma_khach_hang = kh.ma_khach_hang
        WHERE hd.ma_hoa_don = ?
    ";
    $stmt = $this->db->getConnection()->prepare($sql);
    $stmt->execute([$ma_hoa_don]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function getOrdersByCustomerInfo($type, $value) {
    $allowed = ['email', 'dien_thoai'];
    if (!in_array($type, $allowed)) return [];

    $sql = "
        SELECT hd.*, kh.ten_khach_hang, kh.dien_thoai, kh.dia_chi
        FROM hoa_don hd
        JOIN khach_hang kh ON hd.ma_khach_hang = kh.ma_khach_hang
        WHERE kh.$type = ?
        ORDER BY ngay_dat DESC
    ";
    $stmt = $this->db->getConnection()->prepare($sql);
    $stmt->execute([$value]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
