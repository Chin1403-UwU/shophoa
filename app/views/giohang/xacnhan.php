<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4 text-danger">🛒 Thông tin thanh toán</h2>

    <form action="<?= $baseUrl ?>/index.php?url=giohang/thanhtoan" method="POST" class="row g-3">
        <div class="col-md-6">
            <label for="hoten" class="form-label">Họ và tên người nhận</label>
            <input type="text" class="form-control" id="hoten" name="hoten" required>
        </div>

        <div class="col-md-6">
            <label for="sdt" class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" id="sdt" name="sdt" required>
        </div>

        <div class="col-12">
            <label for="diachi" class="form-label">Địa chỉ giao hàng</label>
            <textarea class="form-control" id="diachi" name="diachi" rows="2" required></textarea>
        </div>

        <div class="col-12">
            <label for="ghichu" class="form-label">Ghi chú (tuỳ chọn)</label>
            <textarea class="form-control" id="ghichu" name="ghichu" rows="2"></textarea>
        </div>

        <div class="col-12">
            <label class="form-label">Phương thức thanh toán</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="phuongthuc" id="cod" value="Thanh toán khi nhận hàng" checked>
                <label class="form-check-label" for="cod">Thanh toán khi nhận hàng</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="phuongthuc" id="bank" value="Chuyển khoản ngân hàng">
                <label class="form-check-label" for="bank">Chuyển khoản ngân hàng</label>
            </div>
        </div>

        <div class="col-12 text-end">
            <div class="mb-3">
        <label for="email" class="form-label">Email người nhận</label>
        <input type="email" name="email" class="form-control" required>
        </div>
            <button type="submit" class="btn btn-primary">Đặt hàng</button>
        </div>
    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
