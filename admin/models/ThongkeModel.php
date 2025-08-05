<?php
require_once __DIR__ . '/../../config/database.php';

class ThongkeModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // 1. Doanh thu theo ngày (7 ngày gần nhất)
    public function getDoanhThuTheoNgay() {
        $sql = "
            SELECT 
                DATE(hd.ngay_dat) AS ngay,
                SUM(cthd.so_luong * IFNULL(h.GiaKhuyenMai, h.Gia)) AS tong_doanh_thu
            FROM hoa_don hd
            JOIN chi_tiet_hoa_don cthd ON hd.ma_hoa_don = cthd.ma_hoa_don
            JOIN hoa h ON cthd.MaHoa = h.MaHoa
            WHERE hd.trang_thai = 'Đã giao'
            GROUP BY DATE(hd.ngay_dat)
            ORDER BY ngay DESC
            LIMIT 7
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    // 2. Tổng doanh thu
    public function getTongDoanhThu() {
        $sql = "
            SELECT SUM(cthd.so_luong * IFNULL(h.GiaKhuyenMai, h.Gia)) as tong
            FROM hoa_don hd
            JOIN chi_tiet_hoa_don cthd ON hd.ma_hoa_don = cthd.ma_hoa_don
            JOIN hoa h ON h.MaHoa = cthd.MaHoa
            WHERE hd.trang_thai = 'Đã giao'
        ";
        $this->db->query($sql);
        return $this->db->single()->tong ?? 0;
    }

    // 3. Đơn hàng theo trạng thái
    public function getDonHangTheoTrangThai() {
        $sql = "
            SELECT trang_thai, COUNT(*) AS so_luong 
            FROM hoa_don 
            GROUP BY trang_thai
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }


       public function getSanPhamSapHet() {
    $sql = "SELECT COUNT(*) AS so_luong_sap_het FROM hoa WHERE SoLuongSP <= 5";
    $this->db->query($sql);
    $result = $this->db->single();
    return $result->so_luong_sap_het ?? 0;
}
      public function getHoaDonMoiNhat() {
    $sql = "SELECT hd.*, kh.ten_khach_hang 
            FROM hoa_don hd
            LEFT JOIN khach_hang kh ON hd.ma_khach_hang = kh.ma_khach_hang
            ORDER BY hd.ngay_dat DESC
            LIMIT 1";
    $this->db->query($sql);
    return $this->db->single(); // trả về 1 object hoặc null
}





}
