<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$soLuongGioHang = 0;
if (isset($_SESSION['user']) && isset($_SESSION['user']['id'])) {
    require_once __DIR__ . '/../../models/GioHangModel.php';
    $gioHangModel = new GioHangModel();
    $maKH = $_SESSION['user']['id'];
    $gioHang = $gioHangModel->layGioHang($maKH);
    if ($gioHang && is_array($gioHang)) {
        foreach ($gioHang as $item) {
            $soLuongGioHang += $item->so_luong;
        }
    }
}
$isLoggedIn = isset($_SESSION['user']);
$username = $isLoggedIn ? htmlspecialchars($_SESSION['user']['ten_khach_hang']) : '';

$baseUrl = "http://localhost/shophoa/public";
$logo = "logo.png";
?>

<!-- FONT + BOOTSTRAP -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
  a { text-decoration: none !important; }

  /* HEADER CHÍNH */
  .header-main {
    background: #fff;
    border-bottom: 2px solid #f48fb1; /* viền đậm hơn hồng nhạt */
  }

  /* THANH TOP */
  .header-top {
    background-color: #fce4ec;
    padding: 8px 20px;
    font-size: 15px;
    font-weight: 600;
  }
  .header-top a, .header-top span {
    color: #880e4f;
    font-weight: 700;
    text-shadow: 0 0 2px #f48fb1;
  }

  /* LOGO */
  .header-logo img {
    height: 70px;
    filter: drop-shadow(0 0 4px #d81b60);
    transition: transform 0.3s ease;
  }
  .header-logo img:hover {
    transform: scale(1.05);
  }

  /* MENU CHÍNH */
  .nav-link {
    color: #880e4f !important;
    font-weight: 700;
    padding: 14px 24px;
    font-size: 1.1rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    text-shadow: 0 0 3px #d81b60;
    transition: color 0.3s ease, text-shadow 0.3s ease;
  }
  .nav-link:hover {
    color: #e91e63 !important;
    font-weight: 800;
    text-shadow: 0 0 8px #f48fb1;
  }

  /* Ô tìm kiếm */
  .search-bar input {
    width: 200px;
    border: 2px solid #e91e63;
    border-radius: 22px;
    padding: 8px 14px;
    outline: none;
    font-weight: 600;
    transition: box-shadow 0.3s ease;
  }
  .search-bar input:focus {
    box-shadow: 0 0 8px #f48fb1;
  }

  /* ICON GIỎ HÀNG */
  .cart-icon {
    position: relative;
    font-size: 20px;
    color: #e91e63;
    margin: 0 12px;
  }
  #cart-count {
    position: absolute;
    top: -8px;
    right: -12px;
    background: #e91e63;
    color: white;
    border-radius: 50%;
    padding: 3px 7px;
    font-size: 12px;
    font-weight: 700;
    line-height: 1;
    box-shadow: 0 0 4px #d81b60;
  }

  /* ICON NGƯỜI DÙNG */
  .user-icon {
    font-size: 20px;
    color: #e91e63;
    cursor: pointer;
    position: relative;
  }

  /* MENU USER DESKTOP */
  .user-menu-desktop {
    display: none;
    position: absolute;
    top: 32px;
    right: 0;
    background-color: #fff0f6;
    padding: 12px 18px;
    border: 2px solid #f48fb1;
    border-radius: 7px;
    z-index: 999;
    min-width: 180px;
    text-align: left;
    box-shadow: 0 0 8px #f48fb1;
  }
  .user-menu-desktop a {
    display: block;
    color: #880e4f;
    padding: 8px 0;
    font-size: 15px;
    font-weight: 700;
    transition: color 0.3s ease;
  }
  .user-menu-desktop a:hover {
    color: #e91e63;
  }
  .user-menu-desktop span {
    display: block;
    font-size: 15px;
    color: #880e4f;
    margin-bottom: 6px;
    font-weight: 700;
  }

  .user-wrapper {
    position: relative;
    margin-left: 15px;
  }

  /* MOBILE HEADER */
  #bsm_header_mobile {
    background: #fff;
    padding: 12px 20px;
    border-bottom: 2px solid #f48fb1;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .mobile-logo img {
    height: 50px;
    filter: drop-shadow(0 0 4px #d81b60);
  }
  .icon-toggle {
    font-size: 24px;
    cursor: pointer;
    color: #e91e63;
    transition: color 0.3s ease;
  }
  .icon-toggle:hover {
    color: #d81b60;
  }
  .mobile-menu, .mobile-user {
    display: none;
    background: #fff0f6;
    padding: 18px;
  }
  .mobile-menu a, .mobile-user a {
    display: block;
    padding: 10px 0;
    color: #880e4f;
    border-bottom: 1px solid #f8bbd0;
    font-weight: 700;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    transition: color 0.3s ease;
  }
  .mobile-menu a:hover, .mobile-user a:hover {
    color: #e91e63;
  }

  .mobile-search input {
    width: 100%;
    border-radius: 22px;
    padding: 8px 14px;
    border: 2px solid #e91e63;
    font-weight: 600;
    transition: box-shadow 0.3s ease;
  }
  .mobile-search input:focus {
    box-shadow: 0 0 8px #f48fb1;
  }

  /* ẨN HIỆN THEO KÍCH THƯỚC */
  @media (max-width: 991px) {
    .header-main { display: none; }
  }
  @media (min-width: 992px) {
    #bsm_header_mobile, .mobile-menu, .mobile-user { display: none !important; }
  }

  /* FLASH MESSAGE */
  .flash-message {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #d4edda;
    color: #155724;
    padding: 18px 28px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1.15rem;
    box-shadow: 0 0 12px rgba(0,0,0,0.25);
    z-index: 9999;
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
    animation: fadeOut 3s forwards;
  }
  @keyframes fadeOut {
    0% { opacity: 1; }
    70% { opacity: 1; }
    100% { opacity: 0; display: none; }
  }
</style>

<!-- ========== DESKTOP HEADER ========== -->
<div class="header-main d-none d-lg-block">
  <!-- TOP BAR -->
  <div class="header-top d-flex justify-content-end align-items-center">
    <form action="<?= $baseUrl ?>/product/search" method="GET" style="display: flex; gap: 8px;">
      <input type="text" name="keyword" placeholder="Tìm hoa..." required>
      <button type="submit" style="font-weight:700; color:#e91e63; background:none; border:none; cursor:pointer;">🔍</button>
    </form>

    <a href="/shophoa/public/index.php?url=giohang" class="cart-icon">
      <i class="fa fa-shopping-cart"></i>
      <span id="cart-count-desktop"><?= $soLuongGioHang ?></span>
    </a>

    <!-- ICON NGƯỜI + MENU -->
    <div class="user-wrapper">
      <i class="fas fa-user user-icon" id="toggleUserDesktop"></i>
      <div class="user-menu-desktop" id="userMenuDesktop">
        <nav>
          <?php if (isset($_SESSION['user']) && !empty($_SESSION['user']['ten_khach_hang'])) : ?>
            <span>👋 Xin chào, <?= htmlspecialchars($_SESSION['user']['ten_khach_hang']) ?></span>
            <a href="/shophoa/public/auth/logout">Đăng xuất</a>
          <?php else : ?>
            <a href="/shophoa/public/auth/login">Đăng nhập khách</a>
            <a href="/shophoa/public/auth/register">Đăng ký</a>
            <a href="/shophoa/public/admin/dang-nhap" style="color:red; font-weight:bold;">Admin</a>
          <?php endif; ?>
        </nav>
      </div>
    </div>
  </div>

  <!-- MAIN MENU -->
  <div class="container d-flex align-items-center justify-content-between py-2">
    <ul class="nav">
      <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?>/index.php">Trang chủ</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?>/index.php?url=hoatuoi">Hoa tươi</a></li>
    </ul>

    <div class="header-logo text-center">
      <img src="<?= $baseUrl ?>/images/logo/<?= $logo ?>" alt="Logo">
    </div>

    <?php if (!empty($_SESSION['flash_message'])) : ?>
      <div class="flash-message">
        <?= $_SESSION['flash_message'] ?>
      </div>
      <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <ul class="nav">
      <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?>/pages/gioithieu">Giới thiệu</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= $baseUrl ?>/index.php?url=home/check_hoadon">Check hóa đơn</a></li>
    </ul>
  </div>
</div>

<!-- ========== MOBILE / TABLET HEADER ========== -->
<div id="bsm_header_mobile" class="d-lg-none">
  <i class="fas fa-bars icon-toggle" id="toggleMenu"></i>

  <div class="mobile-logo">
    <img src="<?= $baseUrl ?>/images/logo/<?= $logo ?>" alt="Logo">
  </div>

  <div>
    <a href="/shophoa/public/index.php?url=giohang" class="cart-icon">
      <i class="fa fa-shopping-cart"></i>
      <span id="cart-count-mobile"><?= $soLuongGioHang ?></span>
    </a>

    <i class="fas fa-user icon-toggle" id="toggleUser"></i>
  </div>
</div>

<!-- MENU MOBILE -->
<div class="mobile-menu" id="mainMenu">
  <a class="nav-link" href="<?= $baseUrl ?>/index.php">Trang chủ</a>
  <a class="nav-link" href="<?= $baseUrl ?>/index.php?url=pages/gioithieu">Giới thiệu</a>
  <a class="nav-link" href="<?= $baseUrl ?>/index.php?url=hoatuoi">Hoa tươi</a>
  <a class="nav-link" href="<?= $baseUrl ?>/index.php?url=home/check_hoadon">Check hóa đơn</a>
  <div class="mobile-search mt-2">
    <form action="<?= $baseUrl ?>/product/search" method="GET" style="display: flex; gap: 5px;">
      <input type="text" name="keyword" placeholder="Tìm kiếm hoa..." required>
      <button type="submit" style="font-weight:700; color:#e91e63; background:none; border:none; cursor:pointer;">🔍</button>
    </form>
  </div>
</div>

<!-- USER MOBILE -->
<div class="mobile-user" id="userMenu">
  <?php if ($isLoggedIn) : ?>
    <a href="#">Xin chào, <?= $username ?></a>
    <a href="/shophoa/public/auth/logout">Đăng xuất</a>
  <?php else : ?>
    <a href="/shophoa/public/auth/login">Đăng nhập khách</a>
    <a href="/shophoa/public/auth/register">Đăng ký</a>
    <a href="/shophoa/public/admin/dang-nhap" style="color:red;">Admin</a>
  <?php endif; ?>
</div>

<!-- TOGGLE JS -->
<script>
  // Mobile toggle
  document.getElementById("toggleMenu").addEventListener("click", function () {
    const menu = document.getElementById("mainMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  });
  document.getElementById("toggleUser").addEventListener("click", function () {
    const userMenu = document.getElementById("userMenu");
    userMenu.style.display = (userMenu.style.display === "block") ? "none" : "block";
  });

  // Desktop toggle
  document.getElementById("toggleUserDesktop").addEventListener("click", function () {
    const desktopMenu = document.getElementById("userMenuDesktop");
    desktopMenu.style.display = (desktopMenu.style.display === "block") ? "none" : "block";
  });
</script>
