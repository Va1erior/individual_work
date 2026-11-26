<?php
declare(strict_types=1);

/** Отвечает исключительно за подключение к PostgreSQL через PDO. */
final class Database
{
    private PDO $connection;

    /**
     * Подключает PDO с обработкой ошибок через исключения.
     * @param array<string,string> $config Параметры базы данных.
     * @return void
     */
    public function __construct(array $config)
    {
        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s',
            $config['host'], $config['port'], $config['dbname']);
        $this->connection = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    /**
     * Возвращает открытое подключение PDO.
     * @return PDO Подключение к PostgreSQL.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
