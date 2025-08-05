<?php
// app/views/home/index.php

require_once '../app/views/includes/banner.php';
?>

<style>
  /* TAB NAV */
  .nav-tabs .nav-link {
    color: #d63384;
    border: 1px solid transparent;
    font-weight: 600;
    transition: all 0.3s ease;
    padding: 12px 25px;
    font-size: 1.1rem;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .nav-tabs .nav-link.active {
    background-color: #fce4ec;
    border-color: #d63384 #d63384 #fff;
    color: #d63384;
    font-weight: 700;
  }

  .nav-tabs .nav-link:hover:not(.active) {
    color: #c2185b;
  }

  /* TIÊU ĐỀ CHUNG */
  h2.text-center {
    color: #d63384;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-weight: 700;
    margin-bottom: 2rem;
  }

  /* CARD TRONG TAB */
  .tab-content .card {
    border: 1px solid #f8bbd0;
    box-shadow: 0 0 6px rgba(214, 51, 132, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .tab-content .card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 18px rgba(214, 51, 132, 0.3);
    z-index: 10;
  }

  /* NÚT XEM THÊM */
  .btn-more-wrapper {
    margin-top: 30px;
  }

  .btn-more-wrapper .btn {
    background: linear-gradient(90deg, #ec407a, #d63384);
    border: none;
    border-radius: 30px;
    padding: 14px 36px;
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
    box-shadow: 0 6px 15px rgba(214, 51, 132, 0.35);
    transition: all 0.3s ease-in-out;
  }

  .btn-more-wrapper .btn:hover,
  .btn-more-wrapper .btn:focus {
    background: linear-gradient(90deg, #d81b60, #ad1457);
    box-shadow: 0 8px 25px rgba(214, 51, 132, 0.55);
    transform: translateY(-2px);
    outline: none;
    color: white;
  }

  /* TAB PANES MƯỢT MÀ */
  .tab-pane {
    transition: opacity 0.5s ease;
  }

  /* Bổ sung để tab fade mượt và không nhấp nháy */
.tab-pane.fade {
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
  display: none;
}

.tab-pane.fade.show {
  opacity: 1;
  display: block;
}

</style>

<div class="container mt-4">
  <hr class="my-4">

  <h2 class="text-center">Lựa Chọn Hoàn Hảo Cho Mọi Dịp</h2>

  <!-- Tabs -->
  <ul class="nav nav-tabs" id="productTab" role="tablist">
    <li class="nav-item" role="presentation">
      <a
        class="nav-link active"
        id="new-tab"
        data-toggle="tab"
        href="#new"
        role="tab"
        aria-controls="new"
        aria-selected="true"
      >Hoa Mới</a>
    </li>
    <li class="nav-item" role="presentation">
      <a
        class="nav-link"
        id="best-tab"
        data-toggle="tab"
        href="#best"
        role="tab"
        aria-controls="best"
        aria-selected="false"
      >Hoa Bán Chạy</a>
    </li>
    <li class="nav-item" role="presentation">
      <a
        class="nav-link"
        id="sale-tab"
        data-toggle="tab"
        href="#sale"
        role="tab"
        aria-controls="sale"
        aria-selected="false"
      >Hoa Khuyến Mãi</a>
    </li>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="productTabContent">
    <!-- Hoa Mới -->
    <div
      class="tab-pane fade show active"
      id="new"
      role="tabpanel"
      aria-labelledby="new-tab"
    >
      <div class="row mt-4">
        <?php foreach ($data['hoa_moi'] as $hoa): ?>
          <?php include '../app/views/partials/card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="btn-more-wrapper text-center">
        <a href="index.php?url=hoaMoi" class="btn">Xem thêm hoa mới</a>
      </div>
    </div>

    <!-- Hoa Bán Chạy -->
    <div
      class="tab-pane fade"
      id="best"
      role="tabpanel"
      aria-labelledby="best-tab"
    >
      <div class="row mt-4">
        <?php foreach ($data['hoa_ban_chay'] as $hoa): ?>
          <?php include '../app/views/partials/card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="btn-more-wrapper text-center">
        <a href="index.php?url=hoaBanChay" class="btn">Xem thêm hoa bán chạy</a>
      </div>
    </div>

    <!-- Hoa Khuyến Mãi -->
    <div
      class="tab-pane fade"
      id="sale"
      role="tabpanel"
      aria-labelledby="sale-tab"
    >
      <div class="row mt-4">
        <?php foreach ($data['hoa_khuyen_mai'] as $hoa): ?>
          <?php include '../app/views/partials/card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="btn-more-wrapper text-center">
        <a href="index.php?url=hoaKhuyenMai" class="btn">Xem thêm hoa khuyến mãi</a>
      </div>
    </div>
  </div>
</div>

<!-- JS (nếu chưa có jQuery & Bootstrap JS thì phải include) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(function() {
    $('#productTab a').on('click', function(e) {
      e.preventDefault();
      var target = $(this).attr('href'); // id tab cần show
      if ($(this).hasClass('active')) return; // click tab đang active thì thôi

      // Bỏ active cũ
      $('#productTab a.active').removeClass('active');
      $('.tab-pane.fade.show.active').removeClass('show active').fadeOut(300, function() {
        // Hiện tab mới với hiệu ứng fadeIn
        $(target).fadeIn(300).addClass('show active');
      });

      // Bật active cho tab mới
      $(this).addClass('active');
    });

    // Khởi tạo tab đầu tiên hiện
    $('.tab-pane.fade.show.active').show();
  });
</script>

