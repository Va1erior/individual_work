<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';

requireAdmin();
$part = $_SESSION['old'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['old'], $_SESSION['form_errors']);

view()->render('edit', [
    'title' => 'Добавление запчасти — AutoDrive',
    'part' => $part,
    'errors' => $errors,
    'categories' => repository()->categories(),
    'isEdit' => false,
    'formAction' => 'process.php',
    'submitLabel' => 'Сохранить запчасть',
    'currentYear' => (int)date('Y'),
], engine());
