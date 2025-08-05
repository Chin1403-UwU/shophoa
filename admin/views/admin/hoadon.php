<!-- DANH SÁCH HÓA ĐƠN - Responsive, Đẹp, Hồng chủ đạo -->
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>🌸 Danh sách hóa đơn</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff0f6;
      margin: 0;
      padding: 0;
    }

    h2 {
      margin: 20px;
      font-size: 28px;
      color: #c2185b;
      text-align: center;
    }

    .hoadon-table-container {
      margin: 20px auto;
      padding: 25px;
      background-color: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 14px rgba(233, 30, 99, 0.15);
      border: 1px solid #f8bbd0;
      max-width: 1200px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 800px;
    }

    th, td {
      padding: 14px 20px;
      border-bottom: 1px solid #fcdde7;
      text-align: left;
      font-size: 15px;
      color: #555;
    }

    th {
      background-color: #ffe4ec;
      color: #c2185b;
      text-transform: uppercase;
      font-weight: 600;
      font-size: 14px;
    }

    tr:hover {
      background-color: #fff5fa;
    }

    .status {
      padding: 6px 14px;
      border-radius: 20px;
      font-weight: 600;
      color: #fff;
      font-size: 0.85rem;
      display: inline-block;
    }

    .status.waiting { background-color: #ff9800; }
    .status.confirmed { background-color: #ab47bc; }
    .status.shipping { background-color: #ec407a; }
    .status.delivered { background-color: #4caf50; }
    .status.canceled { background-color: #f44336; }
    .status.refunded { background-color: #6a1b9a; }
    .status.pending_payment { background-color: #ffc107; color: #333; }
    .status.paid { background-color: #00bcd4; }

    select[name="trang_thai"] {
      padding: 6px 10px;
      font-size: 14px;
      border: 1px solid #e91e63;
      border-radius: 6px;
      background-color: #fff;
      color: #e91e63;
    }

    button {
      padding: 6px 14px;
      background-color: #e91e63;
      border: none;
      color: white;
      font-weight: bold;
      cursor: pointer;
      border-radius: 6px;
      margin-left: 10px;
    }

    button:hover {
      background-color: #c2185b;
    }

    .pagination {
      text-align: center;
      margin-top: 30px;
    }

    .pagination a {
      display: inline-block;
      margin: 0 5px;
      padding: 8px 14px;
      text-decoration: none;
      border-radius: 6px;
      background-color: #f8bbd0;
      color: white;
      font-weight: bold;
    }

    .pagination a.active {
      background-color: #e91e63;
    }

    .back-btn {
      display: inline-block;
      margin: 30px auto 0;
      text-align: center;
      font-size: 14px;
      background-color: #f48fb1;
      color: white;
      padding: 10px 18px;
      text-decoration: none;
      border-radius: 6px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      th, td {
        font-size: 14px;
        padding: 10px 12px;
      }

      select[name="trang_thai"],
      button {
        font-size: 13px;
        padding: 6px 10px;
      }
    }

    @media (max-width: 576px) {
      table {
        min-width: 100%;
        font-size: 13px;
      }

      .status {
        font-size: 0.75rem;
        padding: 4px 10px;
      }

      h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <h2>🌸 Danh sách hóa đơn</h2>

  <div class="hoadon-table-container">
    <table>
      <thead>
        <tr>
          <th>Mã HĐ</th>
          <th>Khách hàng</th>
          <th>Email</th>
          <th>Ngày đặt</th>
          <th>Trạng thái</th>
          <th>Thao tác</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($danhSachHoaDon as $hoaDon): ?>
          <tr>
            <td><?= htmlspecialchars($hoaDon->ma_hoa_don) ?></td>
            <td><?= htmlspecialchars($hoaDon->ten_khach_hang) ?></td>
            <td><?= htmlspecialchars($hoaDon->email) ?></td>
            <td><?= htmlspecialchars($hoaDon->ngay_dat) ?></td>
            <td>
              <?php
                $statusClass = '';
                switch ($hoaDon->trang_thai) {
                  case 'Chờ xác nhận': $statusClass = 'waiting'; break;
                  case 'Đã xác nhận': $statusClass = 'confirmed'; break;
                  case 'Chờ thanh toán': $statusClass = 'pending_payment'; break;
                  case 'Đã thanh toán': $statusClass = 'paid'; break;
                  case 'Đang giao': $statusClass = 'shipping'; break;
                  case 'Đã giao': $statusClass = 'delivered'; break;
                  case 'Hủy': $statusClass = 'canceled'; break;
                  case 'Hoàn tiền': $statusClass = 'refunded'; break;
                }
              ?>
              <span class="status <?= $statusClass ?>"><?= htmlspecialchars($hoaDon->trang_thai) ?></span>
            </td>
            <td>
              <form method="post" action="index.php?url=hoadon/capnhattrangthai" style="display: flex; align-items: center;">
                <input type="hidden" name="ma_hoa_don" value="<?= htmlspecialchars($hoaDon->ma_hoa_don) ?>">
                <select name="trang_thai">
                  <?php
                    $trangThais = ['Chờ xác nhận', 'Đã xác nhận', 'Chờ thanh toán', 'Đã thanh toán', 'Đang giao', 'Đã giao', 'Hủy', 'Hoàn tiền'];
                    foreach ($trangThais as $tt) {
                      $selected = $hoaDon->trang_thai == $tt ? 'selected' : '';
                      echo "<option value=\"$tt\" $selected>$tt</option>";
                    }
                  ?>
                </select>
                <button type="submit">Cập nhật</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if ($tongSoTrang > 1): ?>
      <div class="pagination">
        <?php for ($i = 1; $i <= $tongSoTrang; $i++): ?>
          <a href="index.php?url=hoadon/danhsach&page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>

    <div style="text-align: center;">
      <a href="/shophoa/public/index.php?url=admin" class="back-btn">← Quay lại trang chủ Admin</a>
    </div>
  </div>

</body>
</html>
