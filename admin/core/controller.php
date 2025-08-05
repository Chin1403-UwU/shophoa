<?php

class Controller
{
    public function model($model)
    {
        $modelPath = __DIR__ . '/../models/' . $model . '.php';
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            die("Không tìm thấy model: $model");
        }
    }

    // thêm $useLayout để kiểm soát việc dùng header/footer
 public function view($view, $data = [], $useLayout = true)
{
    extract($data);

    $viewPath = __DIR__ . '/../views/' . $view . '.php';
    $layoutHeader = __DIR__ . '/../views/admin/layout/header.php';
    $layoutSidebar = __DIR__ . '/../views/admin/layout/sidebar.php';
    $layoutFooter = __DIR__ . '/../views/admin/layout/footer.php';

    if (!file_exists($viewPath)) {
        die("Không tìm thấy view: $viewPath");
    }

    if ($useLayout) {
        // Gọi header
        if (file_exists($layoutHeader)) {
            require_once $layoutHeader;
        } else {
            die("Không tìm thấy header.php trong layout admin.");
        }

        // Gọi sidebar
        if (file_exists($layoutSidebar)) {
            require_once $layoutSidebar;
        } else {
            die("Không tìm thấy sidebar.php trong layout admin.");
        }
    }

    // Gọi view chính
    require_once $viewPath;

    if ($useLayout) {
        // Gọi footer
        if (file_exists($layoutFooter)) {
            require_once $layoutFooter;
        } else {
            die("Không tìm thấy footer.php trong layout admin.");
        }
    }
}


}
