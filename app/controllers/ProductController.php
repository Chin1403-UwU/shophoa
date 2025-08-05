<?php
// app/controllers/ProductController.php

require_once __DIR__ . '/../models/ProductModel.php';


class ProductController extends Controller {
    protected $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    // Hiển thị tất cả sản phẩm (nếu muốn dùng sau này)
    public function index() {
        $products = $this->productModel->getAllProducts();
        require_once './views/products/index.php';
    }

    // Hàm TÌM KIẾM sản phẩm theo tên
    public function search()
{
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

    require_once '../app/models/ProductModel.php';
    $productModel = new ProductModel();

    $results = $productModel->searchByName($keyword);

    // Truyền dữ liệu sang view
    $data = [
        'results' => $results,
        'keyword' => $keyword
    ];

    extract($data); // Tạo biến $results, $keyword dùng được trong view

    require_once '../app/views/products/search.php';
}



    // Hàm XEM CHI TIẾT 1 sản phẩm (nếu cần)
    public function detail($id) {
        $product = $this->productModel->getProductById($id);
        $keyword = htmlspecialchars($keyword); // Để an toàn XSS
        // Tạo biến để view dùng
        $data = [
        'results' => $results,
        'keyword' => $keyword
        ];

        // Gán từng biến ra ngoài để dùng trong view
        extract($data);
        require('../app/views/products/search.php');


    }
}

