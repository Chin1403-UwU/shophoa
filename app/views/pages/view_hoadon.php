<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết hóa đơn | Rio Flower</title>
    <link rel="stylesheet" href="/shophoa/public/assets/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fff0f5;
            font-family: 'Segoe UI', sans-serif;
        }

        .hoa-don-box {
            max-width: 750px;
            margin: 60px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-top: 6px solid #f48fb1;
        }

        h3.title {
            color: #e91e63;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 30px;
            text-align: center;
        }

        ul.list-group {
            list-style: none;
            padding-left: 0;
        }

        .list-group-item {
            border: none;
            padding: 12px 18px;
            background-color: #fdf7fa;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .list-group-item strong {
            color: #d81b60;
            width: 140px;
            display: inline-block;
        }

        .btn-secondary {
            background-color: #f48fb1;
            border: none;
            padding: 10px 24px;
            font-weight: 500;
            border-radius: 30px;
        }

        .btn-secondary:hover {
            background-color: #ec407a;
            color: #fff;
        }

        a {
            text-decoration: none !important;
        }
    </style>
</head>
<body>
    <div class="hoa-don-box">
        <h3 class="title">Chi tiết hóa đơn</h3>

        <?php if ($order): ?>
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Mã đơn:</strong> <?= $order['ma_hoa_don'] ?></li>
                <li class="list-group-item"><strong>Khách hàng:</strong> <?= $order['ten_khach_hang'] ?></li>
                <li class="list-group-item"><strong>Email:</strong> <?= $order['email'] ?? '(Chưa có)' ?></li>
                <li class="list-group-item"><strong>SĐT:</strong> <?= $order['dien_thoai'] ?></li>
                <li class="list-group-item"><strong>Địa chỉ:</strong> <?= $order['dia_chi'] ?></li>
                <li class="list-group-item"><strong>Ngày đặt:</strong> <?= $order['ngay_dat'] ?></li>
                <li class="list-group-item"><strong>Tổng tiền:</strong> <?= number_format($order['tong_thanh_tien']) ?>đ</li>
                <li class="list-group-item"><strong>Trạng thái:</strong> <?= $order['trang_thai'] ?></li>
            </ul>
        <?php else: ?>
            <div class="alert alert-danger text-center">Không tìm thấy hóa đơn.</div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="javascript:history.back()" class="btn btn-secondary">← Quay lại</a>
        </div>
    </div>
</body>
</html>
