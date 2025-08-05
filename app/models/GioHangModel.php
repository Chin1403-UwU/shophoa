<?php
require_once __DIR__ . '/../../config/database.php';
 // chữ thường nếu file là database.php


class GioHangModel {
    private $db;

    public function __construct() {
        $this->db = new database;
    }

  public function layGioHangTheoKhach($maKhach) {
    $this->db->query("
        SELECT 
            gh.ma_hoa, gh.so_luong,
            h.TenHoa, h.Gia, h.GiaKhuyenMai, h.Hinh
        FROM gio_hang gh
        JOIN hoa h ON gh.ma_hoa = h.MaHoa
        WHERE gh.ma_khach_hang = :maKhach
    ");
    $this->db->bind(':maKhach', $maKhach);
    return $this->db->resultSet();
}


public function xoaToanBo($maKH) {
    $this->db->query("DELETE FROM gio_hang WHERE ma_khach_hang = :maKH");
    $this->db->bind(':maKH', $maKH);
    return $this->db->execute();
}




    
    public function capNhatSoLuong($maKhach, $maHoa, $soLuong) {
        $this->db->query("UPDATE gio_hang SET so_luong = :soLuong WHERE ma_khach_hang = :maKhach AND ma_hoa = :maHoa");
        $this->db->bind(':maKhach', $maKhach);
        $this->db->bind(':maHoa', $maHoa);
        $this->db->bind(':soLuong', $soLuong);
        $this->db->execute();

        if (!$this->db->execute()) {
    error_log("❌ Lỗi cập nhật số lượng");
}
    }

    public function xoa($maKhach, $maHoa) {
        $this->db->query("DELETE FROM gio_hang WHERE ma_khach_hang = :maKhach AND ma_hoa = :maHoa");
        $this->db->bind(':maKhach', $maKhach);
        $this->db->bind(':maHoa', $maHoa);
        $this->db->execute();
    }

    public function xoaTatCa($maKhach) {
        $this->db->query("DELETE FROM gio_hang WHERE ma_khach_hang = :maKhach");
        $this->db->bind(':maKhach', $maKhach);
        $this->db->execute();
    }

    public function layGioHang($maKH) {
    $this->db->query("SELECT * FROM gio_hang WHERE ma_khach_hang = :maKH");
    $this->db->bind(':maKH', $maKH);
    return $this->db->resultSet(); // hoặc fetchAll() nếu dùng PDO trực tiếp
}
    
public function themHoacCapNhat($maKH, $maHoa, $soLuong = 1) {
    // Kiểm tra xem sản phẩm đã có trong giỏ chưa
    $this->db->query("SELECT * FROM gio_hang WHERE ma_khach_hang = :makh AND ma_hoa = :mahoa");
    $this->db->bind(':makh', $maKH);
    $this->db->bind(':mahoa', $maHoa);
    $row = $this->db->single();

    if ($row) {
        // Nếu đã có, cập nhật số lượng (cộng dồn)
        $this->db->query("UPDATE gio_hang 
                          SET so_luong = so_luong + :sl 
                          WHERE ma_khach_hang = :makh AND ma_hoa = :mahoa");
    } else {
        // Nếu chưa có, thêm mới
        $this->db->query("INSERT INTO gio_hang (ma_khach_hang, ma_hoa, so_luong) 
                          VALUES (:makh, :mahoa, :sl)");
    }

    $this->db->bind(':makh', $maKH);
    $this->db->bind(':mahoa', $maHoa);
    $this->db->bind(':sl', $soLuong);

    return $this->db->execute();
}


   



  public function laySoLuongTrongGio($maKH, $maHoa) {
    $this->db->query("SELECT so_luong FROM gio_hang WHERE ma_khach_hang = :makh AND ma_hoa = :mahoa");
    $this->db->bind(':makh', $maKH);
    $this->db->bind(':mahoa', $maHoa);
    $row = $this->db->single(); // Trả về object
    return $row ? (int)$row->so_luong : 0; // ✅ Dùng object-style
}



}
