<style>
  /* Tiêu đề chung cho các danh sách hoa */
  .title-hoa-moi {
    font-size: 2.2rem;
    color: #d63384; /* Hồng đậm */
    text-align: center;
    margin: 40px 0 20px;
    font-weight: 700;
    text-shadow: 1px 1px 2px rgba(214, 51, 132, 0.3);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
    padding-bottom: 10px;
  }
  .title-hoa-moi::after {
    content: "";
    width: 80px;
    height: 4px;
    background: linear-gradient(to right, #d63384, #ffb6c1);
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 2px;
  }

  /* Phân trang */
  .pagination {
    margin-top: 2rem;
    display: flex;
    justify-content: center;
    user-select: none;
  }
  .pagination .page-item {
    margin: 0 4px;
  }
  .pagination .page-link {
    color: #d63384; /* Màu hồng hoa */
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 8px 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    background-color: white;
    text-decoration: none;
  }
  .pagination .page-link:hover {
    background-color: #f8d7da;
    color: #721c24;
  }
  .pagination .active .page-link {
    background-color: #d63384;
    border-color: #d63384;
    color: white;
    font-weight: 700;
    cursor: default;
  }
</style>

<h2 class="title-hoa-moi">💸 Danh sách Hoa Khuyến Mãi 💸</h2>

<div class="container">
  <div class="row">
    <?php foreach ($data['dsHoaKhuyenMai'] as $hoa): ?>
      <?php include '../app/views/partials/card.php'; ?>
    <?php endforeach; ?>
  </div>

  <?php
    $total = isset($data['total']) ? (int)$data['total'] : 0;
    $limit = isset($data['limit']) && $data['limit'] > 0 ? (int)$data['limit'] : 1;
    $tongTrang = ceil($total / $limit);

    if ($tongTrang > 1):
  ?>
  <nav aria-label="Phân trang danh sách hoa khuyến mãi">
    <ul class="pagination" role="navigation" aria-label="Pagination">
      <?php for ($i = 1; $i <= $tongTrang; $i++): ?>
        <li class="page-item <?= ($i == $data['currentPage']) ? 'active' : '' ?>" aria-current="<?= ($i == $data['currentPage']) ? 'page' : '' ?>">
          <a
            class="page-link"
            href="?url=hoaKhuyenMai&page=<?= $i ?>"
            aria-label="Trang <?= $i ?>"
            <?= ($i == $data['currentPage']) ? 'tabindex="-1" aria-disabled="true"' : '' ?>
          >
            <?= $i ?>
          </a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
  <?php endif; ?>
</div>
