<?php
declare(strict_types=1);

/**
 * Создаёт или изменяет запись после серверной проверки формы.
 * @param array<string,mixed> $post Содержимое POST.
 * @param int|null $id ID для обновления или null для создания.
 * @return array{success:bool,id:int|null,errors:list<string>,data:array<string,mixed>} Результат.
 */
function handlePartForm(array $post, ?int $id = null): array
{
    if (!csrf_valid($post['csrf'] ?? null)) {
        return ['success' => false, 'id' => $id, 'errors' => ['Ошибка CSRF: обновите страницу и попробуйте ещё раз.'], 'data' => []];
    }
    $codes = array_column(repository()->categories(), 'code');
    $check = (new PartValidator())->validate($post, $codes);
    if ($check['errors'] !== []) {
        return ['success' => false, 'id' => $id, 'errors' => $check['errors'], 'data' => $check['data']];
    }
    $part = (new Part($check['data']))->toArray();
    if ($id === null) {
        $newId = createRecord($part);
        return ['success' => true, 'id' => $newId, 'errors' => [], 'data' => $part];
    }
    $success = updateRecord($id, $part);
    return ['success' => $success, 'id' => $id, 'errors' => $success ? [] : ['Запись не найдена.'], 'data' => $part];
}

/**
 * Удаляет запись по POST после проверки CSRF.
 * @param array<string,mixed> $post POST-данные.
 * @return bool Успешность удаления.
 */
function handleDelete(array $post): bool
{
    if (!csrf_valid($post['csrf'] ?? null)) {
        return false;
    }
    $id = filter_var($post['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    return $id !== false && deleteRecord($id);
}
