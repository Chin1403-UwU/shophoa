<?php session_start(); ?>
<h2>Chào quản trị viên: <?= $_SESSION['admin']->ho_ten ?></h2>
<a href="index.php?url=dangxuat">Đăng xuất</a>