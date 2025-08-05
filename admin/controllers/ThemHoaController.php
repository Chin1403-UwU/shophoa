<?php

require_once __DIR__ . '/../../app/models/ProductModel.php';

class ThemHoaController extends Controller {
    private $hoaModel;
    private $baseUrl;

    public function __construct() {
        $this->hoaModel = new ProductModel();
        $this->baseUrl = '/shophoa/'; // Điều chỉnh đúng base URL dự án
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        $data = [
            'TenHoa' => '',
            'TenHoa_URL' => '',
            'Gia' => '',
            'GiaKhuyenMai' => '',
            'ThanhPhan' => '',
            'NoiDung' => '',
            'SoLuongSP' => '',
            'MaLoai' => '',
            'ThoiGian' => '',
            'Hinh' => '',
            'TenHoa_err' => '',
            'TenHoa_URL_err' => '',
            'Gia_err' => '',
            'GiaKhuyenMai_err' => '',
            'ThanhPhan_err' => '',
            'NoiDung_err' => '',
            'SoLuongSP_err' => '',
            'MaLoai_err' => '',
            'ThoiGian_err' => '',
            'Hinh_err' => '',
            'title' => 'Thêm hoa',
            'baseUrl' => $this->baseUrl,
            'loaiHoa' => $this->hoaModel->getAllLoaiHoa()
        ];

        $this->view('product/add', $data,false);
    }

    public function addHoa() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'TenHoa' => trim($_POST['TenHoa'] ?? ''),
                'TenHoa_URL' => trim($_POST['TenHoa_URL'] ?? ''),
                'Gia' => filter_var($_POST['Gia'] ?? 0, FILTER_VALIDATE_FLOAT),
                'GiaKhuyenMai' => filter_var($_POST['GiaKhuyenMai'] ?? 0, FILTER_VALIDATE_FLOAT),
                'ThanhPhan' => trim($_POST['ThanhPhan'] ?? ''),
                'NoiDung' => trim($_POST['NoiDung'] ?? ''),
                'SoLuongSP' => filter_var($_POST['SoLuongSP'] ?? 0, FILTER_VALIDATE_INT),
                'MaLoai' => filter_var($_POST['MaLoai'] ?? 0, FILTER_VALIDATE_INT),
                'ThoiGian' => $_POST['ThoiGian'] ?? date('Y-m-d'),
                'Hinh' => '',
                'TenHoa_err' => '',
                'TenHoa_URL_err' => '',
                'Gia_err' => '',
                'GiaKhuyenMai_err' => '',
                'ThanhPhan_err' => '',
                'NoiDung_err' => '',
                'SoLuongSP_err' => '',
                'MaLoai_err' => '',
                'ThoiGian_err' => '',
                'Hinh_err' => '',
                'baseUrl' => $this->baseUrl
            ];

            // Validate
            if (empty($data['TenHoa'])) $data['TenHoa_err'] = 'Vui lòng nhập tên hoa';
            if (empty($data['TenHoa_URL'])) $data['TenHoa_URL_err'] = 'Vui lòng nhập URL hoa';
            if ($data['Gia'] <= 0) $data['Gia_err'] = 'Giá phải lớn hơn 0';
            if ($data['GiaKhuyenMai'] < 0) $data['GiaKhuyenMai_err'] = 'Giá khuyến mãi không hợp lệ';
            if (empty($data['ThanhPhan'])) $data['ThanhPhan_err'] = 'Vui lòng nhập thành phần';
            if (empty($data['NoiDung'])) $data['NoiDung_err'] = 'Vui lòng nhập nội dung';
            if ($data['SoLuongSP'] < 0) $data['SoLuongSP_err'] = 'Số lượng không hợp lệ';
            if ($data['MaLoai'] <= 0) $data['MaLoai_err'] = 'Vui lòng chọn loại hoa';
            if (empty($data['ThoiGian'])) $data['ThoiGian_err'] = 'Vui lòng chọn thời gian';

            // Upload hình
            if (isset($_FILES['Hinh']) && $_FILES['Hinh']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/images/hoa/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $originalName = basename($_FILES['Hinh']['name']);
                $fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($fileType, $allowedTypes)) {
                    $fileName = time() . '_' . $originalName;
                    $destination = $uploadDir . $fileName;

                    if (move_uploaded_file($_FILES['Hinh']['tmp_name'], $destination)) {
                        $data['Hinh'] = $fileName;
                    } else {
                        $data['Hinh_err'] = 'Lỗi khi lưu file hình.';
                    }
                } else {
                    $data['Hinh_err'] = 'Chỉ cho phép hình JPG, JPEG, PNG, GIF.';
                }
            } else {
                $data['Hinh_err'] = 'Vui lòng chọn hình ảnh sản phẩm.';
            }

            // Nếu không có lỗi
            if (
                empty($data['TenHoa_err']) && empty($data['TenHoa_URL_err']) &&
                empty($data['Gia_err']) && empty($data['GiaKhuyenMai_err']) &&
                empty($data['ThanhPhan_err']) && empty($data['NoiDung_err']) &&
                empty($data['SoLuongSP_err']) && empty($data['MaLoai_err']) &&
                empty($data['ThoiGian_err']) && empty($data['Hinh_err'])
            ) {
                if ($this->hoaModel->addHoa($data)) {
                    $_SESSION['success'] = 'Thêm hoa thành công!';
                     header("Location: index.php?url=qlsp");
                    exit;
                } else {
                    die('Thêm hoa thất bại!');
                }
            } else {
                // Trả lại form nếu có lỗi
                $data['title'] = 'Thêm hoa';
                $data['loaiHoa'] = $this->hoaModel->getAllLoaiHoa();
                $this->view('product/add', $data,false);
            }
        } else {
            $this->index();
        }
    }
}
