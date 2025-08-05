<?php
// // --- Giả lập dữ liệu để chạy thử demo ---
// $tongDoanhThu = 125000000;
// $doanhThuTheoNgay = [];
// for ($i = 29; $i >= 0; $i--) {
//     $ngay = date('Y-m-d', strtotime("-$i days"));
//     $doanhThuTheoNgay[] = (object)[
//         'ngay' => $ngay,
//         'tong_doanh_thu' => rand(500000, 5000000)
//     ];
// }
// $donHangTrangThai = [
//     (object)['trang_thai' => 'Chờ xử lý', 'so_luong' => 12],
//     (object)['trang_thai' => 'Đã xác nhận', 'so_luong' => 8],
//     (object)['trang_thai' => 'Đang giao', 'so_luong' => 5],
//     (object)['trang_thai' => 'Hoàn tất', 'so_luong' => 20],
//     (object)['trang_thai' => 'Đã hủy', 'so_luong' => 2],
// ];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>📊 Thống kê Doanh thu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: #fff0f5;
        }
        .text-pink { color: #e91e63 !important; }
        .bg-pink { background-color: #e91e63 !important; }
        .border-pink { border-left: 5px solid #e91e63 !important; }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-5 text-pink">📊 Thống kê Doanh thu</h2>

    <!-- Bộ lọc -->
    <form method="GET" action="index.php" class="row g-3 align-items-end mb-5">
        <input type="hidden" name="url" value="thongke">

        <div class="col-md-3">
            <label class="form-label">Chọn tháng</label>
            <select name="thang" class="form-select">
                <option value="">-- Chọn tháng --</option>
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= $i ?>"><?= "Tháng $i" ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Chọn năm</label>
            <select name="nam" class="form-select">
                <option value="">-- Chọn năm --</option>
                <?php $namHienTai = date('Y');
                for ($i = $namHienTai; $i >= $namHienTai - 5; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn bg-pink text-white w-100">🔍 Lọc</button>
        </div>

        <div class="col-md-2">
            <a href="index.php" class="btn btn-secondary w-100">🔙 Quay lại</a>
        </div>
    </form>

    <!-- Tổng doanh thu -->
    <div class="card border-pink mb-5">
        <div class="card-body">
            <h4 class="card-title text-success fw-bold">💵 Tổng doanh thu:</h4>
            <p class="fs-2 text-pink fw-bold">
                <?= number_format($tongDoanhThu, 0, ',', '.') ?>đ
            </p>
        </div>
    </div>

    <!-- Biểu đồ doanh thu -->
    <div class="card mb-5">
        <div class="card-header bg-pink text-white fw-bold">📈 Biểu đồ Doanh thu 30 ngày gần nhất</div>
        <div class="card-body">
            <canvas id="chartDoanhThu" style="max-width: 600px; height: 300px;" class="mx-auto d-block"></canvas>
        </div>
    </div>

    <!-- Doanh thu theo ngày -->
    <div class="card mb-5">
        <div class="card-header bg-pink text-white fw-bold">💰 Doanh thu theo ngày</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>📅 Ngày</th>
                        <th>💸 Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $labels = []; $values = [];
                    foreach ($doanhThuTheoNgay as $row):
                        $labels[] = $row->ngay;
                        $values[] = $row->tong_doanh_thu;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row->ngay) ?></td>
                        <td class="text-pink"><?= number_format($row->tong_doanh_thu, 0, ',', '.') ?>đ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Biểu đồ trạng thái đơn hàng -->
    <div class="card mb-5">
        <div class="card-header bg-warning text-dark fw-bold">📦 Đơn hàng theo trạng thái</div>
        <div class="card-body">
            <canvas id="chartTrangThai" style="max-width: 400px; height: 300px;" class="mx-auto d-block"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js render -->
<script>
    const labels = <?= json_encode($labels) ?>;
    const data = <?= json_encode($values) ?>;

    new Chart(document.getElementById('chartDoanhThu'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu',
                data: data,
                backgroundColor: 'rgba(233, 30, 99, 0.2)',
                borderColor: '#e91e63',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('vi-VN').format(value) + 'đ';
                        }
                    }
                }
            }
        }
    });

    const labelsTT = <?= json_encode(array_map(fn($r) => $r->trang_thai, $donHangTrangThai)) ?>;
    const valuesTT = <?= json_encode(array_map(fn($r) => $r->so_luong, $donHangTrangThai)) ?>;

    new Chart(document.getElementById('chartTrangThai'), {
        type: 'doughnut',
        data: {
            labels: labelsTT,
            datasets: [{
                data: valuesTT,
                backgroundColor: ['#f06292', '#ce93d8', '#80deea', '#a5d6a7', '#ffcc80']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: true, text: 'Tỷ lệ trạng thái đơn hàng' }
            }
        }
    });
</script>

</body>
</html>
