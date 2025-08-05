<style>
    .main-content {
        padding: 2rem;
        max-width: 1000px;
        margin: 0 auto;
        background-color: #fff0f5;
        border-radius: 10px;
        font-family: 'Segoe UI', sans-serif;
    }

    .main-content h2 {
        color: #d63384;
        font-weight: bold;
        text-align: center;
        margin-bottom: 10px;
    }

    .btn-back {
        background-color: #d63384;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 20px;
    }

    .btn-back:hover {
        background-color: #c2185b;
    }

    .summary-box {
        background-color: #ffe4ec;
        padding: 15px;
        border-left: 5px solid #d63384;
        border-radius: 8px;
        margin-bottom: 25px;
        font-size: 1rem;
    }

    .invoice-card {
        border: 2px solid #f8bbd0;
        padding: 15px;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 2px 10px rgba(214, 51, 132, 0.1);
        margin-bottom: 25px;
    }

    .total-amount {
        text-align: right;
        font-weight: bold;
        color: #d63384;
        margin-top: 10px;
        font-size: 1.1rem;
    }

    table th, table td {
        vertical-align: middle !important;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
        text-align: center;
    }

    .badge-waiting         { background-color: #ffe082; color: #795548; }
    .badge-confirmed       { background-color: #ffd54f; color: #5d4037; }
    .badge-pending-payment { background-color: #ff8a65; color: white; }
    .badge-paid            { background-color: #4caf50; color: white; }
    .badge-shipping        { background-color: #64b5f6; color: white; }
    .badge-delivered       { background-color: #1976d2; color: white; }
    .badge-canceled        { background-color: #e57373; color: white; }
    .badge-refunded        { background-color: #ab47bc; color: white; }
    .badge-default         { background-color: #e0e0e0; color: black; }

    /* Pagination chỉnh đẹp */
    .pagination {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
        padding-top: 15px;
        list-style: none;
    }

    .pagination li {
        display: inline-block;
    }

    .pagination .page-link {
        color: #d63384;
        border: 1px solid #f8bbd0;
        background-color: #fff;
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .pagination .page-link:hover {
        background-color: #ffe4ec;
        border-color: #d63384;
    }

    .pagination .page-item.active .page-link {
        background-color: #d63384;
        border-color: #d63384;
        color: white;
    }
</style>

<div class="main-content">
    <h2>Chi tiết đơn hàng khách hàng</h2>
    <p style="text-align: center;">
        💁‍♀️ <strong><?= htmlspecialchars($khachHang['ten_khach_hang']) ?></strong>
        (<?= htmlspecialchars($khachHang['email']) ?>)
    </p>
    <div style="text-align: center;">
        <a href="index.php?url=khachhang" class="btn-back">← Quay lại danh sách khách hàng</a>
    </div>

    <div class="summary-box">
        🧾 Tổng số hóa đơn: <strong><?= $tongHoaDon ?? count($dsHoaDon) ?></strong>
    </div>

    <?php if (!empty($dsHoaDon)): ?>
        <?php foreach ($dsHoaDon as $hoaDon): ?>
            <?php
                $tongTien = 0;
                foreach ($hoaDon->chiTiet as $ct) {
                    $giaBan = ($ct->GiaKhuyenMai && $ct->GiaKhuyenMai > 0) ? $ct->GiaKhuyenMai : $ct->Gia;
                    $tongTien += $giaBan * $ct->so_luong;
                }

                switch ($hoaDon->trang_thai) {
                    case 'Chờ xác nhận':     $statusClass = 'badge-waiting'; break;
                    case 'Đã xác nhận':      $statusClass = 'badge-confirmed'; break;
                    case 'Chờ thanh toán':   $statusClass = 'badge-pending-payment'; break;
                    case 'Đã thanh toán':    $statusClass = 'badge-paid'; break;
                    case 'Đang giao':        $statusClass = 'badge-shipping'; break;
                    case 'Đã giao':          $statusClass = 'badge-delivered'; break;
                    case 'Hủy':              $statusClass = 'badge-canceled'; break;
                    case 'Hoàn tiền':        $statusClass = 'badge-refunded'; break;
                    default:                 $statusClass = 'badge-default'; break;
                }
            ?>
            <div class="invoice-card">
                <p><strong>Mã hóa đơn:</strong> <?= $hoaDon->ma_hoa_don ?></p>
                <p><strong>Ngày đặt:</strong> <?= $hoaDon->ngay_dat ?></p>
                <p><strong>Trạng thái:</strong> <span class="badge <?= $statusClass ?>"><?= $hoaDon->trang_thai ?></span></p>

                <table class="table table-bordered table-sm mt-3">
                    <thead class="thead-light">
                        <tr>
                            <th>Tên hoa</th>
                            <th>Giá</th>
                            <th>Giá KM</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hoaDon->chiTiet as $ct): ?>
                            <?php
                                $giaBan = ($ct->GiaKhuyenMai && $ct->GiaKhuyenMai > 0) ? $ct->GiaKhuyenMai : $ct->Gia;
                                $thanhTien = $giaBan * $ct->so_luong;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($ct->TenHoa) ?></td>
                                <td><?= number_format($ct->Gia) ?> đ</td>
                                <td><?= number_format($ct->GiaKhuyenMai) ?> đ</td>
                                <td><?= $ct->so_luong ?></td>
                                <td><?= number_format($thanhTien) ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="total-amount">💵 Tổng hóa đơn: <?= number_format($tongTien) ?> đ</p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>❌ Khách hàng chưa có hóa đơn nào.</p>
    <?php endif; ?>

    <?php if (!empty($dsHoaDon) && $tongTrang > 1): ?>
        <nav>
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="index.php?url=khachhang/chiTiet&id=<?= $khachHang['ma_khach_hang'] ?>&page=<?= $page - 1 ?>">«</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $tongTrang; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?url=khachhang/chiTiet&id=<?= $khachHang['ma_khach_hang'] ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $tongTrang): ?>
                    <li class="page-item">
                        <a class="page-link" href="index.php?url=khachhang/chiTiet&id=<?= $khachHang['ma_khach_hang'] ?>&page=<?= $page + 1 ?>">»</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
