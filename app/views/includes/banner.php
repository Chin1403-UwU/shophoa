<?php
// app/views/includes/banner.php
// CHỈ chứa HTML + CSS + JS cho slider + banner nhỏ
?>

<style>
  .small-banner {
    position: relative;
    overflow: hidden;
  }

  .small-banner .btn-buy-now {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    padding: 6px 18px;
    font-weight: bold;
    font-size: 15px;
    border-radius: 30px;
    background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    color: white;
    border: none;
    transition: 0.3s ease;
    text-decoration: none;
  }

  .small-banner .btn-buy-now:hover {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    transform: translateX(-50%) scale(1.05);
    color: white;
  }
</style>

<!-- === CAROUSEL 2 SLIDES === -->
<div class="container mt-3">
  <div id="myCarousel" class="carousel slide" data-ride="carousel" data-interval="4000">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
    </ol>

    <!-- Slides -->
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="/shophoa/public/images/slider/1.jpg" alt="Slide 1" class="d-block w-100" style="max-height: 500px;">
      </div>
      <div class="carousel-item">
        <img src="/shophoa/public/images/slider/2.jpg" alt="Slide 2" class="d-block w-100" style="max-height: 500px;">
      </div>
    </div>

    <!-- Controls -->
    <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Trước</span>
    </a>
    <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Tiếp</span>
    </a>
  </div>
</div>

<!-- === 3 BANNER NHỎ === -->
<div class="container py-4" >
  <div class="row text-center">
    <div class="col-md-4 mb-3">
      <div class="small-banner">
        <img src="/shophoa/public/images/banner/1.jpg" alt="Điện hoa quốc tế" class="img-fluid rounded w-100">
        <a href="#" class="btn btn-buy-now">Mua ngay 💛</a>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="small-banner">
        <img src="/shophoa/public/images/banner/2.jpg" alt="Giao hoa toàn quốc" class="img-fluid rounded w-100">
        <a href="#" class="btn btn-buy-now">Mua ngay 💚</a>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="small-banner">
        <img src="/shophoa/public/images/banner/3.jpg" alt="Sự kiện sắp diễn ra" class="img-fluid rounded w-100">
        <a href="#" class="btn btn-buy-now">Mua ngay 💙</a>
      </div>
    </div>
  </div>
</div>

<!-- === THƯ VIỆN JS (nếu bạn chưa thêm ở layout) === -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- === KHỞI ĐỘNG SLIDER === -->
<script>
  $(document).ready(function(){
    $('#myCarousel').carousel({
      interval: 4000,
      pause: 'hover'
    });
  });
</script>





