<?php
require_once __DIR__ . '/../../app/models/ProductModel.php';

class QlspController extends Controller {
    private $hoaModel;

    public function __construct() {
        $this->hoaModel = new ProductModel();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        $limit = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;

        // Lấy danh sách sản phẩm và tổng số
        $products = $this->hoaModel->getProducts($offset, $limit);
        $total = $this->hoaModel->countProducts();
        $totalPages = ceil($total / $limit);

        // Lấy thông báo từ session
        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['success'], $_SESSION['error']);

        // Gửi dữ liệu sang view, không lặp header nếu bạn đã có layout riêng
        $this->view('admin/sanpham', [
            'sanpham' => $products,
            'success' => $success,
            'error' => $error,
            'totalPages' => $totalPages,
            'currentPage' => $page
        ], false); // false: KHÔNG include header/footer chung
    }
}
