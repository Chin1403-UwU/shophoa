<?php

require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function guiHoaDonQuaMail($email, $hoten, $sdt, $diachi, $ghichu, $phuongthuc, $giohang) {
    $mail = new PHPMailer(true);

    try {
        // Cấu hình SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'tranq7809@gmail.com';       // Gmail gửi
        $mail->Password   = 'dgnu piek ztti eakr';       // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        // Gửi từ đâu và tới đâu
        $mail->setFrom('tranq7809@gmail.com', 'Rio Flower');
        $mail->addAddress($email, $hoten); // người nhận

        // Email content
        $mail->isHTML(true);
        $mail->Subject = ' XAC NHAN DON HANG - Rio Flower';

        // Nội dung email
        $body = "<div style='font-family: Arial, sans-serif; line-height: 1.6;'>";
        $body .= "<h2 style='color: #388e3c;'>Xin chào <span style='color: #f06292;'>$hoten</span>,</h2>";
        $body .= "<p>Cảm ơn bạn đã đặt hàng tại <strong>Rio Flower</strong> 💐. Dưới đây là thông tin đơn hàng của bạn:</p>";

        // Thông tin người nhận
        $body .= "<h3 style='color: #f48fb1;'>🧍 Thông tin người nhận</h3>";
        $body .= "<ul style='list-style-type: none; padding-left: 0;'>
                    <li><strong>Họ tên:</strong> $hoten</li>
                    <li><strong>SĐT:</strong> $sdt</li>
                    <li><strong>Địa chỉ:</strong> $diachi</li>";
        if (!empty($ghichu)) {
            $body .= "<li><strong>Ghi chú:</strong> $ghichu</li>";
        }
        $body .= "<li><strong>Phương thức thanh toán:</strong> $phuongthuc</li>
                </ul>";

        // Bảng sản phẩm
        $body .= "<h3 style='color: #f48fb1;'>🛒 Chi tiết đơn hàng</h3>";
        $body .= "<table style='border-collapse: collapse; width: 100%;' border='1' cellpadding='6' cellspacing='0'>
                    <thead style='background-color: #fce4ec;'>
                        <tr>
                            <th style='text-align: left;'>Hình ảnh</th>
                            <th style='text-align: left;'>Tên hoa</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>";

        $tong = 0;
        foreach ($giohang as $item) {
            $thanhtien = $item->Gia * $item->soluong;
            $tong += $thanhtien;

            $hinh = "http://localhost/shophoa/public/images/hoa/" . $item->Hinh; // ✅ Đường dẫn đầy đủ tới ảnh

            $body .= "<tr>
                        <td><img src='$hinh' alt='{$item->TenHoa}' style='width: 80px; height: 80px; object-fit: cover; border-radius: 8px;'></td>
                        <td>{$item->TenHoa}</td>
                        <td style='text-align: center;'>" . number_format($item->Gia, 0, ',', '.') . " đ</td>
                        <td style='text-align: center;'>{$item->soluong}</td>
                        <td style='text-align: center;'>" . number_format($thanhtien, 0, ',', '.') . " đ</td>
                    </tr>";
        }

        $body .= "<tr>
                    <td colspan='4' style='text-align: right; font-weight: bold;'>Tổng cộng:</td>
                    <td style='text-align: center; font-weight: bold; color: #d32f2f;'>" . number_format($tong, 0, ',', '.') . " đ</td>
                </tr>";

        $body .= "</tbody></table>";
        $body .= "<p style='margin-top: 20px;'>Nếu bạn có bất kỳ câu hỏi nào, hãy liên hệ với chúng tôi qua email hoặc số điện thoại trên website.</p>";
        $body .= "<p style='font-style: italic;'>Trân trọng,</p>";
        $body .= "<p><strong>💐 Rio Flower Team</strong></p>";
        $body .= "</div>";

        $mail->Body = $body;

        $mail->send();
        echo '✅ Gửi email thành công!';
    } catch (Exception $e) {
        echo '❌ Gửi email thất bại: ' . $mail->ErrorInfo;
    }
}  