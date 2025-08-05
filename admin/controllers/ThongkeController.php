<?php
require_once __DIR__ . '/../models/ThongkeModel.php';

class ThongkeController {
    private $model;

    public function __construct() {
        session_start();
        $this->model = new ThongkeModel();
    }

    public function index() {
        $doanhThuTheoNgay = $this->model->getDoanhThuTheoNgay();
        $tongDoanhThu = $this->model->getTongDoanhThu();
        $donHangTrangThai = $this->model->getDonHangTheoTrangThai();

        require_once __DIR__ . '/../views/admin/thongke.php';
    }
}
