<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết sản phẩm</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f5f5f5;
        }

        .container {
            max-width: 1140px;
            margin: auto;
            padding: 20px;
        }

        .product-detail {
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
        }

        .product-detail .product-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 10px;
            object-fit: contain;
            display: block;
            margin: auto;
        }

        .product-info {
            padding-top: 20px;
        }

        .product-info h2 {
            color: #ff6600;
            font-size: 28px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .badge {
            background: #d81b60;
            color: white;
            font-size: 13px;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .badge.orange {
            background: #ff9800;
        }

        .product-info .price {
            font-size: 24px;
            color: #e91e63;
            font-weight: bold;
        }

        .product-info .discount-price {
            font-size: 16px;
            color: #999;
            text-decoration: line-through;
            margin-left: 10px;
        }

        .status {
            margin: 10px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .buy-section {
            margin-top: 15px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .buy-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quantity-label {
            font-weight: 500;
            font-size: 15px;
            color: #d63384;
        }

        .quantity-select {
            padding: 6px 10px;
            border: 1px solid #d63384;
            border-radius: 5px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }

        .quantity-select:hover,
        .quantity-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 4px rgba(214, 51, 132, 0.4);
        }

        .buy-btn {
            background-color: #d63384;
            color: white;
            border: none;
            padding: 8px 14px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: 600;
        }

        .buy-btn:hover {
            background-color: #c2185b;
        }

        .info-boxes {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .info-box {
            flex: 1;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            font-size: 15px;
            background: #fafafa;
            line-height: 1.5;
        }

        .info-box.blue { border-left: 4px solid #2196f3; }
        .info-box.red { border-left: 4px solid #f44336; }

        .description {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        .description h3 {
            font-size: 22px;
            color: #333;
            margin-bottom: 10px;
        }

        .related-products {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        .related-products h3 {
            margin-bottom: 20px;
            color: #444;
            font-size: 20px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 20px;
        }

        .product-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            background: #fafafa;
            transition: box-shadow 0.3s ease;
        }

        .product-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .product-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
        }

        .product-item p {
            margin: 8px 0;
        }

        .product-item .name {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }

        .product-item .price {
            color: #e91e63;
            font-weight: 500;
        }

        .product-item .actions {
            margin-top: 8px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-item .actions a button,
        .product-item .actions form .buy-btn {
            padding: 6px 10px;
            font-size: 13px;
            border: none;
            border-radius: 5px;
            color: #fff;
            cursor: pointer;
        }

        .actions a .detail-btn {
            background: #2196f3;
        }

        .actions a .cart-btn {
            background: #4caf50;
        }

        .actions button:hover {
            opacity: 0.85;
        }

        @media (min-width: 768px) {
            .product-detail {
                flex-direction: row;
            }

            .product-image,
            .product-info {
                flex: 1;
            }

            .product-info {
                padding-left: 30px;
            }
        }
    </style>
</head>
<body>
<div class="container">

<?php
$hoa->isKhuyenMai = (!empty($hoa->GiaKhuyenMai) && $hoa->GiaKhuyenMai < $hoa->Gia);
$soLuong = (int)($hoa->SoLuongSP ?? 0);
?>
<div class="product-detail">
    <div class="product-image">
        <img src="/shophoa/public/images/hoa/<?= htmlspecialchars($hoa->Hinh ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($hoa->TenHoa) ?>">
    </div>
    <div class="product-info">
        <h2>
            <?= htmlspecialchars($hoa->TenHoa) ?>
            <?php if ($hoa->isKhuyenMai): ?>
                <span class="badge">Khuyến mãi</span>
            <?php endif; ?>
            <?php if (!empty($hoa->NoiBat)): ?>
                <span class="badge orange">Bán chạy</span>
            <?php endif; ?>
        </h2>

        <p class="price">
            <?php if ($hoa->isKhuyenMai): ?>
                <?= number_format($hoa->GiaKhuyenMai) ?> đ
                <span class="discount-price"><?= number_format($hoa->Gia) ?> đ</span>
            <?php else: ?>
                <?= number_format($hoa->Gia) ?> đ
            <?php endif; ?>
        </p>

        <p class="status" style="color: <?= $soLuong > 0 ? 'green' : 'red' ?>;">
            Tình trạng: <?= $soLuong > 0 ? 'Còn hàng' : 'Hết hàng' ?>
        </p>

        <p>Số lượng còn lại: <?= $soLuong ?></p>

        <?php if ($soLuong > 0): ?>
            <form method="post" action="<?= $baseUrl ?>/index.php?url=giohang/muangay" class="buy-section">
                <input type="hidden" name="ma_hoa" value="<?= $hoa->MaHoa ?>">
                <label for="quantity">Số lượng:</label>
                <select name="so_luong" id="quantity" class="quantity-select">
                    <?php for ($i = 1; $i <= $soLuong; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="buy-btn">🛒 Mua ngay</button>
            </form>
        <?php else: ?>
            <p style="color: red;">Hết hàng</p>
        <?php endif; ?>

        <div class="info-boxes">
            <div class="info-box blue">
                • Miễn phí Thiệp & Băng rôn<br>
                • Miễn phí in Logo cho Doanh Nghiệp<br>
                • Giao hoa miễn phí nội thành HCM
            </div>
            <div class="info-box red">
                • Tặng banner, thiệp (20.000đ) miễn phí<br>
                • Giảm ngay 20.000đ khi đặt hàng online<br>
                • Giao nhanh toàn quốc 63/63 tỉnh
            </div>
        </div>
    </div>
</div>

<div class="description">
    <h3>Thông tin chi tiết</h3>
    <p><?= nl2br(htmlspecialchars($hoa->NoiDung ?? 'Chưa có mô tả')) ?></p>
</div>

<div class="description">
    <h3>Thông tin kỹ thuật</h3>
    <ul style="padding-left: 20px; line-height: 1.6;">
        <li><strong>Vật liệu hoa:</strong> <?= htmlspecialchars($hoa->ThanhPhan ?? 'Đang cập nhật') ?></li>
        <li><strong>Loại hoa:</strong> <?= htmlspecialchars($hoa->TenLoai ?? 'Không xác định') ?></li>
    </ul>
</div>

<?php if (!empty($data['sanphamCungLoai'])): ?>
    <div class="related-products">
        <h3>Sản phẩm cùng loại</h3>
        <div class="product-grid">
            <?php foreach ($data['sanphamCungLoai'] as $item): ?>
                <div class="product-item">
                    <a href="/shophoa/ChiTietHoa/index/<?= $item->MaHoa ?>">
                        <img src="/shophoa/public/images/hoa/<?= htmlspecialchars($item->Hinh ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($item->TenHoa) ?>">
                        <p class="name"><?= htmlspecialchars($item->TenHoa) ?></p>
                        <p class="price"><?= number_format($item->Gia, 0, ',', '.') ?> đ</p>
                    </a>
                    <div class="actions">
                        <a href="/shophoa/public/index.php?url=ChiTietHoa/index/<?= $item->MaHoa ?>">
                            <button class="detail-btn">🔍 Xem chi tiết</button>
                        </a>
                        <form method="post" action="<?= $baseUrl ?>/index.php?url=giohang/muangay" class="buy-section">
                            <input type="hidden" name="ma_hoa" value="<?= $item->MaHoa ?>">
                            <div class="buy-group">
                                <label for="quantity_<?= $item->MaHoa ?>" class="quantity-label">SL:</label>
                                <select name="so_luong" id="quantity_<?= $item->MaHoa ?>" class="quantity-select">
                                    <?php for ($i = 1; $i <= (int)($item->SoLuongSP ?? 1); $i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                                <button type="submit" class="buy-btn">🛒</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <p>Không có sản phẩm cùng loại.</p>
<?php endif; ?>

<a href="<?= $baseUrl ?>/index.php?url=hoatuoi" style="
    display: inline-block;
    margin: 10px 0 20px;
    padding: 8px 16px;
    background-color: #e91e63;
    color: white;
    text-decoration: none;
    border-radius: 20px;
    font-weight: bold;
    transition: background-color 0.3s ease;
">← Quay lại danh sách</a>

</div>
</body>
</html>
