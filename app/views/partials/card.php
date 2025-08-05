<style>
.hoa .card {
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

.hoa .card-img-top {
    height: 300px;
    object-fit: cover;
    width: 100%;
}

.hoa .card-body {
    flex: 1;
    background-color: #fff0f5;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 20px;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
    text-align: center;
}

.hoa .card-title a {
    color: #d63384;
    font-weight: bold;
    font-size: 1.1rem;
    text-decoration: none;
}

.hoa .card-text {
    color: #e60073;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 10px 0;
}

.hoa .button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: auto;
}

/* .hoa .button-group .btn { */
    /* width: 150px;
    padding: 8px 8px;
    font-size: 0.9rem;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-weight: 500;
} */

    .button-group .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px !important;
    font-size: 0.9rem;
    min-width: 130px;
    height: 38px;
    border-radius: 5px;
    white-space: nowrap;
    text-align: center;
}


/* Nút Giỏ hàng */
.hoa .btn-success {
    background: linear-gradient(to right, #ff66a6, #ffb347);
    border: none;
    color: white;
    transition: background 0.3s ease, transform 0.2s ease;
}
.hoa .btn-success:hover {
    background: linear-gradient(to right, #ff85c1, #ffd280);
    transform: scale(1.05);
}

/* Nút Chi tiết */
.hoa .btn-detail {
    background-color: white;
    color: #d63384;
    border: 1px solid #d63384;
    transition: all 0.3s ease;
}
.hoa .btn-detail:hover {
    background-color: #d63384;
    color: white;
    transform: scale(1.05);
}

.products-grid {
    list-style: none;
    padding: 0;
    margin: 0;
}

</style>

<li class="item hoa col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="150">
    <div class="card border-0 shadow-sm h-100">
        <a href="/san-pham/<?php echo $hoa->MaHoa; ?>" title="<?php echo htmlspecialchars($hoa->TenHoa); ?>">
            <img 
                src="/shophoa/public/images/hoa/<?php echo htmlspecialchars($hoa->Hinh); ?>" 
                class="card-img-top img-fluid" 
                alt="<?php echo htmlspecialchars($hoa->TenHoa); ?>"
                onerror="this.onerror=null; this.src='/shophoa/public/images/hoa/default.jpg';"
            >
        </a>
        <div class="card-body">
            <h5 class="card-title mb-2">
                <a href="/san-pham/<?php echo $hoa->MaHoa; ?>" title="<?php echo htmlspecialchars($hoa->TenHoa); ?>">
                    <?php echo htmlspecialchars($hoa->TenHoa); ?>
                </a>
            </h5>
            <p class="card-text">
                <?php echo number_format($hoa->Gia, 0, ',', '.'); ?>₫
            </p>
            <div class="button-group mt-auto">

            
<form method="post" class="add-to-cart-form" data-id="<?= $hoa->MaHoa ?>">
    <input type="hidden" name="ma_hoa" value="<?= $hoa->MaHoa ?>">
    <button type="submit" class="btn btn-success">
        <i class="fa fa-shopping-cart"></i> Thêm giỏ hàng
    </button>
</form>


    <a href="/shophoa/public/san-pham/<?php echo $hoa->MaHoa; ?>" class="btn btn-detail">
        <i class="fa fa-eye"></i> Xem chi tiết
    </a>
</div>

        </div>
    </div>
</li>






  

 



















  

 






