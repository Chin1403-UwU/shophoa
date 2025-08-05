$route['gioithieu'] = 'pages/gioithieu';
<?php
$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($controller) {
    case 'home':
        require_once '../controllers/HomeController.php';
        $ctr = new HomeController();
        break;

    case 'pages':
        require_once '../controllers/PagesController.php';
        $ctr = new PagesController();
        break;

    case 'checkhoadon':
        require_once '../controllers/CheckHoaDonController.php';
        $ctr = new CheckHoaDonController();
        break;

    default:
        die("404 - Controller not found");
}

$ctr->$action();


// Ví dụ
$router->get('/dang-ky', 'AuthController@register');
$router->post('/dang-ky', 'AuthController@register');

$router->get('/dang-nhap', 'AuthController@login');
$router->post('/dang-nhap', 'AuthController@login');
