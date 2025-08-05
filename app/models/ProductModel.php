<?php
// app/models/ProductModel.php

class ProductModel {
    private $db;
    private $table = 'hoa';

    public function __construct() {
        $this->db = new Database;
    }

    public function layHoaMoi($start = 0, $limit = 9) {
        $this->db->query("SELECT * FROM hoa ORDER BY MaHoa DESC LIMIT :start, :limit");
        $this->db->bind(':start', (int)$start);
        $this->db->bind(':limit', (int)$limit);
        return $this->db->resultSet();
    }

    public function tongSoHoaMoi() {
        $this->db->query("SELECT COUNT(*) AS total FROM hoa");
        $result = $this->db->single();
        return $result->total ?? 0;
    }

    public function layHoaBanChay($start = 0, $limit = 9) {
        $this->db->query("SELECT * FROM hoa ORDER BY SoLuongSP DESC LIMIT :start, :limit");
        $this->db->bind(':start', (int)$start);
        $this->db->bind(':limit', (int)$limit);
        return $this->db->resultSet();
    }

    public function tongSoHoaBanChay() {
        $this->db->query("SELECT COUNT(*) as total FROM hoa WHERE SoLuongSP >= 5");
        $result = $this->db->single();
        return $result->total ?? 0;
    }

    public function layHoaKhuyenMai($start = 0, $limit = 9) {
        $this->db->query("
            SELECT * FROM hoa 
            WHERE GiaKhuyenMai > 0 AND GiaKhuyenMai < Gia 
            ORDER BY (Gia - GiaKhuyenMai) DESC 
            LIMIT :start, :limit
        ");
        $this->db->bind(':start', (int)$start);
        $this->db->bind(':limit', (int)$limit);
        return $this->db->resultSet();
    }

    public function tongSoHoaKhuyenMai() {
        $this->db->query("SELECT COUNT(*) AS total FROM hoa WHERE GiaKhuyenMai < Gia");
        $result = $this->db->single();
        return $result->total ?? 0;
    }

    public function layTatCaHoa() {
        $this->db->query("SELECT * FROM hoa ORDER BY MaHoa DESC");
        return $this->db->resultSet();
    }

    public function getProducts($offset = 0, $limit = 10) {
        $this->db->query("SELECT * FROM hoa LIMIT :offset, :limit");
        $this->db->bind(':offset', (int)$offset);
        $this->db->bind(':limit', (int)$limit);
        return $this->db->resultSet();
    }

    public function countProducts() {
        $this->db->query("SELECT COUNT(*) as total FROM hoa");
        $row = $this->db->single();
        return $row->total ?? 0;
    }

   public function addHoa($data) {
    $this->db->query("INSERT INTO hoa 
        (TenHoa, TenHoa_URL, Gia, GiaKhuyenMai, ThanhPhan, NoiDung, Hinh, MaLoai, ThoiGian, SoLuongSP)
        VALUES 
        (:TenHoa, :TenHoa_URL, :Gia, :GiaKhuyenMai, :ThanhPhan, :NoiDung, :Hinh, :MaLoai, :ThoiGian, :SoLuongSP)
    ");

    // Chỉ bind đúng 10 biến
    $this->db->bind(':TenHoa', $data['TenHoa']);
    $this->db->bind(':TenHoa_URL', $data['TenHoa_URL']);
    $this->db->bind(':Gia', $data['Gia']);
    $this->db->bind(':GiaKhuyenMai', $data['GiaKhuyenMai']);
    $this->db->bind(':ThanhPhan', $data['ThanhPhan']);
    $this->db->bind(':NoiDung', $data['NoiDung']);
    $this->db->bind(':Hinh', $data['Hinh']);
    $this->db->bind(':MaLoai', $data['MaLoai']);
    $this->db->bind(':ThoiGian', $data['ThoiGian']);
    $this->db->bind(':SoLuongSP', $data['SoLuongSP']);

    return $this->db->execute();
}


    public function getProductById($id) {
        $this->db->query("
            SELECT hoa.*, loai_hoa.TenLoai 
            FROM hoa 
            LEFT JOIN loai_hoa ON hoa.MaLoai = loai_hoa.MaLoai 
            WHERE hoa.MaHoa = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateHoa($data) {
        $this->db->query("UPDATE hoa SET 
            TenHoa = :TenHoa,
            TenHoa_URL = :TenHoa_URL,
            Gia = :Gia,
            GiaKhuyenMai = :GiaKhuyenMai,
            ThanhPhan = :ThanhPhan,
            NoiDung = :NoiDung,
            Hinh = :Hinh,
            MaLoai = :MaLoai,
            ThoiGian = :ThoiGian,
            SoLuongSP = :SoLuongSP
            WHERE MaHoa = :MaHoa
        ");
        foreach ($data as $key => $value) {
            $this->db->bind(':' . $key, $value);
        }
        return $this->db->execute();
    }

    public function getAllLoaiHoa() {
        $this->db->query("SELECT * FROM loai_hoa");
        return $this->db->resultSet();
    }

    public function deleteHoa($id) {
        $this->db->query("DELETE FROM hoa WHERE MaHoa = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getHoaTheoLoai($maLoai) {
        $this->db->query("SELECT * FROM hoa WHERE MaLoai = :maloai");
        $this->db->bind(':maloai', $maLoai);
        return $this->db->resultSet();
    }

    public function getProductsByLoai($maLoai, $excludeMaHoa = null, $limit = 4) {
        $sql = "SELECT * FROM hoa WHERE MaLoai = :maLoai";
        if ($excludeMaHoa) {
            $sql .= " AND MaHoa != :maHoa";
        }
        $sql .= " LIMIT :limit";

        $this->db->query($sql);
        $this->db->bind(':maLoai', $maLoai);
        if ($excludeMaHoa) {
            $this->db->bind(':maHoa', $excludeMaHoa);
        }
        $this->db->bind(':limit', (int)$limit);

        return $this->db->resultSet();
    }

    public function getSoLuongTon($maHoa) {
        $this->db->query("SELECT SoLuongSP FROM hoa WHERE MaHoa = :maHoa");
        $this->db->bind(':maHoa', $maHoa);
        $result = $this->db->single();
        return $result ? $result->SoLuongSP : 0;
    }

    public function searchByName($keyword) {
        $this->db->query("SELECT * FROM hoa WHERE TenHoa COLLATE utf8_general_ci LIKE :keyword");
        $this->db->bind(':keyword', '%' . $keyword . '%');
        return $this->db->resultSet();
    }

//   public function truSoLuongTon($maHoa, $soLuong) {
//     $this->db->query("
//         UPDATE hoa 
//         SET SoLuongSP = SoLuongSP - :soLuong 
//         WHERE MaHoa = :maHoa AND SoLuongSP >= :soLuong
//     ");
//     $this->db->bind(':soLuong', $soLuong);
//     $this->db->bind(':maHoa', $maHoa);
//     $this->db->execute();

//     // ✅ Kiểm tra có thực sự cập nhật không
//     return $this->db->rowCount() > 0;
// }

       public function truSoLuongTon($maHoa, $soLuong) {
    // Debug trước khi chạy query
    // echo "Trừ $soLuong sản phẩm khỏi hoa $maHoa<br>";

    // Truy vấn và kiểm tra tồn kho hiện tại
    $this->db->query("SELECT SoLuongSP FROM hoa WHERE MaHoa = :maHoa");
    $this->db->bind(':maHoa', $maHoa);
    $tonKho = $this->db->single();

    if (!$tonKho || $tonKho->SoLuongSP < $soLuong) {
        // echo "Không đủ tồn kho hoặc không tìm thấy sản phẩm<br>";
        return false;
    }

    // Trừ số lượng tồn
    $this->db->query("
        UPDATE hoa 
        SET SoLuongSP = SoLuongSP - :soLuong 
        WHERE MaHoa = :maHoa
    ");
    $this->db->bind(':soLuong', (int)$soLuong);
    $this->db->bind(':maHoa', $maHoa);
    $this->db->execute();

    return $this->db->rowCount() > 0;
}





    public function congSoLuongTon($maHoa, $soLuong) {
        $this->db->query("UPDATE hoa SET SoLuongSP = SoLuongSP + :soLuong WHERE MaHoa = :maHoa");
        $this->db->bind(':soLuong', $soLuong);
        $this->db->bind(':maHoa', $maHoa);
        return $this->db->execute();
    }

    // public function tangSoLuongTon($maHoa, $soLuong) {
    //     $this->db->query("UPDATE hoa SET SoLuongSP = SoLuongSP + :soluong WHERE MaHoa = :mahoa");
    //     $this->db->bind(':soluong', $soLuong);
    //     $this->db->bind(':mahoa', $maHoa);
    //     return $this->db->execute();
    // }



   // Thêm hóa đơn mới
public function themHoaDon($maKH, $ngayDat, $trangThai, $tongTien,$phuongThuc) {
    $this->db->query("INSERT INTO hoa_don (ma_khach_hang, ngay_dat, trang_thai, tong_thanh_tien,phuong_thuc) 
                      VALUES (:makh, :ngaydat, :trangthai, :tongtien, :phuongThuc)");
    $this->db->bind(':makh', $maKH);
    $this->db->bind(':ngaydat', $ngayDat);
    $this->db->bind(':trangthai', $trangThai);
    $this->db->bind(':tongtien', $tongTien);
    $this->db->bind(':phuongThuc', $phuongThuc);
    
    $this->db->execute();
}

// Lấy mã hóa đơn mới nhất của khách hàng
public function layMaHoaDonMoiNhat($maKH) {
    $this->db->query("SELECT ma_hoa_don FROM hoa_don WHERE ma_khach_hang = :makh ORDER BY ma_hoa_don DESC LIMIT 1");
    $this->db->bind(':makh', $maKH);
    $row = $this->db->single();
    return $row ? $row->ma_hoa_don : null;
}

// Thêm chi tiết hóa đơn
public function themChiTietHoaDon($maHoa, $soLuong, $maHoaDon) {
    $this->db->query("INSERT INTO chi_tiet_hoa_don (MaHoa, so_luong, ma_hoa_don) 
                      VALUES (:mahoa, :soluong, :mahd)");
    $this->db->bind(':mahoa', $maHoa);
    $this->db->bind(':soluong', $soLuong);
    $this->db->bind(':mahd', $maHoaDon);
    $this->db->execute();
}
       



}




  


    






    // Bạn có thể thêm các phương thức khác ở đây (addProduct, updateProduct, deleteProduct...)
