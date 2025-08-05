<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container py-5">
    <h2 class="text-center mb-4 text-success">💳 Chọn phương thức thanh toán</h2>

    <form action="<?= $baseUrl ?>/index.php?url=giohang/xacnhan" method="POST">
        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="phuongthuc" id="cod" value="Thanh toán khi nhận hàng" checked>
            <label class="form-check-label" for="cod">Thanh toán khi nhận hàng</label>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="radio" name="phuongthuc" id="bank" value="Chuyển khoản ngân hàng">
            <label class="form-check-label" for="bank">Chuyển khoản ngân hàng</label>
        </div>

        <button type="submit" class="btn btn-primary">Tiếp tục</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
