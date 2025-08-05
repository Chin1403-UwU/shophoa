<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../config/database.php';

require_once __DIR__ . '/../app/core/App.php';
require_once __DIR__ . '/../app/core/Controller.php';

// Tự động nạp các class trong thư mục app/
spl_autoload_register(function($className) {
    $parts = explode('\\', $className);
    $name = array_pop($parts);
    if (file_exists(__DIR__ . '/../app/controllers/' . $name . '.php')) {
        require_once __DIR__ . '/../app/controllers/' . $name . '.php';
    } elseif (file_exists(__DIR__ . '/../app/models/' . $name . '.php')) {
        require_once __DIR__ . '/../app/models/' . $name . '.php';
    }
});

$app = new App();

// public/index.php



    // Các controller khác ...







