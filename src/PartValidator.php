<?php
declare(strict_types=1);

/** Проверяет данные формы создания и редактирования запчастей. */
final class PartValidator
{
    /**
     * Проверяет и нормализует поля формы.
     * @param array<string,mixed> $data Полученные данные.
     * @param list<string> $categoryCodes Разрешённые коды категорий из БД.
     * @return array{data:array<string,mixed>,errors:list<string>} Данные и ошибки.
     */
    public function validate(array $data, array $categoryCodes): array
    {
        $fields = ['name','brand','category','car_model','year','price','quantity','condition','production_date','description'];
        $clean = [];
        foreach ($fields as $field) {
            $value = $data[$field] ?? '';
            $clean[$field] = is_scalar($value) ? inputText((string)$value) : '';
        }

        $errors = [];
        foreach ($clean as $field => $value) {
            if (str_contains($value, "\0") || preg_match('//u', $value) !== 1) {
                $clean[$field] = '';
                $errors[] = 'В одном из полей обнаружены недопустимые символы.';
            }
        }
        $errors = array_values(array_unique($errors));
        if ($this->length($clean['name']) < 2 || $this->length($clean['name']) > 100) {
            $errors[] = 'Название должно содержать от 2 до 100 символов.';
        }
        if ($clean['brand'] === '' || $this->length($clean['brand']) > 80) {
            $errors[] = 'Укажите производителя (не более 80 символов).';
        }
        if (!in_array($clean['category'], $categoryCodes, true)) {
            $errors[] = 'Выберите категорию из списка.';
        }
        if ($clean['car_model'] === '' || $this->length($clean['car_model']) > 100) {
            $errors[] = 'Укажите марку и модель автомобиля (до 100 символов).';
        }
        $year = filter_var($clean['year'], FILTER_VALIDATE_INT);
        if ($year === false || $year < 1950 || $year > (int)date('Y') + 1) {
            $errors[] = 'Укажите корректный год выпуска автомобиля.';
        }
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/D', $clean['price']) || (float)$clean['price'] <= 0 || (float)$clean['price'] > 1000000) {
            $errors[] = 'Укажите цену от 0,01 до 1 000 000 MDL с точностью до двух знаков.';
        }
        $quantity = filter_var($clean['quantity'], FILTER_VALIDATE_INT);
        if ($quantity === false || $quantity < 0 || $quantity > 100000) {
            $errors[] = 'Количество должно быть целым числом от 0 до 100 000.';
        }
        if (!in_array($clean['condition'], ['New','Used'], true)) {
            $errors[] = 'Выберите состояние детали.';
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $clean['production_date']);
        if ($date === false || $date->format('Y') === '0000' || $date->format('Y-m-d') !== $clean['production_date'] || $date > new DateTimeImmutable('today')) {
            $errors[] = 'Укажите корректную дату производства, не позднее сегодняшнего дня.';
        }
        if ($this->length($clean['description']) < 5 || $this->length($clean['description']) > 1000) {
            $errors[] = 'Описание должно содержать от 5 до 1000 символов.';
        }
        if ($errors === []) {
            $clean['year'] = $year;
            $clean['quantity'] = $quantity;
        }
        return ['data' => $clean, 'errors' => $errors];
    }

    /**
     * Проверяет параметры поиска и приводит сортировку к разрешённым значениям.
     * @param array<string,mixed> $input Параметры GET.
     * @param list<string> $categoryCodes Коды категорий из БД.
     * @return array{filters:array<string,string>,errors:list<string>} Параметры и ошибки.
     */
    public function validateSearch(array $input, array $categoryCodes): array
    {
        $filters = [];
        $errors = [];
        foreach (['q', 'car_model', 'category', 'year', 'sort', 'order'] as $field) {
            $value = $input[$field] ?? '';
            $filters[$field] = inputText($value);
            if (!is_string($value) || !preg_match('/\A[^\p{Cc}]{0,100}\z/u', $filters[$field])) {
                $filters[$field] = '';
                $errors[] = 'Используйте обычный текст длиной до 100 символов.';
            }
        }
        if ($filters['category'] !== '' && !in_array($filters['category'], $categoryCodes, true)) {
            $errors[] = 'Выберите категорию из списка.';
        }
        if ($filters['year'] !== '' && filter_var($filters['year'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1950, 'max_range' => (int)date('Y') + 1],
        ]) === false) {
            $errors[] = 'Укажите год выпуска от 1950 до ' . ((int)date('Y') + 1) . '.';
        }
        if (!in_array($filters['sort'], ['name', 'brand', 'category', 'price', 'created_at'], true)) {
            $filters['sort'] = 'created_at';
        }
        $filters['order'] = $filters['order'] === 'asc' ? 'asc' : 'desc';
        return ['filters' => $filters, 'errors' => array_values(array_unique($errors))];
    }

    /**
     * Считает символы UTF-8, включая кириллицу.
     * @param string $value Исходная строка.
     * @return int Длина строки в символах.
     */
    private function length(string $value): int
    {
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }
        if (function_exists('iconv_strlen')) {
            $size = iconv_strlen($value, 'UTF-8');
            if ($size !== false) { return $size; }
        }
        return strlen($value);
    }
}
