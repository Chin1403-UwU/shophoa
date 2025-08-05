<?php

class App
{
    protected $controller = 'Home'; // Controller mặc định
    protected $method = 'index';    // Phương thức mặc định
    protected $params = [];         // Tham số mặc định

    public function __construct()
    {
        $url = $this->parseUrl();

        

        // Kiểm tra controller tồn tại không
        if (isset($url[0])) {
            $controllerFile = '../app/controllers/' . ucfirst($url[0]) . 'Controller.php';
            if (file_exists($controllerFile)) {
                $this->controller = ucfirst($url[0]);
                unset($url[0]);
            }
        }
        
        // Nạp controller
        require_once '../app/controllers/' . $this->controller . 'Controller.php';
        $controllerName = $this->controller . 'Controller';
        $this->controller = new $controllerName;

        // Kiểm tra method tồn tại không
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Lấy params còn lại
        $this->params = $url ? array_values($url) : [];

        // Gọi phương thức của controller với các tham số
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            // Loại bỏ dấu / ở cuối, lọc bỏ các ký tự không hợp lệ, tách chuỗi thành mảng
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return ['home']; // Mặc định về home nếu không có url
    }
   

    
   
}