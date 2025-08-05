<?php
// require_once 'app/models/M_hoa.php';
// require_once __DIR__ . '/../core/Controller.php';
// require_once __DIR__ . '/../models/ProductModel.php';
class HomeController extends Controller
{
    // Trang chủ
    public function index()
    {
        $productModel = $this->model('ProductModel');

        $data['title'] = "Trang chủ Shop hoa";
        $data['hoa_moi'] = $productModel->layHoaMoi();                  // hoa mới
        $data['hoa_ban_chay'] = $productModel->layHoaBanChay();        // hoa bán chạy
        $data['hoa_khuyen_mai'] = $productModel->layHoaKhuyenMai();    // hoa khuyến mãi

        $this->view('home/index', $data);
    }

    // Trang giới thiệu
    public function about()
    {
        $data['title'] = "Về chúng tôi";
        $this->view('home/about', $data);
    }



       public function check_hoadon()
{
   
 // Đường dẫn từ public/index.php

    // Xử lý khi người dùng gửi mã đơn hàng
    $order = null;
    if (isset($_GET['order_code'])) {
        $order_code = trim($_GET['order_code']);

        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_code = ?");
        $stmt->execute([$order_code]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $data['title'] = "Kiểm tra hóa đơn";
    $data['order'] = $order;

    $this->view('pages/check_hoadon', $data);
}

   
//    public function hoa_moi() {
//     $productModel = new ProductModel();
//     $ds_hoa = $productModel->getHoaMoi();

//     $this->view('products/hoa_moi', $data);
//    }

   
    // Gọi model để lấy hoa mới & tổng số
    // app/controllers/HomeController.php hoặc ProductController.php

//    public function hoa_moi() {
//     $productModel = $this->model('ProductModel');

//     $limit = 9;
//     $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
//     $start = ($page - 1) * $limit;

//     $data['title'] = "Hoa Mới";
//     $data['ds_hoa'] = $productModel->getHoaMoi($start, $limit);
//     $data['tong_hoa'] = $productModel->countHoaMoi();
//     $data['limit'] = $limit;
//     $data['page'] = $page;

//     $this->view('products/hoa_moi', $data);
// }


    
}


