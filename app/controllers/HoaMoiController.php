<?php

class HoaMoiController extends Controller {
    public function index() {
        $productModel = $this->model('ProductModel');
        
        // Lấy trang hiện tại (mặc định là 1)
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 2;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        // GỌI HÀM ĐẾM TỔNG SỐ SẢN PHẨM KHUYẾN MÃI
        $tongSoHoaMoi = $productModel->tongSoHoaMoi();

        // Lấy danh sách hoa khuyến mãi
        $dsHoaMoi = $productModel->layHoaMoi($offset, $limit);

        // Truyền dữ liệu sang view
        $this->view('products/hoa_moi', [
            'dsHoaMoi' => $dsHoaMoi,
            'total' => $tongSoHoaMoi,
            'limit' => $limit,
            'currentPage' => $page,
             'pageTitle' => '🌸 Danh sách Hoa Mới | Shop Hoa Tươi 🌸'
        ]);
    }
}