<?php
session_start();

require_once __DIR__ . '/../models/AdminModel.php';

class Cai_dat_tai_khoanController {
    private $adminModel;

    public function __construct() {
        $this->adminModel = new AdminModel();
    }

    public function index() {
        // Kiểm tra đã đăng nhập chưa
        if (!isset($_SESSION['admin']['ma_quan_tri'])) {
            header('Location: /admin/dangNhap');
            exit;
        }

        $ma_quan_tri = $_SESSION['admin']['ma_quan_tri'];

        // Lấy thông tin admin (là object)
        $admin = $this->adminModel->layAdminTheoMa($ma_quan_tri);

        // Khởi tạo biến thông báo
        $error = '';
        $success = '';

        // Xử lý form submit đổi mật khẩu
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
            $mat_khau_cu = $_POST['old_password'] ?? '';
            $mat_khau_moi = $_POST['new_password'] ?? '';
            $xac_nhan_mat_khau_moi = $_POST['confirm_password'] ?? '';

            if (!$admin || !password_verify($mat_khau_cu, $admin->mat_khau)) {
                $error = "Mật khẩu cũ không đúng.";
            } elseif ($mat_khau_moi !== $xac_nhan_mat_khau_moi) {
                $error = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
            } else {
                $ketqua = $this->adminModel->doiMatKhau($ma_quan_tri, $mat_khau_moi);
                if ($ketqua) {
                    $success = "Đổi mật khẩu thành công!";
                    // Cập nhật lại thông tin admin mới nhất (nếu cần)
                    $admin = $this->adminModel->layAdminTheoMa($ma_quan_tri);
                } else {
                    $error = "Đổi mật khẩu thất bại, vui lòng thử lại.";
                }
            }
        }

        // Truyền biến $admin, $error, $success sang view
        require_once __DIR__ . '/../views/admin/doi-mat-khau.php';
    }
}
