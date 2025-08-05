<?php
session_start();
require_once __DIR__ . '/../../app/models/ProductModel.php';

class XoaHoaController extends Controller {
    private $hoaModel;

    public function __construct() {
        $this->hoaModel = new ProductModel();
    }

    public function index() {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = "Không có ID sản phẩm cần xóa.";
            header("Location: index.php?url=qlsp");
            exit;
        }

        $result = $this->hoaModel->deleteHoa($id);

        if ($result) {
            $_SESSION['success'] = "Xóa hoa thành công!";
        } else {
            $_SESSION['error'] = "Xóa thất bại. Vui lòng thử lại.";
        }

       header("Location: index.php?url=qlsp");
        exit;
    }
}

