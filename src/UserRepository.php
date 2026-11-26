<?php
declare(strict_types=1);

/** Читает профили и записывает учётные записи в PostgreSQL. */
final class UserRepository
{
    /**
     * @param PDO $pdo Подключение для запросов к таблице users.
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Возвращает данные, необходимые для проверки входа.
     * @param string $email Нормализованный адрес.
     * @return array{id:int,password_hash:string}|null Учётные данные или null.
     */
    public function credentials(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, password_hash FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();
        return $user === false ? null : $user;
    }

    /**
     * Возвращает профиль и актуальную роль без хеша пароля.
     * @param int $id Идентификатор пользователя.
     * @return array{id:int,name:string,email:string,role:string}|null Профиль или null.
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, name, email, role FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user === false ? null : $user;
    }

    /**
     * Сохраняет проверенный профиль и хеш пароля. Уникальность email гарантирует БД.
     * @param string $name Имя пользователя.
     * @param string $email Нормализованный адрес.
     * @param string $passwordHash Хеш пароля.
     * @param string $role Роль, определённая контроллером.
     * @return bool true, если запись добавлена, false, если адрес уже занят.
     */
    public function create(string $name, string $email, string $passwordHash, string $role): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)
             ON CONFLICT (email) DO NOTHING'
        );
        $statement->execute(['name' => $name, 'email' => $email, 'hash' => $passwordHash, 'role' => $role]);
        return $statement->rowCount() === 1;
    }
}
