<?php
require_once __DIR__ . '/../models/KhachHangModel.php';
require_once __DIR__ . '/../models/GioHangModel.php';
class AuthController extends Controller {
    private $khachHangModel;

    public function __construct() {
        $this->khachHangModel = new KhachHangModel();
    }

    public function index() {
        // Điều hướng đến login
        header("Location: /shophoa/public/auth/login");
        exit;
    }

    public function register() {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ten       = trim($_POST['ten_khach_hang']);
            $phai      = $_POST['phai'] ?? '';
            $email     = trim($_POST['email']);
            $diachi    = trim($_POST['dia_chi']);
            $dienthoai = trim($_POST['dien_thoai']);
            $matkhau   = $_POST['mat_khau'];

            // Kiểm tra hợp lệ
            if (empty($ten) ||  !isset($_POST['phai'])  || empty($email) || empty($diachi) || empty($dienthoai) || empty($matkhau)) {
                $message = '❌ Vui lòng điền đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = '❌ Email không hợp lệ.';
            } elseif (!preg_match('/^[0-9]{8,15}$/', $dienthoai)) {
                $message = '❌ Số điện thoại không hợp lệ.';
            } elseif (strlen($matkhau) < 6) {
                $message = '❌ Mật khẩu phải có ít nhất 6 ký tự.';
            } elseif ($this->khachHangModel->getKhachHangByEmail($email)) {
                $message = '❌ Email đã tồn tại.';
            } else {
                $hashMatKhau = password_hash($matkhau, PASSWORD_DEFAULT);
                $success = $this->khachHangModel->createKhachHang($ten, $phai, $email, $diachi, $dienthoai, $hashMatKhau);

                if ($success) {
                    $message = '✅ Đăng ký thành công! Bạn có thể đăng nhập.';
                } else {
                    $message = '❌ Lỗi khi thêm khách hàng vào CSDL.';
                }
            }
        }

        $this->view('auth/register', ['message' => $message]);
    }

    public function login() {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $matkhau = $_POST['mat_khau'];

            if (empty($email) || empty($matkhau)) {
                $message = '❌ Vui lòng điền đầy đủ email và mật khẩu.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = '❌ Email không hợp lệ.';
            } else {
                $khach = $this->khachHangModel->getKhachHangByEmail($email);



                if ($khach && password_verify($matkhau, $khach->matKhau)) {
                    
                    session_start();
                    $_SESSION['user'] = [
                         'id' => $khach->ma_khach_hang,
                         'ten_khach_hang' => $khach->ten_khach_hang, // ✅ Sửa đúng tên cột
                          'email' => $khach->email
                    ];

                      // ✅ GỌI MODEL để load giỏ hàng từ DB (nếu có)
    
    $maKhach = $khach->ma_khach_hang;
    $gioModel = new GioHangModel();

// Lấy giỏ hàng từ DB
    $gioDB = $gioModel->layGioHangTheoKhach($maKhach);

// Chuyển vào session
    $_SESSION['cart'] = [];
    foreach ($gioDB as $item) {
    $_SESSION['cart'][$item->ma_hoa] = $item->so_luong;
}

                     $_SESSION['flash_message'] = '✅ Đăng nhập thành công!';
                   // Nếu có dữ liệu mua ngay đang chờ => chuyển tới xử lý mua ngay
if (isset($_SESSION['pending_muangay'])) {
    header("Location: /shophoa/public/index.php?url=giohang/muangay");
    exit;
} else {
    header("Location: /shophoa/public");
    exit;
}

                    exit;
                } else {
                    $message = '❌ Email hoặc mật khẩu không đúng.';
                }
            }
        }

        $this->view('auth/login', ['message' => $message]);
    }

  public function logout() {
    session_start();
    unset($_SESSION['user']);
    unset($_SESSION['cart']); // ✅ Xóa luôn giỏ hàng trong session
    $_SESSION['flash_message'] = '✅ Bạn đã đăng xuất thành công!';
    header("Location: /shophoa/public/trang-chu");
    exit();
}



public function them() {
    session_start();
    $maHoa = $_POST['ma_hoa'];
    $soLuong = $_POST['so_luong'] ?? 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Cập nhật session
    if (isset($_SESSION['cart'][$maHoa])) {
        $_SESSION['cart'][$maHoa] += $soLuong;
    } else {
        $_SESSION['cart'][$maHoa] = $soLuong;
    }

    // Nếu đã đăng nhập thì lưu vào DB
    if (isset($_SESSION['user'])) {
        require_once __DIR__ . '/../models/GioHangModel.php';
        $gioHangModel = new GioHangModel();
        $gioHangModel->themHoacCapNhat($_SESSION['user']['id'], $maHoa, $soLuong);
    }

    header("Location: /shophoa/public/gio-hang");
    exit;
}



}
