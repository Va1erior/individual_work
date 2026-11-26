<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
requireAdmin();
$chosen = engine();
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
if ($id === false) {
    http_response_code(400);
    echo 'Неверный ID записи. <a href="admin.php">Вернуться к списку</a>';
    exit;
}
$existing = getRecordById($id);
if ($existing === null) {
    http_response_code(404);
    echo 'Запчасть не найдена. <a href="admin.php">Вернуться к списку</a>';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handlePartForm($_POST, $id);
    if ($result['success']) {
        flash_set('success', 'Данные запчасти обновлены.');
        redirect(app_url('admin.php'));
    }
    $_SESSION['edit_form'][$id] = $result;
    redirect(app_url('edit.php', ['id' => $id]));
}
$part = $_SESSION['edit_form'][$id]['data'] ?? $existing;
$errors = $_SESSION['edit_form'][$id]['errors'] ?? [];
unset($_SESSION['edit_form'][$id]);
view()->render('edit', [
    'title' => 'Редактирование детали — AutoDrive',
    'part' => $part,
    'errors' => $errors,
    'categories' => repository()->categories(),
    'isEdit' => true,
    'formAction' => app_url('edit.php', ['id' => $id]),
    'submitLabel' => 'СОХРАНИТЬ ИЗМЕНЕНИЯ',
    'currentYear' => (int)date('Y'),
], $chosen);
