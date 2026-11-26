<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
$chosen = engine();
$categories = repository()->categories();
$featured = array_slice(getAllRecords(['sort'=>'created_at','order'=>'desc']), 0, 6);
view()->render('home', [
    'title' => 'AutoDrive — автозапчасти для вашего автомобиля',
    'categories' => $categories,
    'featured' => $featured,
    'currentYear' => (int)date('Y'),
], $chosen);
