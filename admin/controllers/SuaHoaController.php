<?php
session_start();
require_once __DIR__ . '/../../app/models/ProductModel.php';

class SuaHoaController extends Controller {
    private $hoaModel;

    public function __construct() {
        $this->hoaModel = new ProductModel();
    }

    private function slugify($string) {
        $slug = strtolower($string);
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $slug);
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return trim($slug, '-');
    }

    public function index() {
        $id = $_GET['id'] ?? null;
        if (!$id) die("Không có ID sản phẩm cần sửa.");
         $data['MaHoa'] = $id; // Ưu tiên lấy từ URL, không từ form


        $hoa = $this->hoaModel->getProductById($id);
        $dsLoai = $this->hoaModel->getAllLoaiHoa();

        if (!$hoa) die("Không tìm thấy sản phẩm có ID: $id");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];


          

            // Thu thập dữ liệu từ form
            $data = [
                'MaHoa'=>$id,
                'TenHoa' => trim($_POST['TenHoa'] ?? ''),
                'TenHoa_URL' => trim($_POST['TenHoa_URL'] ?? ''),
                'Gia' => trim($_POST['Gia'] ?? ''),
                'GiaKhuyenMai' => trim($_POST['GiaKhuyenMai'] ?? ''),
                'ThanhPhan' => trim($_POST['ThanhPhan'] ?? ''),
                'NoiDung' => trim($_POST['NoiDung'] ?? ''),
                'SoLuongSP' => trim($_POST['SoLuongSP'] ?? ''),
                'MaLoai' => trim($_POST['MaLoai'] ?? ''),
                'ThoiGian' => date('Y-m-d H:i:s')
            ];

            // ✅ Kiểm tra các trường bắt buộc
            if (empty($data['TenHoa'])) $errors[] = "Tên hoa không được để trống.";
            if (empty($data['Gia']) || !is_numeric($data['Gia']) || $data['Gia'] < 0) $errors[] = "Giá phải là số không âm.";
            if ($data['GiaKhuyenMai'] !== '' && (!is_numeric($data['GiaKhuyenMai']) || $data['GiaKhuyenMai'] < 0)) $errors[] = "Giá khuyến mãi phải là số không âm.";
            if (!is_numeric($data['SoLuongSP']) || $data['SoLuongSP'] < 0) $errors[] = "Số lượng phải là số không âm.";
            if (empty($data['MaLoai'])) $errors[] = "Phải chọn loại hoa.";
            if (empty($data['TenHoa_URL'])) $data['TenHoa_URL'] = $this->slugify($data['TenHoa']);

            // ✅ Nếu có lỗi, trả lại form
            if (!empty($errors)) {
                $_SESSION['error'] = implode('<br>', $errors);
                header("Location: index.php?url=suaHoa&id=" . $id);
                exit;
            }

            // ✅ Xử lý ảnh
            if (isset($_FILES['Hinh']) && $_FILES['Hinh']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = dirname(__DIR__, 2) . '/public/images/hoa';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                $fileName = basename($_FILES['Hinh']['name']);
                $targetPath = $uploadDir . '/' . $fileName;

                if (move_uploaded_file($_FILES['Hinh']['tmp_name'], $targetPath)) {
                    $data['Hinh'] = $fileName;
                }
            } else {
                $data['Hinh'] = $_POST['HinhCu'] ?? ($hoa['Hinh'] ?? '');
            }

            // ✅ Cập nhật
              
            $result = $this->hoaModel->updateHoa($data);
            if ($result) {
                $_SESSION['success'] = 'Cập nhật hoa thành công!';
                header("Location: index.php?url=qlsp");
                exit;
            } else {
                $_SESSION['error'] = 'Cập nhật thất bại. Vui lòng thử lại.';
            }
        }

        // Hiển thị form sửa
        $this->view('product/edit', ['hoa' => $hoa, 'dsLoai' => $dsLoai],false);
    }
}
