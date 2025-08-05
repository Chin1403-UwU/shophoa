<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Lấy tên admin từ session
$adminName = $_SESSION['admin']['ho_ten'] ?? 'Admin';

// Chào theo giờ
$hour = date('H');
$greeting = ($hour < 12) ? 'Chào buổi sáng' : (($hour < 18) ? 'Chào buổi chiều' : 'Chào buổi tối');
?>

<?php require_once 'layout/header.php'; ?>
<?php require_once 'layout/sidebar.php'; ?>

<style>
    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    .admin-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
        background-color: #fef6f9;
        margin-left: 250px;
        padding-top: 80px; /* giúp nội dung không bị che bởi header nếu fixed */
    }

    main {
        flex: 1;
        padding: 40px 30px;
    }

    .welcome-box {
        background: linear-gradient(to right, #f8bbd0, #f48fb1);
        color: #fff;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        margin-bottom: 30px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .welcome-box h2 {
        font-size: 26px;
        color: #d63384;
        font-weight: bold;
    }

    .stats-box {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 40px;
    }

    .stat-card {
        flex: 1 1 250px;
        background-color: #ffffff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        text-align: center;
    }

    .stat-card h3 {
        font-size: 20px;
        color: #c2185b;
    }

    .stat-card p {
        font-size: 24px;
        font-weight: bold;
        margin-top: 10px;
        color: #444;
    }

    footer {
        background-color: #f8f9fa;
        color: #6c757d;
        text-align: center;
        font-size: 14px;
        padding: 20px 0;
        border-top: 1px solid #ddd;
        margin-top: auto;
        width: 100%;
    }

    @media (max-width: 992px) {
        .admin-wrapper {
            margin-left: 0;
            padding-top: 80px;
        }

        .stat-card {
            flex: 1 1 100%;
        }
    }

    @media (max-width: 576px) {
        .welcome-box h2 { font-size: 20px; }
        .stat-card h3 { font-size: 16px; }
        .stat-card p { font-size: 18px; }
    }
</style>

<div class="admin-wrapper">
    <main>
        <!-- Greeting -->
        <div class="welcome-box">
            <h2>👋 <?= $greeting ?>, <?= htmlspecialchars($adminName) ?>!</h2>
            <p style="color: #fff; font-size: 16px;">Chúc bạn một ngày làm việc vui vẻ và hiệu quả 🌺</p>
        </div>

        <!-- Stats -->
        <div class="stats-box">
            <!-- Doanh thu hôm nay -->
            <div class="stat-card">
                <h3>Doanh thu hôm nay</h3>
                <?php
                $doanhThuHomNay = 0;
                if (!empty($doanhThuTheoNgay) && is_array($doanhThuTheoNgay)) {
                    foreach ($doanhThuTheoNgay as $item) {
                        if ($item->ngay === date('Y-m-d')) {
                            $doanhThuHomNay = $item->tong_doanh_thu;
                            break;
                        }
                    }
                }
                ?>
                <p><?= number_format($doanhThuHomNay, 0, ',', '.') ?>đ</p>
            </div>

            <!-- Tổng doanh thu -->
            <div class="stat-card">
                <h3>Tổng doanh thu</h3>
                <p><?= number_format($tongDoanhThu ?? 0, 0, ',', '.') ?>đ</p>
            </div>

            <!-- Đơn hàng chờ xác nhận -->
            <div class="stat-card">
                <h3>Đơn hàng mới</h3>
                <?php
                $donHangMoi = 0;
                if (!empty($donTheoTrangThai) && is_array($donTheoTrangThai)) {
                    foreach ($donTheoTrangThai as $item) {
                        if ($item->trang_thai === 'Chờ xác nhận') {
                            $donHangMoi = $item->so_luong;
                            break;
                        }
                    }
                }
                ?>
                <p><?= $donHangMoi ?></p>
            </div>

            <!-- Sản phẩm sắp hết -->
            <div class="stat-card">
                <h3>Sản phẩm sắp hết</h3>
                <p><?= is_numeric($sanPhamSapHet) ? $sanPhamSapHet : 0 ?></p>
            </div>

            <!-- Hóa đơn mới nhất -->
            <?php if (!empty($hoaDonMoiNhat) && $hoaDonMoiNhat->trang_thai === 'Chờ xác nhận'): ?>
                <div class="stat-card" style="flex: 1 1 100%; background: #fff0f6; color: #880e4f; margin-top: 20px;">
                    <h4 style="font-size: 18px; font-weight: 600;">🧾 Hóa đơn mới nhất</h4>
                    <div style="font-size: 15px; line-height: 1.6; text-align: left;">
                        <div><strong>👤</strong> <?= htmlspecialchars($hoaDonMoiNhat->ten_khach_hang) ?></div>
                        <div><strong>📅</strong> <?= date('d/m/Y H:i', strtotime($hoaDonMoiNhat->ngay_dat)) ?></div>
                        <div><strong>🚚</strong> <?= htmlspecialchars($hoaDonMoiNhat->trang_thai) ?></div>
                        <div><strong>💰</strong> <?= number_format($hoaDonMoiNhat->tong_thanh_tien, 0, ',', '.') ?>đ</div>
                        <div><strong>💳</strong> <?= htmlspecialchars($hoaDonMoiNhat->phuong_thuc) ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="stat-card" style="flex: 1 1 100%; background: #fce4ec; margin-top: 20px; color: #c2185b;">
                    <p>Không có hóa đơn nào đang chờ xử lý.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer luôn nằm dưới -->
    <footer>
        &copy; <?= date('Y') ?> Shop Hoa Tươi | Thiết kế bởi bạn ❤️
    </footer>
</div>
