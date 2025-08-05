<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class DangXuatController {
    public function index() {
        session_destroy(); // Hủy toàn bộ session
        header('Location: /shophoa/public/admin/dangNhap'); // Chuyển về trang chính admin
        exit();
    }
}
