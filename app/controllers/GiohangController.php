<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/GioHangModel.php';

class GiohangController extends Controller {
    private $hoaModel;
    private $gioHangModel;

    public function __construct() {
        session_start();
        $this->hoaModel = new ProductModel();
        $this->gioHangModel = new GioHangModel();
    }

    // ✅ Hàm kiểm tra nếu tổng số lượng (đã có + muốn thêm) vượt quá tồn kho
private function vuotQuaTonKho($maKH, $maHoa, $soLuongThem) {
    $soLuongTon = $this->hoaModel->getSoLuongTon($maHoa);

    $gioHang = $this->gioHangModel->layGioHang($maKH);
    $soLuongHienCo = 0;

    foreach ($gioHang as $item) {
        $idHoa = is_array($item) ? $item['ma_hoa'] : $item->ma_hoa;
        $soLuong = is_array($item) ? $item['so_luong'] : $item->so_luong;

        if ((int)$idHoa === (int)$maHoa) {
            $soLuongHienCo = (int)$soLuong;
            break;
        }
    }

    return ($soLuongHienCo + $soLuongThem) > $soLuongTon;
}

   





    
    // ✅ 1. Hiển thị giỏ hàng
    public function index() {
        if (!isset($_SESSION['user'])) {
            header("Location: /shophoa/public/auth/login");
            exit;
        }

        $user = $_SESSION['user'];
        $maKH = is_array($user) ? $user['id'] : $user->id;

        $cartDB = $this->gioHangModel->layGioHang($maKH);
        $chiTietSanPhamTrongGio = [];

        foreach ($cartDB as $item) {
            $maHoa = is_array($item) ? $item['ma_hoa'] : $item->ma_hoa;
            $soLuong = is_array($item) ? $item['so_luong'] : $item->so_luong;

            $hoa = $this->hoaModel->getProductById($maHoa);
            if ($hoa) {
                $hoa->quantity = $soLuong;
                $chiTietSanPhamTrongGio[] = $hoa;
            }
        }

        $this->view('giohang/index', ['cart' => $chiTietSanPhamTrongGio]);
    }

    // ✅ 2. Thêm sản phẩm vào giỏ hàng (AJAX)
    public function them() {
        if (!isset($_SESSION['user'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.'
            ]);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ma_hoa'])) {
            $maHoa = (int)$_POST['ma_hoa'];
            $maKH = $_SESSION['user']['id'];

            if ($this->vuotQuaTonKho($maKH, $maHoa, 1)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Sản phẩm đã hết hàng'
                ]);
                exit;
            }

            // ✅ Trừ kho
            // $this->hoaModel->truSoLuongTon($maHoa, 1);

            $this->gioHangModel->themHoacCapNhat($maKH, $maHoa, 1);

            $cart = $this->gioHangModel->layGioHang($maKH);
            $totalQuantity = array_sum(array_column($cart, 'so_luong'));

            echo json_encode([
                'success' => true,
                'totalQuantity' => $totalQuantity
            ]);
            exit;
        }

        echo json_encode([
            'success' => false,
            'message' => 'Lỗi thêm sản phẩm'
        ]);
        exit;
    }

    // ✅ 3. Xóa sản phẩm khỏi giỏ hàng
    public function xoa($maHoa) {
        if (isset($_SESSION['user'])) {
            $maKH = $_SESSION['user']['id'];

            // ✅ Lấy số lượng hiện có của sản phẩm trong giỏ
            $gioHang = $this->gioHangModel->layGioHang($maKH);
            $soLuongHienCo = 0;
            foreach ($gioHang as $item) {
                if ((int)(is_array($item) ? $item['ma_hoa'] : $item->ma_hoa) === (int)$maHoa) {
                    $soLuongHienCo = (int)(is_array($item) ? $item['so_luong'] : $item->so_luong);
                    break;
                }
            }

            // ✅ Cộng lại vào tồn kho
            // if ($soLuongHienCo > 0) {
            //     $this->hoaModel->congSoLuongTon($maHoa, $soLuongHienCo);
            // }

            // ✅ Xóa khỏi giỏ hàng
            $this->gioHangModel->xoa($maKH, $maHoa);
        }

        header("Location: /shophoa/public/index.php?url=giohang");
        exit;
    }
                           

     // ✅ 4. Cập nhật số lượng sản phẩm trong giỏ hàng
    public function capnhat() {
        if (!isset($_SESSION['user'])) {
            header("Location: /shophoa/public/auth/login");
            exit;
        }

        $maKH = $_SESSION['user']['id'];
        $loi = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $maHoa => $soLuongMoi) {
                $maHoa = (int)$maHoa;
                $soLuongMoi = (int)$soLuongMoi;

                $soLuongTon = $this->hoaModel->getSoLuongTon($maHoa);

                if ($soLuongMoi > $soLuongTon) {
                    $loi[] = "Sản phẩm {$maHoa} vượt quá số lượng còn lại ($soLuongTon)";
                } elseif ($soLuongMoi <= 0) {
                    $this->gioHangModel->xoa($maKH, $maHoa);
                } else {
                    $this->gioHangModel->capNhatSoLuong($maKH, $maHoa, $soLuongMoi);
                }
            }
        }

        if (!empty($loi)) {
            $_SESSION['error'] = implode('<br>', $loi);
        }

        header("Location: /shophoa/public/index.php?url=giohang");
        exit;
    }



    // ✅ 5. Mua ngay
    public function muangay() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['pending_muangay'] = [
                'ma_hoa' => $_POST['ma_hoa'] ?? null,
                'so_luong' => $_POST['so_luong'] ?? 1
            ];
            header("Location: /shophoa/public/auth/login");
            exit;
        }

        $maKH = $_SESSION['user']['id'];
        $maHoa = $_POST['ma_hoa'] ?? null;
        $soLuong = $_POST['so_luong'] ?? 1;

        if (!$maHoa && isset($_SESSION['pending_muangay'])) {
            $maHoa = $_SESSION['pending_muangay']['ma_hoa'];
            $soLuong = $_SESSION['pending_muangay']['so_luong'];
            unset($_SESSION['pending_muangay']);
        }
    
        
    

    if ($maHoa) {
        // ✅ Kiểm tra tồn kho thực tế (KHÔNG tính giỏ)
        $soLuongTon = $this->hoaModel->getSoLuongTon($maHoa);
        if ($soLuong > $soLuongTon) {
            $_SESSION['error'] = 'Sản phẩm đã hết hàng';
        } else {
            // ✅ Trừ kho
            // $this->hoaModel->truSoLuongTon($maHoa, $soLuong);
            // ✅ Thêm vào giỏ (không cộng dồn)
            $this->gioHangModel->themHoacCapNhat($maKH, $maHoa, $soLuong);
        }
    }

    header("Location: /shophoa/public/index.php?url=giohang");
    exit;
}




                  //6.Xác nhận 
      
        public function xacnhan() {
        require_once __DIR__ . '/../views/giohang/xacnhan.php';
    }

        public function thanhtoan() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Lấy thông tin khách
        $phuongthuc = trim($_POST['phuongthuc'] ?? '');
        $hoten = $_POST['hoten'] ?? '';
        $sdt = $_POST['sdt'] ?? '';
        $diachi = $_POST['diachi'] ?? '';
        $ghichu = $_POST['ghichu'] ?? '';
        $emailKhach = $_POST['email'] ?? '';
        $maKH = $_SESSION['user']['id'];

        // Lấy giỏ hàng
        $cart = $this->gioHangModel->layGioHang($maKH);

        $chiTietSanPham = [];
        $tongTien = 0;

        foreach ($cart as $item) {
            $maHoa = $item->ma_hoa ?? $item['ma_hoa'];
            $soLuong = $item->so_luong ?? $item['so_luong'];

            $hoa = $this->hoaModel->getProductById($maHoa);
            if ($hoa) {
                $hoa->soluong = $soLuong;
                $chiTietSanPham[] = $hoa;

                // Trừ tồn kho
                $this->hoaModel->truSoLuongTon($maHoa, $soLuong);

                // Tính tổng tiền
                $tongTien += $hoa->GiaKhuyenMai > 0 ? $hoa->GiaKhuyenMai * $soLuong : $hoa->Gia * $soLuong;
            }
        }

        // Xác định trạng thái đơn hàng ban đầu
        // Nếu khách thanh toán ngay (ví dụ chuyển khoản), trạng thái 'Đã thanh toán'
        // Nếu khách chọn COD hoặc chưa thanh toán, trạng thái 'Chờ xác nhận'
       

// Gán trạng thái đơn hàng tùy theo phương thức thanh toán
           if ($phuongthuc === 'Chuyển khoản ngân hàng') {
            $trangThai = 'Chờ thanh toán';
            } else {
            $trangThai = 'Chờ xác nhận';
             }

        // Lưu hóa đơn với trạng thái
        $this->hoaModel->themHoaDon($maKH, date('Y-m-d H:i:s'), $trangThai, $tongTien,$phuongthuc);

        // Lấy mã hóa đơn vừa tạo
        $maHoaDon = $this->hoaModel->layMaHoaDonMoiNhat($maKH);

        // Lưu chi tiết hóa đơn
        foreach ($chiTietSanPham as $hoa) {
            $this->hoaModel->themChiTietHoaDon($hoa->MaHoa, $hoa->soluong, $maHoaDon);
        }

        // Gửi mail
        require_once __DIR__ . '/../utils/send_invoice.php';
        $result = guiHoaDonQuaMail($emailKhach, $hoten, $sdt, $diachi, $ghichu, $phuongthuc, $chiTietSanPham);

        // Xoá giỏ hàng
        $this->gioHangModel->xoaToanBo($maKH);

        // Hiển thị trang thanh toán thành công
        $giohang = $chiTietSanPham;
        require_once __DIR__ . '/../views/giohang/thanhtoan.php';

    } else {
        header('Location: index.php?url=giohang');
        exit;
    }
}



}




       

