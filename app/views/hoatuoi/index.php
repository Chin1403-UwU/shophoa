<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách hoa | Shop hoa</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            display: flex;
            padding: 20px;
        }
        .sidebar {
            width: 25%;
            font-weight: bold;
            color: #ff5d00;
        }
        .product-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            width: 75%;
        }
        .product-card {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        .product-card img {
            width: 100%;
            height: auto;
        }
        .sold-out {
            background: green;
            color: white;
            padding: 5px 10px;
            border: none;
        }
        .add-cart {
            background: #ff5db1;
            color: white;
            padding: 5px 10px;
            border: none;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Danh sách hoa tươi</h2>

<div class="container">
    <div class="sidebar">
        <h3>Loại hoa</h3>
        <ul>
            <li>Hoa hộp</li>
            <li>Hoa cắm giỏ</li>
            <li>Hoa đại sảnh</li>
            <li>Hoa cắm bình</li>
            <li>Hoa cầm tay</li>
        </ul>
        <h3>Tìm theo giá</h3>
        <ul>
            <li>0đ - 500.000đ</li>
            <li>500.000đ - 1.000.000đ</li>
        </ul>
    </div>

    <div class="product-list">
        <?php foreach ($data['flowers'] as $flower): ?>
            <div class="product-card">
                <img src="/shophoa/public/images/hoa/<?= $flower['image'] ?>" alt="<?= $flower['name'] ?>">
                <h4><?= $flower['name'] ?></h4>
                <p>Mua online: <?= number_format($flower['price'], 0, ',', '.') ?> đ</p>
                <?php if ($flower['status'] === 'Đã hết hàng'): ?>
                    <button class="sold-out"><?= $flower['status'] ?></button>
                <?php else: ?>
                    <button class="add-cart"><?= $flower['status'] ?></button>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
