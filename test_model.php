<?php
require_once __DIR__ . '/app/models/ProductModel.php';
require_once __DIR__ . '/app/config/database.php';


$model = new ProductModel();
$ds_hoa = $model->getHoaMoi();

// echo "<pre>";
// print_r($data);

echo "<pre>";
print_r($ds_hoa);
echo "</pre>";