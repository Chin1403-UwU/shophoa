<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
if (isset($khongHienHeader) && $khongHienHeader === true) {
    return;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap + FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #e83e8c;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      overflow-y: auto;
      padding-top: 60px;
      transition: transform 0.3s ease;
    }

    .admin-header {
      background-color: #e83e8c;
      height: 60px;
      padding: 0 20px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: fixed;
      top: 0;
      left: 250px;
      right: 0;
      z-index: 999;
      transition: left 0.3s ease;
    }

    .content-wrapper {
      margin-left: 250px;
      padding: 80px 20px 20px;
      min-height: 100vh;
      background-color: #f8f9fa;
      transition: margin-left 0.3s ease;
    }

    .hover-item:hover {
      background-color: #f062a6 !important;
      text-decoration: none;
    }

    /* Toggle button */
    .menu-toggle {
      display: none;
      font-size: 24px;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .admin-header {
        left: 0;
      }

      .content-wrapper {
        margin-left: 0;
        padding-top: 80px;
      }

      .menu-toggle {
        display: block;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <!-- Thêm menu ở đây -->
  </div>

  <!-- Header -->
  <div class="admin-header">
    <div class="d-flex align-items-center">
      <span class="menu-toggle mr-3" onclick="toggleSidebar()">
        <i class="fa fa-bars"></i>
      </span>
      <!-- <a class="text-white font-weight-bold h5 mb-0" href="index.php?url=adminhome">Admin Panel</a> -->
    </div>
    <div class="d-flex align-items-center">
      <span class="mr-3">
        👋 Xin chào, <?= isset($_SESSION['admin']) ? htmlspecialchars($_SESSION['admin']['ho_ten']) : 'Admin' ?>
      </span>
      <a href="/shophoa/admin/public/index.php?url=dangXuat" class="text-white" style="text-decoration: none;">
    <i class="fa fa-sign-out-alt"></i> Đăng xuất
</a>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('active');
    }
  </script>
