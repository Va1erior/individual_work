<?php
declare(strict_types=1);

/**
 * Загружает профиль текущей сессии один раз за запрос.
 * @return array{id:int,name:string,email:string,role:string}|null Профиль или null для гостя.
 */
function currentUser(): ?array
{
    static $loaded = false;
    static $user = null;
    if (!$loaded) {
        $loaded = true;
        if (isset($_SESSION['user_id'])) {
            $user = users()->find((int)$_SESSION['user_id']);
        }
    }
    return $user;
}

/**
 * Пропускает пользователя с активной сессией или отправляет гостя на страницу входа.
 * @return array{id:int,name:string,email:string,role:string} Профиль пользователя.
 */
function requireLogin(): array
{
    $user = currentUser();
    if ($user === null) {
        flash_set('error', 'Войдите, чтобы открыть этот раздел.');
        redirect(app_url('auth.php'));
    }
    return $user;
}

/**
 * Проверяет роль на сервере перед доступом к административной странице или операции.
 * @return void
 */
function requireAdmin(): void
{
    if (requireLogin()['role'] !== 'admin') {
        http_response_code(403);
        view()->render('denied', ['title' => 'Доступ запрещён — AutoDrive'], engine());
        exit;
    }
}

/**
 * Меняет идентификатор сессии и привязывает её к пользователю.
 * @param int $id Идентификатор пользователя из базы данных.
 * @return void
 */
function signIn(int $id): void
{
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $id, 'view' => engine()];
}

/**
 * Очищает авторизацию и заменяет старый идентификатор сессии.
 * @return void
 */
function signOut(): void
{
    $view = engine();
    $_SESSION = ['view' => $view];
    session_regenerate_id(true);
}
