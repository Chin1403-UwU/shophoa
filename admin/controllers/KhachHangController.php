<?php
require_once __DIR__ . '/../models/KhachHangModel.php';
require_once __DIR__ . '/../models/HoaDonModel.php'; // Quan trọng: Thêm dòng này

class KhachHangController
{
    private $khachHangModel;
    private $hoaDonModel;

    public function __construct()
    {
        $this->khachHangModel = new KhachHangModel();
        $this->hoaDonModel = new HoaDonModel(); // Quan trọng: Khởi tạo
    }

   public function index()
{
    $limit = 10; // số khách hàng mỗi trang
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    if (isset($_GET['keyword']) && !empty(trim($_GET['keyword']))) {
        $keyword = trim($_GET['keyword']);
        $danhSachKhachHang = $this->khachHangModel->timKhachHangTheoTuKhoa($keyword);
        $tongKhachHang = count($danhSachKhachHang);
    } else {
        $tongKhachHang = $this->khachHangModel->demTongSoKhachHang();
        $danhSachKhachHang = $this->khachHangModel->layKhachHangPhanTrang($limit, $offset);
    }

    $tongTrang = ceil($tongKhachHang / $limit);
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    require_once __DIR__ . '/../views/admin/index.php';
}


    public function chiTiet()
{
    if (!isset($_GET['id'])) {
        echo "Thiếu mã khách hàng.";
        return;
    }

    $id = $_GET['id'];
    $khachHang = $this->khachHangModel->layKhachHangTheoId($id);

    // Phân trang
    $limit = 5;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $start = ($page - 1) * $limit;

    // Lấy hóa đơn theo phân trang
    $dsHoaDon = $this->hoaDonModel->layHoaDonTheoKhachPhanTrang($id, $start, $limit);

    // Lấy chi tiết từng hóa đơn
    foreach ($dsHoaDon as &$hd) {
        $hd->chiTiet = $this->hoaDonModel->layChiTietHoaDon($hd->ma_hoa_don);
    }

    // Tính tổng trang
    $tongHoaDon = $this->hoaDonModel->demTongHoaDonTheoKhach($id);
    $tongTrang = ceil($tongHoaDon / $limit);

    // ✅ Truyền biến vào view
    require_once __DIR__ . '/../views/admin/chitiet.php';
}

}
