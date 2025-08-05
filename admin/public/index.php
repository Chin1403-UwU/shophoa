<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load các file chính trong admin

// index.php (admin)

require_once '../../config/database.php'; // dùng chung config
require_once '../core/app.php';           // app xử lý riêng cho admin
require_once '../core/controller.php';    // nếu có controller base class


// Autoload controller và model của admin
spl_autoload_register(function($className) {
    $parts = explode('\\', $className);
    $name = array_pop($parts);

    $controllerPath = __DIR__ . '/../controllers/' . $name . '.php';
    $modelPath = __DIR__ . '/../models/' . $name . '.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    } elseif (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// Khởi tạo app cho admin
$app = new App();
