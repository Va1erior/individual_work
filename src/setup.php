<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/UserRepository.php';
require_once __DIR__ . '/account.php';

/**
 * Открывает единственное соединение PostgreSQL на выполнение PHP-скрипта.
 * @return PDO Открытое подключение.
 */
function connection(): PDO
{
    static $pdo = null;
    return $pdo ??= (new Database(require dirname(__DIR__) . '/config.php'))->getConnection();
}

/**
 * Возвращает репозиторий пользователей на общем подключении.
 * @return UserRepository Репозиторий таблицы users.
 */
function users(): UserRepository
{
    static $repository = null;
    return $repository ??= new UserRepository(connection());
}
