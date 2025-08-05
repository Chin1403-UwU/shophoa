<?php require_once __DIR__ . '/../includes/header.php'; ?>

<style>
  body {
    background-color: #fff0f5;
    font-family: 'Segoe UI', sans-serif;
}

.text-pink {
    color: #e83e8c !important;
}

.btn-pink {
    background-color: #e83e8c;
    color: #fff;
    border: none;
    border-radius: 20px;
    padding: 8px 20px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-pink:hover {
    background-color: #c2185b;
    color: #fff;
}

.card-custom {
    border: none;
    border-radius: 16px;
    box-shadow: 0 6px 16px rgba(232, 62, 140, 0.15);
    background-color: #fff;
    transition: all 0.3s ease;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.card-img-top {
    height: 240px;
    object-fit: cover;
    border-bottom: 3px solid #f8c6d8;
}

.card-title {
    font-size: 18px;
    margin-bottom: 10px;
}

.card-text {
    font-size: 14px;
    color: #444;
}

@media (max-width: 768px) {
    .card-img-top {
        height: 200px;
    }

    .btn-pink {
        padding: 6px 16px;
        font-size: 14px;
    }

    .card-title {
        font-size: 16px;
    }

    .card-text {
        font-size: 13px;
    }
}

</style>

<div class="container py-5">
    <h2 class="text-center text-pink mb-4">💐 Kết quả tìm kiếm</h2>

    <?php if (!empty($results)): ?>
        <div class="row justify-content-center">
            <?php foreach ($results as $hoa): ?>
                <div class="col-lg-4 col-md-6 col-sm-10 mb-4 d-flex">
                    <div class="card card-custom w-100">
                        <img src="<?= $baseUrl ?>/images/hoa/<?= $hoa->Hinh ?>" class="card-img-top" alt="<?= $hoa->TenHoa ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title text-pink"><?= htmlspecialchars($hoa->TenHoa) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($hoa->NoiDung, 0, 80)) ?>...</p>
                            <p class="card-text text-danger fw-bold"><?= number_format($hoa->Gia, 0, ',', '.') ?> VNĐ</p>
                            <a href="<?= $baseUrl ?>/san-pham/<?= $hoa->MaHoa ?>" class="btn btn-pink">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            Không tìm thấy sản phẩm phù hợp.
        </div>
    <?php endif; ?>
</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>

