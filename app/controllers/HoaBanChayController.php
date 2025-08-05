<?php

class HoaBanChayController extends Controller {
   public function index() {
    $model = new ProductModel();

    // Lấy trang hiện tại
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 2;
    $limit = 9;
    $start = ($currentPage - 1) * $limit;

    // Lấy danh sách hoa bán chạy
    $dsHoaBanChay = $model->layHoaBanChay($start, $limit);

    // Lấy tổng số hoa
    $tongSoHoaBanChay= $model->tongSoHoaBanChay();

    $this->view("products/hoa_ban_chay", [
        'dsHoaBanChay' => $dsHoaBanChay,
        'total' => $tongSoHoaBanChay,
        'limit' => $limit,
        'currentPage' => $currentPage,
        'pageTitle' => '🌟 Danh sách Hoa Bán Chạy | Shop Hoa Tươi🌟 '
    ]);
}

}

