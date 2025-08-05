<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiểm tra hóa đơn | Rio Flower</title>
    <link rel="stylesheet" href="/shophoa/public/assets/css/bootstrap.min.css">

    <style>
        body {
            background-color: #fff0f6;
            font-family: 'Segoe UI', sans-serif;
        }

        .check-container {
            max-width: 700px;
            margin: 60px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.1);
            border: 1px solid #f8bbd0;
        }

        h2 {
            color: #e91e63;
            border-bottom: 2px solid #f8bbd0;
            padding-bottom: 10px;
            text-align: center;
        }

        label {
            color: #880e4f;
            font-weight: bold;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #f8bbd0;
            background-color: #fff8fb;
        }

        .btn-primary {
            background-color: #e91e63;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #d81b60;
        }

        .btn-secondary {
            border-radius: 8px;
            background-color: #f8bbd0;
            border: none;
            color: #880e4f;
        }

        .btn-secondary:hover {
            background-color: #f48fb1;
        }

        .alert-danger {
            background-color: #fce4ec;
            color: #880e4f;
            border: 1px solid #f8bbd0;
        }

        .list-group-item strong {
            color: #e91e63;
        }

        a {
            text-decoration: none;
        }

        .action-buttons {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .check-container {
                padding: 25px 20px;
                margin: 30px 16px;
            }

            h2 {
                font-size: 22px;
            }

            .action-buttons {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="container check-container">
    <h2>Kiểm Tra Hóa Đơn</h2>

    <?php if (!isset($_GET['ma_hoa_don']) && !isset($_GET['keyword'])): ?>
        <form method="GET" action="<?= $baseUrl ?>/index.php">
            <input type="hidden" name="url" value="checkhoadon/index">
            <div class="mb-3">
                <label for="search_type" class="form-label">Tìm theo:</label>
                <select name="search_type" id="search_type" class="form-control" required>
                    <option value="ma_hoa_don">Mã đơn hàng</option>
                    <option value="dien_thoai">Số điện thoại</option>
                    <option value="email">Email</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="keyword" class="form-label">Nhập thông tin cần tìm:</label>
                <input type="text" class="form-control" id="keyword" name="keyword" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">🔍 Tìm kiếm</button>
        </form>
    <?php endif; ?>

    <?php if (!empty($orders)): ?>
        <h4 class="mt-4 text-success">
            <?php if ($_GET['search_type'] !== 'ma_hoa_don'): ?>
                Lịch sử đơn hàng của khách
            <?php else: ?>
                Thông tin hóa đơn
            <?php endif; ?>
        </h4>

        <?php foreach ($orders as $order): ?>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Mã đơn:</strong> <?= $order['ma_hoa_don'] ?></li>
                <li class="list-group-item"><strong>Ngày đặt:</strong> <?= $order['ngay_dat'] ?></li>
                <li class="list-group-item"><strong>Tổng tiền:</strong> <?= number_format($order['tong_thanh_tien']) ?>đ</li>
                <li class="list-group-item"><strong>Trạng thái:</strong> <?= $order['trang_thai'] ?></li>
            </ul>

            <div class="action-buttons">
                <a href="index.php?url=checkhoadon/viewdetail&ma_hoa_don=<?= $order['ma_hoa_don'] ?>" class="btn btn-primary">📄 Xem chi tiết</a>
                <a href="/shophoa/public/index.php" class="btn btn-secondary">⬅️ Quay lại</a>
            </div>

            <hr>
        <?php endforeach; ?>

    <?php elseif (isset($_GET['keyword'])): ?>
        <div class="alert alert-danger mt-4">Không tìm thấy hóa đơn phù hợp.</div>
    <?php endif; ?>

</div>

</body>
</html>
