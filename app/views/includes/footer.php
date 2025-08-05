<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title><?= isset($data['pageTitle']) ? $data['pageTitle'] : 'Shop Hoa Tươi' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
    }

    footer {
      background-color: #f8bbd0;
      color: #6a1b9a;
      margin-top: 50px;
    }

    footer a {
      color: #6a1b9a;
      text-decoration: none;
    }

    footer a:hover {
      color: #d81b60;
      text-decoration: underline;
    }

    .text-brand {
      color: #d81b60 !important;
    }

    .footer-icon i {
      font-size: 1.3rem;
      transition: color 0.3s;
    }

    .footer-icon i:hover {
      color: #ad1457;
    }

    @media (max-width: 767.98px) {
      footer .row > div {
        margin-bottom: 30px;
        text-align: center;
      }

      .footer-icon {
        margin-top: 15px;
      }
    }

    hr {
      border-top: 1px solid #ec407a;
    }
  </style>
</head>
<body>

  <!-- Footer -->
  <footer class="pt-5 pb-4">
    <div class="container">
      <div class="row">

        <!-- Cột: Giới thiệu -->
        <div class="col-md-3 col-lg-3 col-xl-3 mx-auto">
          <h5 class="text-uppercase mb-4 font-weight-bold text-brand">Shop Hoa Tươi</h5>
          <p>Chuyên cung cấp hoa tươi: hoa sinh nhật, hoa cưới, hoa khai trương. Giao hoa nhanh toàn quốc.</p>
        </div>

        <!-- Cột: Liên kết -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto">
          <h5 class="text-uppercase mb-4 font-weight-bold text-brand">Liên kết</h5>
          <p><a href="<?= $baseUrl ?>/index.php">Trang chủ</a></p>
          <p><a href="<?= $baseUrl ?>/index.php?url=hoatuoi">Sản phẩm</a></p>
          <p><a href="<?= $baseUrl ?>/pages/gioithieu">Giới thiệu</a></p>
          <!-- <p><a href="/shophoa/public/index.php?url=lienhe">Liên hệ</a></p> -->
        </div>

        <!-- Cột: Hỗ trợ -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto">
        <h5 class="text-uppercase mb-4 font-weight-bold text-brand">Hỗ trợ</h5>
        <p><a href="<?= $baseUrl ?>/hotro/chinhsach_doitra">Chính sách đổi trả</a></p>
        <p><a href="<?= $baseUrl ?>/hotro/baomat">Chính sách bảo mật</a></p>
        <p><a href="<?= $baseUrl ?>/hotro/thanhtoan">Thanh toán</a></p>
        <p><a href="<?= $baseUrl ?>/hotro/faq">Câu hỏi thường gặp</a></p>
      </div>

        <!-- Cột: Liên hệ -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto">
          <h5 class="text-uppercase mb-4 font-weight-bold text-brand">Liên hệ</h5>
          <p><i class="fas fa-home mr-2"></i> 123 Hoa Hồng, Q.1, TP.HCM</p>
          <p><i class="fas fa-envelope mr-2"></i> lienhe@shophoatuoi.vn</p>
          <p><i class="fas fa-phone mr-2"></i> 0123 456 789</p>
          <p><i class="fas fa-print mr-2"></i> 0123 456 780</p>
        </div>

      </div>

      <hr class="mb-4">

      <!-- Mạng xã hội -->
      <div class="row align-items-center">
        <div class="col-md-7 col-lg-8 text-center text-md-left">
          <p>© 2025 <strong class="text-brand">Shop Hoa Tươi</strong> - All rights reserved.</p>
        </div>
        <div class="col-md-5 col-lg-4 text-center text-md-right footer-icon">
          <a href="#" class="text-dark mr-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-dark mr-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-dark mr-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-dark"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- AOS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 800, once: true });
  </script>

  <!-- Thông báo giỏ hàng -->
  <div id="thongbao-giohang" style="
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #28a745;
      color: white;
      padding: 16px 32px;
      border-radius: 8px;
      z-index: 9999;
      font-size: 18px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
  ">✅ Đã thêm vào giỏ hàng!</div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
          e.preventDefault();
          var formData = new FormData(form);
          fetch('/shophoa/public/index.php?url=giohang/them', {
              method: 'POST',
              body: formData
          })
          .then(res => res.json())
          .then(data => {
            const tb = document.getElementById('thongbao-giohang');
            if (data.success) {
              const cartCountDesktop = document.getElementById('cart-count-desktop');
              const cartCountMobile = document.getElementById('cart-count-mobile');
              if (cartCountDesktop) cartCountDesktop.textContent = data.totalQuantity;
              if (cartCountMobile) cartCountMobile.textContent = data.totalQuantity;
              tb.textContent = "✅ Đã thêm vào giỏ hàng!";
              tb.style.backgroundColor = "#28a745";
            } else {
              tb.textContent = data.message || "❌ Thêm giỏ hàng thất bại!";
              tb.style.backgroundColor = "#dc3545";
            }
            tb.style.display = 'block';
            setTimeout(() => { tb.style.display = 'none'; }, 2500);
          })
          .catch(() => alert('⚠️ Lỗi kết nối máy chủ. Vui lòng thử lại!'));
        });
      });
    });
  </script>

</body>
</html>
