<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Chisinau');
session_start([
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
require_once __DIR__ . '/src/setup.php';
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/Part.php';
require_once __DIR__ . '/src/PartRepository.php';
require_once __DIR__ . '/src/PartValidator.php';
require_once __DIR__ . '/src/View.php';
require_once __DIR__ . '/src/functions.php';
require_once __DIR__ . '/src/handler.php';

/** @return PartRepository Репозиторий с PDO. */
function repository(): PartRepository
{
    static $repository = null;
    if ($repository === null) {
        $repository = new PartRepository(connection());
    }
    return $repository;
}

/** @return View Отображение страниц. */
function view(): View { return new View(__DIR__); }

/**
 * Экранирует значение для вывода в HTML.
 * @param mixed $value Исходное значение.
 * @return string Строка с HTML-сущностями.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** @return string Защитный токен текущей сессии. */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}

/**
 * Сравнивает токен формы с токеном сессии.
 * @param mixed $token Токен из POST.
 * @return bool Совпадают ли токены.
 */
function csrf_valid(mixed $token): bool
{
    return is_string($token) && hash_equals(csrf_token(), $token);
}

/** @return string Текущий движок шаблонов. */
function engine(): string
{
    $choice = $_GET['view'] ?? $_POST['view'] ?? $_SESSION['view'] ?? 'native';
    $engine = $choice === 'twig' ? 'twig' : 'native';
    $_SESSION['view'] = $engine;
    return $engine;
}

/**
 * Ссылка с выбранной системой шаблонов.
 * @param string $page Имя php-файла.
 * @param array<string,mixed> $params GET-параметры.
 * @return string Готовая ссылка.
 */
function app_url(string $page, array $params = []): string
{
    return $page . '?' . http_build_query(array_merge($params, ['view' => engine()]));
}

/**
 * Передаёт сообщение между запросами (PRG).
 * @param string $type success/error.
 * @param string $message Сообщение.
 * @return void
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** @return array{type:string,message:string}|null Сообщение, если есть. */
function flash_take(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

/**
 * Перенаправляет браузер с кодом 303.
 * @param string $url Внутренний адрес перехода.
 * @return never Завершает текущий запрос.
 */
function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}
