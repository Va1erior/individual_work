<?php
declare(strict_types=1);

/**
 * Проверяет данные регистрации и создания администратора.
 * @param array<string,mixed> $input Поля формы или начальной настройки.
 * @return array{name:string,email:string,password:string,errors:list<string>} Данные и сообщения проверки.
 */
function validateAccount(array $input): array
{
    $name = inputText($input['name'] ?? null);
    $email = strtolower(inputText($input['email'] ?? null));
    $password = is_string($input['password'] ?? null) ? $input['password'] : '';
    $errors = [];

    if (!preg_match('/\A[^\p{C}]{2,80}\z/u', $name)) {
        $errors[] = 'Имя должно содержать от 2 до 80 символов без управляющих знаков.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный адрес электронной почты.';
    }
    if (!validPassword($password)) {
        $errors[] = 'Введите пароль от 8 символов и не длиннее 72 байт.';
    }
    return ['name' => $name, 'email' => $email, 'password' => $password, 'errors' => $errors];
}

/**
 * Читает текстовое поле и убирает окружающие пробелы.
 * @param mixed $value Входное значение формы.
 * @return string Строка или пустое значение.
 */
function inputText(mixed $value): string
{
    return is_string($value) ? trim($value, " \t\n\r\x0B") : '';
}

/**
 * Проверяет пароль на допустимую длину и символы для password_hash.
 * @param string $password Исходный пароль без нормализации.
 * @return bool Допустим ли пароль.
 */
function validPassword(string $password): bool
{
    return strlen($password) <= 72 && preg_match('/\A[^\p{Cc}]{8,}\z/u', $password) === 1;
}
