<?php
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/AdminModel.php';

class AdminController extends Controller
{
    private $model;

    public function __construct() {
        $this->model = new AdminModel();
    }

    // ✅ Hiển thị form đăng nhập
    public function dangNhap()
    {
        // Nếu đã đăng nhập thì chuyển sang trang chủ admin
        if (isset($_SESSION['admin'])) {
           header("Location: /shophoa/admin/public/");

            exit;
        }

        $this->view('admin/login'); // Hiển thị form login
    }

    // ✅ Xử lý dữ liệu khi bấm submit
    public function xuLyDangNhap()
    {
        $username = $_POST['ten_dang_nhap'] ?? '';
        $password = $_POST['mat_khau'] ?? '';

        $admin = $this->model->layAdminTheoTenDangNhap($username);

        if ($admin && password_verify($password, $admin->mat_khau)) {
            $_SESSION['admin'] = [
                'ma_quan_tri' => $admin->ma_quan_tri,
                'ho_ten' => $admin->ho_ten,
                'quyen_han' => $admin->quyen_han
            ];
           header('Location: /shophoa/admin/public/');
            exit;
        } else {
            $error = "Tài khoản hoặc mật khẩu không đúng!";
            $this->view('admin/login', ['error' => $error]);
        }
    }

     public function dangXuat() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    unset($_SESSION['admin']);
    unset($_SESSION['admin_name']);
    
    session_destroy(); // Xoá toàn bộ session nếu cần

    header('Location: /shophoa/public/admin/dangNhap');
    exit;
}


    public function index()
    {
        header("Location: /shophoa/public/admin/dangNhap");
        exit;
    }
}
