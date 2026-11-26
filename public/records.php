<?php
declare(strict_types=1);
require_once __DIR__ . '/../bootstrap.php';

$adminPage = $adminPage ?? false;
$catalogPage = $adminPage ? 'admin.php' : 'records.php';
$categories = repository()->categories();
$search = (new PartValidator())->validateSearch($_GET, array_column($categories, 'code'));
view()->render('list', [
    'title' => $adminPage ? 'Панель администратора — AutoDrive' : 'Каталог автозапчастей — AutoDrive',
    'parts' => $search['errors'] === [] ? getAllRecords($search['filters']) : [],
    'filters' => $search['filters'],
    'errors' => $search['errors'],
    'categories' => $categories,
    'adminPage' => $adminPage,
    'catalogPage' => $catalogPage,
    'currentYear' => (int)date('Y'),
], engine());
