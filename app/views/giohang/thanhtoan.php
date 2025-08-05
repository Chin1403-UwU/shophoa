<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center text-success mb-4">🎉 Xác nhận thông tin đơn hàng</h2>

    <!-- Thông tin người nhận -->
    <h4 style="color: #f48fb1;" class="fw-bold">🧍 Thông tin người nhận:</h4>
    <div class="border rounded p-3 mb-4 bg-light">
        <p><strong>Họ tên:</strong> <?= htmlspecialchars($hoten) ?></p>
        <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($sdt) ?></p>
        <p><strong>Địa chỉ giao hàng:</strong> <?= htmlspecialchars($diachi) ?></p>
        <p><strong>Ghi chú:</strong> <?= !empty($ghichu) ? htmlspecialchars($ghichu) : 'Không có' ?></p>
        <p><strong>Phương thức thanh toán:</strong> 
            <span class="text-primary"><?= htmlspecialchars($phuongthuc) ?></span>
        </p>

        <!-- Hiển thị Mã đơn hàng chung -->
        <p><strong>Mã đơn hàng của bạn là:</strong> 
            <span class="badge bg-danger fs-5"><?= htmlspecialchars($maHoaDon) ?></span>
        </p>

        <!-- Thông báo riêng cho chuyển khoản -->
        <?php if (strtolower(trim($phuongthuc)) === 'chuyển khoản ngân hàng') : ?>
            <div class="alert alert-info">
                <strong>💳 Vui lòng chuyển khoản đến:</strong><br>
                - Ngân hàng: Vietcombank<br>
                - Số tài khoản: 0123456789<br>
                - Chủ tài khoản: Cửa hàng hoa ABC<br>
                - Nội dung chuyển khoản: Đơn hàng #<?= htmlspecialchars($maHoaDon) ?>
            </div>
        <?php elseif (strtolower(trim($phuongthuc)) === 'thanh toán khi nhận hàng') : ?>
            <div class="alert alert-success">
                <strong>🚚 Bạn đã chọn thanh toán khi nhận hàng.</strong><br>
                Nhân viên giao hàng sẽ liên hệ để xác nhận và giao hàng sớm nhất.
            </div>
        <?php endif; ?>
    </div>

    <!-- Thông tin đơn hàng -->
    <h4 style="color: #f48fb1;" class="fw-bold">🛒 Thông tin đơn hàng:</h4>
    <?php if (!empty($giohang)) : ?>
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên hoa</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tong = 0;
                foreach ($giohang as $item) {
                    $thanhtien = $item->Gia * $item->soluong;
                    $tong += $thanhtien;
                    $hinh = "/shophoa/public/images/hoa/" . $item->Hinh;

                    echo "<tr>
                            <td><img src='{$hinh}' alt='{$item->TenHoa}' style='width: 80px; height: 80px; object-fit: cover; border-radius: 8px;'></td>
                            <td>{$item->TenHoa}</td>
                            <td>" . number_format($item->Gia) . " đ</td>
                            <td>{$item->soluong}</td>
                            <td>" . number_format($thanhtien) . " đ</td>
                          </tr>";
                }
                ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                    <td><strong><?= number_format($tong) ?> đ</strong></td>
                </tr>
            </tbody>
        </table>
    <?php else : ?>
        <div class="alert alert-warning text-center">
            Không có sản phẩm nào trong giỏ hàng.
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

