<?php

class App
{
    protected $controller = 'Dashboard'; // ✅ Controller mặc định (đổi từ 'Home')
    protected $method = 'index';         // Method mặc định
    protected $params = [];              // Tham số mặc định

    public function __construct()
    {
        $url = $this->parseUrl();

        // Kiểm tra controller tồn tại không
        if (isset($url[0])) {
            $possibleController = ucfirst($url[0]) . 'Controller';
            $controllerFile = __DIR__ . '/../controllers/' . $possibleController . '.php';

            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $this->controller = ucfirst($url[0]); // Gán tên controller
                unset($url[0]);
            } else {
                // Nếu không tìm thấy file controller, báo lỗi
                die("❌ Không tìm thấy controller: $possibleController");
            }
        } else {
            // ✅ Controller mặc định: DashboardController
            require_once __DIR__ . '/../controllers/DashboardController.php';
        }

        // Tạo đối tượng controller
        $controllerName = $this->controller . 'Controller';
        $this->controller = new $controllerName;

        // Kiểm tra method tồn tại
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Lấy các tham số còn lại
        $this->params = $url ? array_values($url) : [];

        // Gọi controller/method với các params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }

        // ✅ Nếu không có url, sẽ dùng controller mặc định (Dashboard)
        return ['dashboard'];
    }
}
