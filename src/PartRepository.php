<?php
declare(strict_types=1);

/** Отвечает за CRUD-запросы к таблице запчастей. */
final class PartRepository
{
    /**
     * Принимает подключение для выполнения SQL-запросов.
     * @param PDO $pdo Подключение к базе данных.
     * @return void
     */
    public function __construct(private PDO $pdo) {}

    /**
     * Возвращает список категорий для формы и фильтров.
     * @return list<array<string,mixed>> Категории в порядке sort_order.
     */
    public function categories(): array
    {
        return $this->pdo->query('SELECT id, code, name, icon FROM categories ORDER BY sort_order, name')->fetchAll();
    }

    /**
     * Добавляет запчасть в таблицу.
     * @param array<string,mixed> $data Проверенные поля.
     * @return int ID созданной записи.
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO parts (name, brand, category_id, car_model, year, price, quantity, condition, production_date, description)
                VALUES (:name, :brand, (SELECT id FROM categories WHERE code = :category), :car_model, :year, :price, :quantity, :condition, :production_date, :description)
                RETURNING id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->params($data));
        return (int)$stmt->fetchColumn();
    }

    /**
     * Возвращает список с поиском, фильтрами и сортировкой.
     * @param array<string,mixed> $filters Параметры q, car_model, category, year, sort, order.
     * @return list<array<string,mixed>> Список запчастей.
     */
    public function all(array $filters = []): array
    {
        $sql = 'SELECT p.id, p.name, p.brand, c.code AS category, c.name AS category_name,
                       p.car_model, p.year, p.price, p.quantity, p.condition,
                       p.production_date, p.description, p.created_at
                FROM parts p JOIN categories c ON c.id = p.category_id';
        $where = [];
        $params = [];
        foreach (['q','car_model'] as $key) {
            $term = trim((string)($filters[$key] ?? ''));
            if ($term !== '') {
                $wildcard = '%' . str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], $term) . '%';
                $placeholder = ':' . $key;
                if ($key === 'q') {
                    $where[] = '(p.name ILIKE :q_name OR p.brand ILIKE :q_brand OR p.description ILIKE :q_description)';
                } else {
                    $where[] = "p.car_model ILIKE $placeholder";
                }
                if ($key === 'q') {
                    $params['q_name'] = $wildcard;
                    $params['q_brand'] = $wildcard;
                    $params['q_description'] = $wildcard;
                } else {
                    $params[$key] = $wildcard;
                }
            }
        }
        if (($filters['category'] ?? '') !== '') {
            $where[] = 'c.code = :category';
            $params['category'] = (string)$filters['category'];
        }
        if (($filters['year'] ?? '') !== '' && filter_var((string)$filters['year'], FILTER_VALIDATE_INT) !== false) {
            $where[] = 'p.year = :year';
            $params['year'] = (int)$filters['year'];
        }
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $allowed = ['name'=>'p.name','brand'=>'p.brand','category'=>'c.code','price'=>'p.price','created_at'=>'p.created_at'];
        $sort = (string)($filters['sort'] ?? 'created_at');
        $column = $allowed[$sort] ?? 'p.created_at';
        $order = strtolower((string)($filters['order'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $column $order, p.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Возвращает запчасть по идентификатору.
     * @param int $id ID запчасти.
     * @return array<string,mixed>|null Запись либо null.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT p.id, p.name, p.brand, c.code AS category, p.car_model,
                       p.year, p.price, p.quantity, p.condition, p.production_date, p.description, p.created_at
                       FROM parts p JOIN categories c ON c.id = p.category_id WHERE p.id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $item = $stmt->fetch();
        return $item === false ? null : $item;
    }

    /**
     * Обновляет существующую запчасть.
     * @param int $id ID запчасти.
     * @param array<string,mixed> $data Проверенные поля.
     * @return bool Обновлена ли запись.
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE parts SET name = :name, brand = :brand,
                category_id = (SELECT id FROM categories WHERE code = :category),
                car_model = :car_model, year = :year, price = :price, quantity = :quantity,
                condition = :condition, production_date = :production_date,
                description = :description, updated_at = CURRENT_TIMESTAMP WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $params = $this->params($data);
        $params['id'] = $id;
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    /**
     * Удаляет запчасть по идентификатору.
     * @param int $id ID запчасти.
     * @return bool Удалена ли запись.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM parts WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Подготавливает параметры SQL-запросов.
     * @param array<string,mixed> $data Проверенные данные.
     * @return array<string,mixed> Значения параметров.
     */
    private function params(array $data): array
    {
        return array_intersect_key($data, array_flip([
            'name','brand','category','car_model','year','price','quantity','condition','production_date','description'
        ]));
    }
}
