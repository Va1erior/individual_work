<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';

$mode = $_GET['mode'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'];
if ($mode === 'logout') {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Для выхода используйте кнопку в меню.');
    }
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Сессия формы истекла. Обновите страницу.');
    }
    signOut();
    flash_set('success', 'Вы вышли из аккаунта.');
    redirect(app_url('index.php'));
}

$titles = [
    'login' => 'Вход в AutoDrive',
    'register' => 'Регистрация',
    'admin' => 'Создать администратора',
];
if (!is_string($mode) || !isset($titles[$mode])) {
    http_response_code(404);
    exit('Страница не найдена.');
}

if ($mode === 'admin') {
    requireAdmin();
} elseif (currentUser() !== null) {
    redirect(app_url('account.php'));
}

$name = $email = '';
$errors = [];
if ($method === 'POST') {
    $name = inputText($_POST['name'] ?? null);
    $email = strtolower(inputText($_POST['email'] ?? null));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $errors[] = 'Сессия формы истекла. Отправьте форму снова.';
    } elseif ($mode === 'login') {
        $valid = strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) && validPassword($password);
        $credentials = $valid ? users()->credentials($email) : null;
        // Хеш-заглушка выравнивает стоимость проверки для неизвестного email.
        $hash = $credentials['password_hash'] ?? '$2y$12$C6UzMDM.H6dfI/f/IKcEe.7AM5wMLv9yl45iIuC9ZfBtLpoZFRa9a';
        if ($valid && password_verify($password, $hash) && $credentials !== null) {
            signIn((int)$credentials['id']);
            redirect(app_url('account.php'));
        }
        $errors[] = 'Неверный email или пароль.';
    } else {
        $data = validateAccount($_POST);
        $errors = $data['errors'];
        if ($errors === []) {
            $role = $mode === 'admin' ? 'admin' : 'user';
            if (users()->create($data['name'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT), $role)) {
                flash_set('success', $role === 'admin' ? 'Учётная запись администратора создана.' : 'Аккаунт создан. Теперь войдите.');
                redirect(app_url($role === 'admin' ? 'admin.php' : 'auth.php'));
            }
            $errors[] = 'Этот email уже используется.';
        }
    }
}
view()->render('auth', [
    'title' => $titles[$mode],
    'mode' => $mode,
    'name' => $name,
    'email' => $email,
    'errors' => $errors,
    'formAction' => app_url('auth.php', ['mode' => $mode]),
], engine());
