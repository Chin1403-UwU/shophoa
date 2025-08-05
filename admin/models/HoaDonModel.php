<?php
require_once __DIR__ . '/../../config/database.php';

class HoaDonModel {
    private $db;

    public function __construct() {
        $this->db = new database();
    }

    public function layDanhSachHoaDon() {
        $sql = "SELECT hd.*, kh.ten_khach_hang, kh.email 
                FROM hoa_don hd
                LEFT JOIN khach_hang kh ON hd.ma_khach_hang = kh.ma_khach_hang
                ORDER BY hd.ngay_dat DESC";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function capNhatTrangThaiHoaDon($maHoaDon, $trangThaiMoi) {
        $sql = "UPDATE hoa_don SET trang_thai = :trang_thai WHERE ma_hoa_don = :ma_hoa_don";
        $this->db->query($sql);
        $this->db->bind(':trang_thai', $trangThaiMoi);
        $this->db->bind(':ma_hoa_don', $maHoaDon);
        return $this->db->execute();
    }

    public function layChiTietHoaDon($maHoaDon) {
        $sql = "SELECT cthd.*, h.TenHoa, h.Gia, h.GiaKhuyenMai
                FROM chi_tiet_hoa_don cthd
                JOIN hoa h ON cthd.MaHoa = h.MaHoa
                WHERE cthd.ma_hoa_don = :ma_hoa_don";
        $this->db->query($sql);
        $this->db->bind(':ma_hoa_don', $maHoaDon);
        return $this->db->resultSet();
    }



    // Lấy danh sách hóa đơn có phân trang
public function getHoaDonTheoTrang($start, $limit) {
    $sql = "SELECT hd.*, kh.ten_khach_hang, kh.email 
            FROM hoa_don hd
            LEFT JOIN khach_hang kh ON hd.ma_khach_hang = kh.ma_khach_hang
            ORDER BY hd.ngay_dat DESC
            LIMIT :start, :limit";
    $this->db->query($sql);
    $this->db->bind(':start', $start);
    $this->db->bind(':limit', $limit);
    return $this->db->resultSet();
}


// Đếm tổng số hóa đơn
  public function demTongHoaDon() {
    $sql = "SELECT COUNT(*) as tong FROM hoa_don";
    $this->db->query($sql); // sử dụng database wrapper
    $result = $this->db->single(); // trả về stdClass hoặc array tùy cấu hình
    return $result->tong; // nếu dùng fetch(PDO::FETCH_OBJ)
}


public function layHoaDonTheoKhach($maKhachHang) {
    $sql = "SELECT * FROM hoa_don WHERE ma_khach_hang = :ma_khach_hang ORDER BY ngay_dat DESC";
    $this->db->query($sql);
    $this->db->bind(':ma_khach_hang', $maKhachHang);
    return $this->db->resultSet();
}


public function layHoaDonTheoKhachPhanTrang($maKhachHang, $start, $limit) {
    $sql = "SELECT * FROM hoa_don 
            WHERE ma_khach_hang = :ma_khach_hang 
            ORDER BY ngay_dat DESC 
            LIMIT :start, :limit";
    $this->db->query($sql);
    $this->db->bind(':ma_khach_hang', $maKhachHang);
    $this->db->bind(':start', $start, PDO::PARAM_INT);
    $this->db->bind(':limit', $limit, PDO::PARAM_INT);
    return $this->db->resultSet();
}

public function demTongHoaDonTheoKhach($maKhachHang) {
    $sql = "SELECT COUNT(*) as tong FROM hoa_don WHERE ma_khach_hang = :ma_khach_hang";
    $this->db->query($sql);
    $this->db->bind(':ma_khach_hang', $maKhachHang);
    $result = $this->db->single();
    return $result ? $result->tong : 0;
}

}
