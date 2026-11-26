<?php
declare(strict_types=1);

require __DIR__ . '/../src/setup.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if ($argc !== 3) {
    fwrite(STDERR, "Запуск: php scripts/create-admin.php email \"Имя администратора\"\n");
    exit(1);
}
fwrite(STDOUT, "Пароль администратора: ");
$terminalMode = stream_isatty(STDIN) && PHP_OS_FAMILY !== 'Windows' && function_exists('shell_exec')
    ? trim((string)shell_exec('stty -g 2>/dev/null'))
    : '';
if ($terminalMode !== '') {
    shell_exec('stty -echo');
}
try {
    $password = rtrim((string)fgets(STDIN), "\r\n");
} finally {
    if ($terminalMode !== '') {
        shell_exec('stty ' . escapeshellarg($terminalMode));
        fwrite(STDOUT, "\n");
    }
}
$data = validateAccount(['email' => $argv[1], 'name' => $argv[2], 'password' => $password]);
if ($data['errors'] !== []) {
    fwrite(STDERR, implode("\n", $data['errors']) . "\n");
    exit(1);
}
try {
    if (!users()->create($data['name'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT), 'admin')) {
        fwrite(STDERR, "Этот адрес уже используется. Укажите свободный email.\n");
        exit(1);
    }
} catch (PDOException $error) {
    fwrite(STDERR, "Ошибка PostgreSQL (" . $error->getCode() . "). Проверьте настройки и выполнение database/users.sql.\n");
    exit(1);
}
fwrite(STDOUT, "Администратор создан.\n");
