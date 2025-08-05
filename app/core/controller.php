<?php

class Controller
{
    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = []) {   
    // Khởi động session nếu cần
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // ✅ Thêm dòng này để biến từ controller có mặt trong view
    if (!empty($data)) {
        extract($data); // biến ['hoa' => ...] thành $hoa
    }

    // HEADER
    require_once '../app/views/includes/header.php'; 

    // VIEW CHÍNH
    if (file_exists('../app/views/' . $view . '.php')) {
        require_once '../app/views/' . $view . '.php'; 
    } else {
        die('Lỗi: File view không tồn tại tại đường dẫn: ' . $view);
    }

    // FOOTER
    require_once '../app/views/includes/footer.php'; 
}

}