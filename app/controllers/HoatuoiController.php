<?php
// app/controllers/HoatuoiController.php
require_once '../app/core/Controller.php';
require_once '../app/models/FlowerModel.php';

class HoatuoiController extends Controller {
    private $model;
    private $limit = 8; // số sản phẩm mỗi trang

    public function __construct() {
        $this->model = new FlowerModel();
    }

    // ✅ Hiển thị tất cả hoa (nếu cần)
    public function index() {
    $page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
    $limit = 8;
    $offset = ($page - 1) * $limit;

    $flowers = $this->model->getAllWithPaging($offset, $limit);
    $total = $this->model->countAll();
    $totalPages = ceil($total / $limit);

    $data = [
        'title' => 'Tất cả hoa tươi',
        'flowers' => $flowers,
        'currentPage' => $page,
        'totalPages' => $totalPages,
        'action' => 'index' // dùng cho phân trang
    ];

    $this->view('hoatuoi/loaihoa', $data);
}

    // ✅ Hoa hộp - MaLoai = 2
    public function hoahop() {
        $this->showByTypeWithPaging(2, 'Hoa hộp', 'hoahop');
    }

    // ✅ Hoa cắm giỏ - MaLoai = 3
    public function hoagio() {
        $this->showByTypeWithPaging(3, 'Hoa cắm giỏ', 'hoagio');
    }

    // ✅ Hoa đại sảnh - MaLoai = 4
    public function hoadaisanh() {
        $this->showByTypeWithPaging(4, 'Hoa đại sảnh', 'hoadaisanh');
    }

    // ✅ Hoa cắm bình - MaLoai = 5
    public function hoabinh() {
        $this->showByTypeWithPaging(5, 'Hoa cắm bình', 'hoabinh');
    }

    // ✅ Hoa cầm tay - MaLoai = 6
    public function hoacamtay() {
        $this->showByTypeWithPaging(6, 'Hoa cầm tay', 'hoacamtay');
    }

    // ✅ Hàm chung hiển thị hoa theo loại + phân trang
    private function showByTypeWithPaging($maLoai, $title, $action) {
        $page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
        $offset = ($page - 1) * $this->limit;

        $flowers = $this->model->getProductsByTypeWithPaging($maLoai, $offset, $this->limit);
        $total = $this->model->countProductsByType($maLoai);
        $totalPages = ceil($total / $this->limit);

        $data = [
            'title' => $title,
            'flowers' => $flowers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'action' => $action,
            'maLoai' => $maLoai
        ];

        $this->view('hoatuoi/loaihoa', $data);
    }

   public function gia_500_1000() {
    // Lấy trang hiện tại
    $page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
    $limit = 8;
    $offset = ($page - 1) * $limit;

    // Giá trị giới hạn
    $minPrice = 500000;
    $maxPrice = 1000000;

    // Lấy dữ liệu từ model
    $flowers = $this->model->getProductsByPriceRange($minPrice, $maxPrice, $limit, $offset);
    $total = $this->model->countByPriceRange($minPrice, $maxPrice);
    $totalPages = ceil($total / $limit);

    // Gửi dữ liệu sang view
    $data = [
        'title' => 'Hoa từ 500.000đ đến 1.000.000đ',
        'flowers' => $flowers,
        'currentPage' => $page,
        'totalPages' => $totalPages,
        'action' => 'gia_500_1000',
        'minPrice' => $minPrice,
        'maxPrice' => $maxPrice
    ];

    $this->view('hoatuoi/loaihoa', $data);
}



public function gia_0_500() {
    // Lấy trang hiện tại
    $page = isset($_GET['page']) ? max((int)$_GET['page'], 1) : 1;
    $limit = 8;
    $offset = ($page - 1) * $limit;

    // Giá trị giới hạn
    $minPrice = 0;
    $maxPrice = 500000;

    // Lấy dữ liệu từ model
    $flowers = $this->model->getProductsByPriceRange($minPrice, $maxPrice, $limit, $offset);
    $total = $this->model->countByPriceRange($minPrice, $maxPrice);
    $totalPages = ceil($total / $limit);

    // Gửi dữ liệu sang view
    $data = [
        'title' => 'Hoa từ 0đ đến 500.000đ',
        'flowers' => $flowers,
        'currentPage' => $page,
        'totalPages' => $totalPages,
        'action' => 'gia_0_500',
        'minPrice' => $minPrice,
        'maxPrice' => $maxPrice
    ];

    $this->view('hoatuoi/loaihoa', $data);
}


}
