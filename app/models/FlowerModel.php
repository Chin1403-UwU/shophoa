<?php
require_once __DIR__ . '/../../config/database.php';

class FlowerModel extends database {

    public function getAll() {
        $sql = "SELECT * FROM hoa";
        $this->query($sql);
        return $this->resultSet();
    }

    public function getByType($tenLoai) {
        $this->query("
            SELECT hoa.* 
            FROM hoa 
            INNER JOIN loai_hoa ON hoa.MaLoai = loai_hoa.MaLoai 
            WHERE loai_hoa.TenLoai = :tenloai
        ");
        $this->bind(':tenloai', $tenLoai);
        return $this->resultSet();
    }

    public function getById($id) {
        $this->query("SELECT * FROM hoa WHERE id = :id");
        $this->bind(':id', $id);
        return $this->single();
    }

    public function getByPriceRange($min, $max) {
        $this->query("SELECT * FROM hoa WHERE Gia >= :min AND Gia <= :max");
        $this->bind(':min', $min);
        $this->bind(':max', $max);
        return $this->resultSet();
    }

    // ✅ Lấy sản phẩm theo loại và phân trang
    
// ✅ Lấy sản phẩm theo loại + phân trang
public function getProductsByTypeWithPaging($maLoai, $offset, $limit) {
    $this->query("
        SELECT hoa.*, loai_hoa.TenLoai 
        FROM hoa 
        INNER JOIN loai_hoa ON hoa.MaLoai = loai_hoa.MaLoai 
        WHERE hoa.MaLoai = :maLoai 
        LIMIT :offset, :limit
    ");
    $this->bind(':maLoai', $maLoai);
    $this->bind(':offset', (int)$offset, PDO::PARAM_INT);
    $this->bind(':limit', (int)$limit, PDO::PARAM_INT);
    return $this->resultSet();
}


    // ✅ Đếm số lượng sản phẩm theo loại
    public function countProductsByType($maLoai) {
        $this->query("SELECT COUNT(*) AS total FROM hoa WHERE MaLoai = :maLoai");
        $this->bind(':maLoai', $maLoai);
        $row = $this->single();
        return $row->total ?? 0;
    }
    

     public function getProductsByPriceRange($minPrice, $maxPrice, $limit, $offset) {
    $this->query("
        SELECT * FROM hoa 
        WHERE Gia BETWEEN :minPrice AND :maxPrice 
        LIMIT :limit OFFSET :offset
    ");
    $this->bind(':minPrice', $minPrice);
    $this->bind(':maxPrice', $maxPrice);
    $this->bind(':limit', (int)$limit, PDO::PARAM_INT);
    $this->bind(':offset', (int)$offset, PDO::PARAM_INT);
    return $this->resultSet();
}

public function countByPriceRange($minPrice, $maxPrice) {
    $this->query("SELECT COUNT(*) AS total FROM hoa WHERE Gia BETWEEN :minPrice AND :maxPrice");
    $this->bind(':minPrice', $minPrice);
    $this->bind(':maxPrice', $maxPrice);
    $result = $this->single();
    return $result ? $result->total : 0;
}

//✅ Lấy tất cả hoa có phân trang
public function getAllWithPaging($offset, $limit) {
    $this->query("SELECT * FROM hoa LIMIT :offset, :limit");
    $this->bind(':offset', (int)$offset, PDO::PARAM_INT);
    $this->bind(':limit', (int)$limit, PDO::PARAM_INT);
    return $this->resultSet();
}


// ✅ Đếm tổng số hoa
public function countAll() {
    $this->query("SELECT COUNT(*) AS total FROM hoa");
    $result = $this->single();
    return $result ? $result->total : 0;
}



}
