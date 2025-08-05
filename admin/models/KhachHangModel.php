<?php
class KhachHangModel
{
    private $conn;

    public function __construct()
    {
        require_once(__DIR__ . '/../../config/database.php');
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function layTatCaKhachHang()
    {
        try {
            $sql = "SELECT * FROM khach_hang";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {

            echo "Lỗi truy vấn: " . $e->getMessage();
            return [];
        }
    }

    public function timKhachHangTheoTuKhoa($keyword)
{
    try {
        $sql = "SELECT * FROM khach_hang WHERE ten_khach_hang LIKE :kw OR email LIKE :kw";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':kw', '%' . $keyword . '%');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Lỗi truy vấn: " . $e->getMessage();
        return [];
    }
}

public function layKhachHangTheoId($id)
{
    try {
        $sql = "SELECT * FROM khach_hang WHERE ma_khach_hang = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Lỗi truy vấn: " . $e->getMessage();
        return null;
    }
}

public function layKhachHangPhanTrang($limit, $offset)
{
    try {
        $sql = "SELECT * FROM khach_hang LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Lỗi truy vấn: " . $e->getMessage();
        return [];
    }
}

public function demTongSoKhachHang()
{
    try {
        $sql = "SELECT COUNT(*) as tong FROM khach_hang";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['tong'];
    } catch (PDOException $e) {
        echo "Lỗi truy vấn: " . $e->getMessage();
        return 0;
    }
}



     

}