<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ProductModel.php';

class ChiTietHoaController extends Controller {
    private $hoaModel;

    public function __construct() {
        $this->hoaModel = new ProductModel();
    }

   public function index($id) {
    if (!$id) {
        die("Không có ID sản phẩm cần xem.");
    }

    $hoa = $this->hoaModel->getProductById($id);
     if (!$hoa) {
        die("Không tìm thấy sản phẩm có ID: $id");
    }
 
    
        // Lấy MaLoai từ sản phẩm vừa lấy
        $maLoai = $hoa->MaLoai;

        // Lấy các sản phẩm cùng loại (trừ chính sản phẩm hiện tại)
        $sanphamCungLoai = $this->hoaModel->getProductsByLoai($maLoai, $excludeMaHoa = $hoa->MaHoa, $limit = 4);


   



    $this->view('shop/detail', [
        'hoa' => $hoa,
        'sanphamCungLoai' => $sanphamCungLoai
    ]);
}

}
