<?php
require_once __DIR__ . '/../models/HoaDonModel.php';

class HoadonController {
    private $hoaDonModel;

    public function __construct() {
        session_start();
        $this->hoaDonModel = new HoaDonModel();
    }

    public function index() {
        if (!isset($_SESSION['admin'])) {
            header("Location: /shophoa/public/admin/dangNhap");
            exit;
        }


         $limit = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;

    $start = ($page - 1) * $limit;

    // Lấy dữ liệu
    $danhSachHoaDon = $this->hoaDonModel->getHoaDonTheoTrang($start, $limit);
    $tongSoHoaDon = $this->hoaDonModel->demTongHoaDon();
    $tongSoTrang = ceil($tongSoHoaDon / $limit);

        // $danhSachHoaDon = $this->hoaDonModel->layDanhSachHoaDon();




        require_once __DIR__ . '/../views/admin/hoadon.php';
    }

    public function capnhattrangthai() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $maHoaDon = $_POST['ma_hoa_don'] ?? null;
            $trangThaiMoi = $_POST['trang_thai'] ?? null;

            if ($maHoaDon && $trangThaiMoi) {
                $this->hoaDonModel->capNhatTrangThaiHoaDon($maHoaDon, $trangThaiMoi);
            }
        }
        header("Location: /shophoa/admin/public/index.php?url=hoadon");

        exit;
    }

     



}

