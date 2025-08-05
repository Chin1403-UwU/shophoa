<!-- Nút toggle menu (hiện khi màn hình nhỏ) -->
<button id="toggleSidebar" class="btn btn-pink d-lg-none" style="position: fixed; top: 10px; left: 10px; z-index: 1100;">
  <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="p-3">
    <ul class="list-unstyled mt-4">
      <li class="mb-3">
        <a href="index.php?url=dashboard" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeTongQuan ?? '' ?>">
          <i class="fas fa-tachometer-alt mr-2"></i> Tổng quan
        </a>
      </li>
      <li class="mb-3">
        <a href="index.php?url=qlsp" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeSanPham ?? '' ?>">
          <i class="fas fa-th mr-2"></i> Quản lý sản phẩm
        </a>
      </li>
      <li class="mb-3">
        <a href="index.php?url=hoadon" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeHoaDon ?? '' ?>">
          <i class="fas fa-file-invoice mr-2"></i> Quản lý đơn hàng
        </a>
      </li>
      <!-- <li class="mb-3">
        <a href="index.php?url=quanly_noidung" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeNoiDung ?? '' ?>">
          <i class="fas fa-bullhorn mr-2"></i> Quản lý nội dung
        </a>
      </li> -->
      <li class="mb-3">
        <a href="index.php?url=khachhang" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeKhachHang ?? '' ?>">
          <i class="fas fa-users mr-2"></i> Quản lý khách hàng
        </a>
      </li>
      <li class="mb-3">
        <a href="index.php?url=thongke" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeThongKe ?? '' ?>">
          <i class="fas fa-chart-bar mr-2"></i> Thống kê
        </a>
      </li>
      <!-- <li class="mb-3">
        <a href="index.php?url=cai_dat_thong_tin" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeThongTin ?? '' ?>">
          <i class="fas fa-info-circle mr-2"></i> Cài đặt thông tin
        </a>
      </li> -->
      <li class="mb-3">
        <a href="index.php?url=cai_dat_tai_khoan" class="text-white d-block px-2 py-2 rounded hover-item <?= $activeTaiKhoan ?? '' ?>">
          <i class="fas fa-user-cog mr-2"></i> Đổi mật khẩu 
        </a>
      </li>
    </ul>
  </div>
</aside>

<style>
  .admin-sidebar {
    width: 250px;
    height: 100vh;
    background-color: #e83e8c;
    position: fixed;
    color: #fff;
    top: 0;
    left: 0;
    z-index: 1000;
    transition: transform 0.3s ease-in-out;
  }

  .hover-item:hover {
    background-color: #f062a6 !important;
    text-decoration: none;
  }

  @media (max-width: 991px) {
    .admin-sidebar {
      transform: translateX(-100%);
    }

    .admin-sidebar.show {
      transform: translateX(0);
    }
  }

  @media (max-width: 480px) {
    .admin-sidebar {
      width: 100%;
      height: auto;
    }

    .admin-sidebar ul {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .admin-sidebar a {
      font-size: 15px;
    }
  }

  .btn-pink {
    background-color: #e91e63;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
  }

  .btn-pink:hover {
    background-color: #d81b60;
  }
</style>

<script>
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('adminSidebar');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('show');
  });
</script>
