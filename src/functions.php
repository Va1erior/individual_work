<?php
declare(strict_types=1);

/**
 * Добавляет запчасть через репозиторий.
 * @param array<string,mixed> $data Проверенные поля детали.
 * @return int ID новой записи.
 */
function createRecord(array $data): int { return repository()->create($data); }

/**
 * Получает записи каталога.
 * @param array<string,mixed> $filters Фильтры поиска и сортировки.
 * @return list<array<string,mixed>> Записи.
 */
function getAllRecords(array $filters = []): array { return repository()->all($filters); }

/**
 * Находит запчасть для редактирования.
 * @param int $id ID записи.
 * @return array<string,mixed>|null Запись или null.
 */
function getRecordById(int $id): ?array { return repository()->find($id); }

/**
 * Сохраняет изменения запчасти.
 * @param int $id ID записи.
 * @param array<string,mixed> $data Проверенные поля.
 * @return bool Обновлена ли запись.
 */
function updateRecord(int $id, array $data): bool { return repository()->update($id, $data); }

/**
 * Удаляет запчасть.
 * @param int $id ID записи.
 * @return bool Удалена ли запись.
 */
function deleteRecord(int $id): bool { return repository()->delete($id); }
