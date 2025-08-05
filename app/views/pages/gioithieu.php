<!-- app/views/pages/gioithieu.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Giới thiệu | Rio Flower</title>
</head>

<body>

  <?php include __DIR__ . '/../includes/header.php'; ?>

  <!-- Background Section -->
  <div class="position-relative" style="background-image: url('<?= $baseUrl ?>/images/hoa/bsm_left_side.png'); background-size: cover; background-position: center; min-height: 600px;">
    <div style="background-color: rgba(0, 0, 0, 0.4); position: absolute; top: 0; left: 0; right: 0; bottom: 0;"></div>

    <div class="position-relative z-1 container py-5">
      <div class="bg-white p-4 rounded shadow mx-auto" style="max-width: 800px;">
        <h2 class="fw-bold text-danger">Giới thiệu về Rio Flower</h2>
        <p>Chào mừng bạn đến với <strong>Rio Flower</strong> – nơi gửi gắm yêu thương qua những bó hoa tươi thắm.</p>
        <p>Chúng tôi tự hào là một trong những cửa hàng hoa uy tín và chất lượng hàng đầu. Với đội ngũ cắm hoa chuyên nghiệp, chúng tôi cam kết mang đến những sản phẩm hoa nghệ thuật tinh tế, độc đáo.</p>
        <p>Hãy để chúng tôi giúp bạn truyền tải cảm xúc đến những người thân yêu qua từng cánh hoa!</p>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>
