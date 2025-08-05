<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Danh sách hoa | Shop hoa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #fff0f5; /* hồng nhạt nền */
      color: #4a4a4a;
    }

    h2 {
      text-align: center;
      margin: 30px 0 10px;
      color: #c2185b; /* hồng đậm */
      font-weight: 700;
      text-shadow: 0 0 5px #f48fb1;
    }

    .main-container {
      display: flex;
      flex-wrap: wrap;
      padding: 20px;
      gap: 20px;
    }

    /* Sidebar */
    .sidebar {
      width: 22%;
      padding: 15px 20px;
      background: #fce4ec; /* hồng rất nhạt */
      border-radius: 12px;
      box-shadow: 0 0 10px #f8bbd0;
      transition: box-shadow 0.3s ease;
    }
    .sidebar:hover {
      box-shadow: 0 0 15px #f48fb1;
    }

    .accordion-toggle {
      display: none;
      background-color: #f06292;
      color: #fff;
      padding: 10px;
      text-align: center;
      border: none;
      width: 100%;
      font-size: 1rem;
      cursor: pointer;
      border-radius: 8px;
      margin-bottom: 10px;
      font-weight: 600;
      box-shadow: 0 2px 8px #f48fb1;
      transition: background-color 0.3s ease;
    }
    .accordion-toggle:hover {
      background-color: #e91e63;
    }

    .accordion-content {
      display: block;
    }

    .sidebar h3 {
      color: #c2185b;
      margin-top: 20px;
      font-weight: 700;
      border-bottom: 2px solid #f48fb1;
      padding-bottom: 6px;
      letter-spacing: 0.05em;
    }

    .sidebar ul {
      list-style-type: none;
      padding-left: 0;
      margin-top: 10px;
    }

    .sidebar ul li {
      margin-bottom: 12px;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: #d81b60;
      font-weight: 600;
      padding: 4px 8px;
      border-radius: 6px;
      display: inline-block;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .sidebar ul li a:hover {
      color: #fff;
      background-color: #d81b60;
      text-decoration: none;
      box-shadow: 0 2px 8px #f48fb1;
    }

    /* Product list */
    .product-list {
      width: 75%;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 25px;
    }

    /* Product card */
    .product-card {
      background: #fff0f6;
      border: 2px solid #f48fb1;
      padding: 15px;
      border-radius: 16px;
      box-shadow: 0 4px 14px rgba(244, 143, 177, 0.3);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(244, 143, 177, 0.6);
      border-color: #e91e63;
    }

    .product-card img {
      width: 100%;
      height: 160px;
      object-fit: contain;
      border-radius: 12px;
      background-color: #fff;
      padding: 8px;
      box-shadow: 0 2px 8px #f8bbd0;
      transition: box-shadow 0.3s ease;
    }

    .product-card img:hover {
      box-shadow: 0 4px 16px #f06292;
    }

    .product-card h4 {
      margin: 10px 0 6px;
      font-weight: 700;
      color: #ad1457;
    }

    .product-card p {
      margin: 0 0 12px;
      color: #880e4f;
      font-weight: 600;
      font-size: 1rem;
    }

    .btn-pink {
      background-color: #d81b60;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 4px 12px #f48fb1;
      text-decoration: none;
      display: inline-block;
      user-select: none;
    }

    .btn-pink:hover {
      background-color: #b0144a;
      box-shadow: 0 6px 18px #e91e63;
      text-decoration: none;
      color: white;
    }

    .product-card form {
      margin-top: 6px;
      display: inline-block;
      width: 100%;
      text-align: center;
    }

    /* Pagination */
    .pagination {
      margin: 40px 0;
      text-align: center;
    }

    .pagination a {
      margin: 0 6px;
      padding: 8px 14px;
      background-color: #fff0f6;
      border: 1px solid #d81b60;
      color: #d81b60;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      transition: background-color 0.3s ease, color 0.3s ease;
      user-select: none;
    }

    .pagination a:hover {
      background-color: #d81b60;
      color: #fff;
      box-shadow: 0 4px 14px #f48fb1;
    }

    .pagination a.active {
      background-color: #d81b60;
      color: #fff;
      font-weight: 700;
      border: none;
      box-shadow: 0 4px 14px #f48fb1;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .main-container {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        margin-bottom: 20px;
      }

      .accordion-toggle {
        display: block;
      }

      .accordion-content {
        display: none;
      }

      .product-list {
        width: 100%;
      }

      .product-card img {
        height: 140px;
      }
    }

    @media (max-width: 576px) {
      .product-card {
        width: 100%;
      }

      .product-card img {
        height: 120px;
      }
    }
  </style>

  <script>
    function toggleAccordion() {
      var content = document.getElementById('accordionContent');
      content.style.display = content.style.display === 'block' ? 'none' : 'block';
    }
  </script>
</head>
<body>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h2><?= htmlspecialchars($data['title']) ?></h2>

<div class="main-container">
  <div class="sidebar">
    <button class="accordion-toggle" onclick="toggleAccordion()">☰ Menu sản phẩm</button>
    <div class="accordion-content" id="accordionContent">
      <h3>Loại hoa</h3>
      <ul>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/hoahop">Hoa hộp</a></li>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/hoagio">Hoa cắm giỏ</a></li>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/hoadaisanh">Hoa đại sảnh</a></li>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/hoabinh">Hoa cắm bình</a></li>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/hoacamtay">Hoa cầm tay</a></li>
      </ul>

      <h3>Tìm theo giá</h3>
      <ul>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/gia_0_500">0đ - 500.000đ</a></li>
        <li><a href="/shophoa/public/index.php?url=Hoatuoi/gia_500_1000">500.000đ - 1.000.000đ</a></li>
      </ul>
    </div>
  </div>

  <div class="product-list">
    <?php foreach ($data['flowers'] as $flower): ?>
      <div class="product-card">
        <img
          src="/shophoa/public/images/hoa/<?= htmlspecialchars($flower->Hinh); ?>"
          alt="<?= htmlspecialchars($flower->TenHoa); ?>"
          onerror="this.onerror=null; this.src='/shophoa/public/images/hoa/default.jpg';"
        >
        <h4><?= htmlspecialchars($flower->TenHoa) ?></h4>
        <p><?= number_format($flower->Gia, 0, ',', '.') ?> đ</p>

        <a href="/shophoa/public/index.php?url=ChiTietHoa/index/<?= $flower->MaHoa ?>" class="btn-pink" title="Xem chi tiết <?= htmlspecialchars($flower->TenHoa) ?>">
          <i class="fa fa-eye"></i> Xem chi tiết
        </a>
        <form method="post" class="add-to-cart-form" data-id="<?= $flower->MaHoa ?>">
          <input type="hidden" name="ma_hoa" value="<?= $flower->MaHoa ?>">
          <button type="submit" class="btn-pink" title="Thêm <?= htmlspecialchars($flower->TenHoa) ?> vào giỏ hàng">
            <i class="fa fa-shopping-cart"></i> Thêm giỏ hàng
          </button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php if (!empty($data['totalPages']) && $data['totalPages'] > 1): ?>
  <div class="pagination">
    <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
      <a href="/shophoa/public/index.php?url=hoatuoi/<?= $data['action'] ?>&page=<?= $i ?>"
         class="<?= ($i == $data['currentPage']) ? 'active' : '' ?>">
        <?= $i ?>
      </a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>

