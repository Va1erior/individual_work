<?php
declare(strict_types=1);

/** Модель запчасти с данными, полученными после проверки формы. */
final class Part
{
    /**
     * Создаёт модель на основе проверенных полей формы.
     * @param array<string,mixed> $data Нормализованные поля запчасти.
     * @return void
     */
    public function __construct(public readonly array $data) {}

    /**
     * Возвращает значения модели для сохранения.
     * @return array<string,mixed> Поля детали.
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
