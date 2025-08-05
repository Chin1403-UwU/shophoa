<?php
require_once __DIR__ . '/../models/ThongkeModel.php';

class DashboardController {
    private $thongkeModel;

    public function __construct() {
        $this->thongkeModel = new ThongkeModel();
    }

    public function index() {
        $doanhThuTheoNgay = $this->thongkeModel->getDoanhThuTheoNgay();
        $tongDoanhThu = $this->thongkeModel->getTongDoanhThu();
        $donTheoTrangThai = $this->thongkeModel->getDonHangTheoTrangThai();
        $sanPhamSapHet = $this->thongkeModel->getSanPhamSapHet();
        $hoaDonMoiNhat = $this->thongkeModel->getHoaDonMoiNhat();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
}
