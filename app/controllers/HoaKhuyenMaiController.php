<?php

class HoaKhuyenMaiController extends Controller {
    public function index() {
        $productModel = $this->model('ProductModel');

        // Lấy trang hiện tại (mặc định là 1)
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 2;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        // GỌI HÀM ĐẾM TỔNG SỐ SẢN PHẨM KHUYẾN MÃI
        $tongHoaKhuyenMai = $productModel->tongSoHoaKhuyenMai();

        // Lấy danh sách hoa khuyến mãi
        $dsHoaKhuyenMai = $productModel->layHoaKhuyenMai($offset, $limit);

        // Truyền dữ liệu sang view
        $this->view('products/hoa_khuyen_mai', [
            'dsHoaKhuyenMai' => $dsHoaKhuyenMai,
            'total' => $tongHoaKhuyenMai,
            'limit' => $limit,
            'currentPage' => $page,
             'pageTitle' => '💸 Danh sách Hoa Khuyến Mãi | Shop Hoa Tươi💸'
        ]);
    }
}
