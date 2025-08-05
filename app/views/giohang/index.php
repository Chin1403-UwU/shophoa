<style>
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto;
    }

    table thead {
        display: none;
    }

    table tbody td {
        display: block;
        width: 100%;
        text-align: right;
        position: relative;
        padding-left: 50%;
        border: none;
        border-bottom: 1px solid #ccc;
    }

    table tbody td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        padding-right: 10px;
        font-weight: bold;
        text-align: left;
        white-space: nowrap;
    }

    table tbody tr {
        margin-bottom: 1rem;
        display: block;
        border-bottom: 2px solid #ddd;
    }

    .img-thumbnail {
        width: 100px;
        height: auto;
    }

    /* ✅ Nút đẹp hơn khi hiển thị trên mobile */
    .row.mt-4 .col-md-4 {
        width: 100%;
        margin-bottom: 10px;
    }

    .btn {
        font-size: 16px;
        padding: 10px 15px;
    }
}

</style>

<?php if (!empty($cart)): ?>
<div class="container mt-4">
    <h3 class="mb-4">🛍️ Giỏ hàng của bạn</h3>
    <form method="post" action="/shophoa/public/index.php?url=giohang/capnhat">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-warning text-center">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="thead-dark">
                    <tr>
                        <th>Mã hoa</th>
                        <th>Tên hoa</th>
                        <th>Hình ảnh</th>
                        <th>Giá gốc</th>
                        <th>Giá KM</th>
                        <th>Số lượng</th>
                        <th>Thành phần</th>
                        <!-- <th>Nội dung</th> -->
                        <th>Loại</th>
                        <th>Tổng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td data-label="Mã hoa"><?= $item->MaHoa ?></td>
                            <td data-label="Tên hoa">
                                <a href="/shophoa/public/index.php?url=ChiTietHoa/index/<?= $item->MaHoa ?>">
                                    <?= htmlspecialchars($item->TenHoa) ?>
                                </a>
                            </td>
                            <td data-label="Hình ảnh">
                                <img src="/shophoa/public/images/hoa/<?= htmlspecialchars($item->Hinh) ?>" width="70" class="img-thumbnail">
                            </td>
                            <td data-label="Giá gốc" class="text-muted">
                                <?= number_format($item->Gia, 0, ',', '.') ?> đ
                            </td>
                            <td data-label="Giá KM" class="text-danger font-weight-bold">
                                <?= number_format($item->GiaKhuyenMai, 0, ',', '.') ?> đ
                            </td>
                            <td data-label="Số lượng">
                                <input type="number" name="quantities[<?= $item->MaHoa ?>]" value="<?= $item->quantity ?>" min="1"
                                       class="form-control form-control-sm text-center" style="width: 80px; display: inline-block;">
                            </td>
                            <td data-label="Thành phần"><?= htmlspecialchars($item->ThanhPhan) ?></td>
                            <!-- <td data-label="Nội dung"><?= htmlspecialchars($item->NoiDung) ?></td> -->
                            <td data-label="Loại"><?= $item->TenLoai ?></td>
                            <td data-label="Tổng" class="text-success font-weight-bold">
                                <?php
                                    $gia = $item->GiaKhuyenMai > 0 ? $item->GiaKhuyenMai : $item->Gia;
                                    echo number_format($gia * $item->quantity, 0, ',', '.') . ' đ';
                                ?>
                            </td>
                            <td data-label="Hành động">
                                <a href="/shophoa/public/index.php?url=giohang/xoa/<?= $item->MaHoa ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?');">
                                    ❌ Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4 text-center text-md-left nut-giohang">
    <div class="col-md-4 mb-2">
        <a href="/shophoa/public/" class="btn btn-outline-secondary btn-block">
            ⬅️ Tiếp tục mua
        </a>
    </div>
    <div class="col-md-4 mb-2">
        <button type="submit" class="btn btn-success btn-block">
            ✅ Cập nhật giỏ hàng
        </button>
    </div>
    <div class="col-md-4 mb-2">
        <a href="/shophoa/public/index.php?url=giohang/xacnhan" class="btn btn-primary btn-block">
            ✅ Thanh toán
        </a>
    </div>
</div>

    </form>
</div>
<?php else: ?>
<div class="container mt-5 text-center">
    <h4 class="text-muted">🛒 Giỏ hàng của bạn đang trống!</h4>
    <a href="/shophoa/public/index.php?url=trangchu" class="btn btn-outline-secondary mt-3">
        ⬅️ Tiếp tục mua sắm
    </a>
</div>
<?php endif; ?>

