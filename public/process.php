<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(app_url('create.php')); }
$chosen = engine();
$result = handlePartForm($_POST);
if ($result['success']) {
    flash_set('success', 'Автозапчасть успешно добавлена в базу данных.');
    redirect(app_url('admin.php'));
}
$_SESSION['form_errors'] = $result['errors'];
$_SESSION['old'] = $result['data'];
redirect(app_url('create.php') . '#add-part');
