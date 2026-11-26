<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Для удаления используйте POST-форму.');
}
engine();
if (handleDelete($_POST)) {
    flash_set('success', 'Запчасть удалена из базы данных.');
} else {
    flash_set('error', 'Не удалось удалить: запись уже удалена или сессия формы истекла.');
}
redirect(app_url('admin.php'));
