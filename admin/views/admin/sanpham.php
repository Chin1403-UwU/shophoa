<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fff0f5;
            font-family: 'Segoe UI', sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
            margin: 30px auto;
            padding: 30px;
            max-width: 1100px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h3 {
            color: #d63384;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        .btn-them, .btn-back {
            background-color: #d63384;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-them:hover, .btn-back:hover {
            background-color: #c72e78;
            text-decoration: none;
        }

        .btn-group-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }

        .pagination {
            margin-top: 25px;
            text-align: center;
        }

        .pagination a {
            color: #d63384;
            padding: 8px 14px;
            margin: 0 4px;
            border: 1px solid #d63384;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination a.active {
            background-color: #d63384;
            color: white;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #f0fff4;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #fff0f0;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="main-content">
        <h3>📦 Danh sách sản phẩm</h3>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $success ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Đóng">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Đóng">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="btn-group-top">
            <a href="index.php?controller=home&url=themHoa" class="btn-them">+ Thêm sản phẩm</a>
            <a href="index.php?controller=home" class="btn-back">← Quay lại</a>
        </div>

        <?php if (isset($sanpham) && is_array($sanpham) && count($sanpham) > 0): ?>
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Mã Hoa</th>
                        <th>Tên Hoa</th>
                        <th>Giá</th>
                        <th>Giá KM</th>
                        <th>SL</th>
                        <th>Hình</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sanpham as $sp): ?>
                        <tr>
                            <td><?= $sp->MaHoa ?></td>
                            <td><?= $sp->TenHoa ?></td>
                            <td><?= number_format($sp->Gia) ?>đ</td>
                            <td><?= number_format($sp->GiaKhuyenMai) ?>đ</td>
                            <td><?= $sp->SoLuongSP ?></td>
                            <td>
                                <img src="<?= '/shophoa/public/images/hoa/' . $sp->Hinh ?>" width="60" class="img-thumbnail">
                            </td>
                            <td>
                                <a href="index.php?controller=home&url=suaHoa&id=<?= $sp->MaHoa ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                                <a href="index.php?url=xoaHoa&id=<?= $sp->MaHoa ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');" class="btn btn-sm btn-outline-danger">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="index.php?url=qlsp&page=<?= $i ?>" class="<?= ($i == $currentPage) ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p>Không có sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Script Bootstrap + auto-close alerts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Ẩn alert sau 2 giây
    setTimeout(function () {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.display = 'none';
        });
    }, 2000);
</script>

</body>
</html>
