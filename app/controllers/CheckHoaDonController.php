<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CheckHoaDonController {
    public function index() {
        $orders = [];

        if (isset($_GET['search_type'], $_GET['keyword'])) {
            $type = $_GET['search_type'];
            $keyword = trim($_GET['keyword']);

            require_once __DIR__ . '/../models/OrderModel.php';
            $model = new OrderModel();

            if ($type === 'ma_hoa_don') {
                $order = $model->getOrderById((int)$keyword);
                if ($order) $orders[] = $order;
            } else {
                $orders = $model->getOrdersByCustomerInfo($type, $keyword);
            }
        }

        require_once __DIR__ . '/../views/pages/check_hoadon.php';
    }

    public function sendmail() {
        if (!isset($_GET['ma_hoa_don'])) {
            echo "Thiếu mã hóa đơn!";
            return;
        }

        $ma_hoa_don = (int) $_GET['ma_hoa_don'];

        require_once __DIR__ . '/../models/OrderModel.php';
        $model = new OrderModel();
        $order = $model->getOrderById($ma_hoa_don);

        if (!$order || empty($order['email'])) {
            echo "Không tìm thấy hóa đơn hoặc thiếu email khách hàng.";
            return;
        }

        // Gọi thư viện PHPMailer
        require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';
        require_once __DIR__ . '/../libs/PHPMailer/Exception.php';

        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your_email@gmail.com'; // 🔁 thay bằng email thật
            $mail->Password   = 'your_app_password';    // 🔁 app password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('your_email@gmail.com', 'Rio Flower');
            $mail->addAddress($order['email'], $order['ten_khach_hang']);

            $mail->isHTML(true);
            $mail->Subject = 'Hóa đơn mua hàng từ Rio Flower';
            $mail->Body = "
                <h3>Hóa đơn #{$order['ma_hoa_don']}</h3>
                <p><strong>Khách hàng:</strong> {$order['ten_khach_hang']}</p>
                <p><strong>Điện thoại:</strong> {$order['dien_thoai']}</p>
                <p><strong>Địa chỉ:</strong> {$order['dia_chi']}</p>
                <p><strong>Ngày đặt:</strong> {$order['ngay_dat']}</p>
                <p><strong>Tổng tiền:</strong> " . number_format($order['tong_thanh_tien'], 0, ',', '.') . "đ</p>
                <p><strong>Trạng thái:</strong> {$order['trang_thai']}</p>
                <br><i>Email này được gửi tự động từ hệ thống Rio Flower.</i>
            ";

            $mail->send();
            echo "<script>alert('Đã gửi hóa đơn tới email khách hàng!');window.history.back();</script>";
        } catch (Exception $e) {
            echo "Lỗi gửi mail: " . $mail->ErrorInfo;
        }
    }

    public function viewdetail() {
        if (!isset($_GET['ma_hoa_don'])) {
            echo "Thiếu mã hóa đơn!";
            return;
        }

        $ma_hoa_don = (int) $_GET['ma_hoa_don'];

        require_once __DIR__ . '/../models/OrderModel.php';
        $model = new OrderModel();
        $order = $model->getOrderById($ma_hoa_don);

        require_once __DIR__ . '/../views/pages/view_hoadon.php';
    }
}
