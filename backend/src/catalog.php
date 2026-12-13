<?php

declare(strict_types=1);

/** Каталог послуг у тому ж форматі, який очікує фронтенд. */
function getServices(?string $category = null): array
{
    $sql = 'SELECT s.id, s.name, c.name AS category, s.price, s.duration, s.pet,
                   s.badge, s.image, s.description
            FROM services s
            JOIN categories c ON c.id = s.category_id';
    $params = [];

    if ($category !== null && $category !== '') {
        $sql .= ' WHERE c.name = :category';
        $params['category'] = $category;
    }

    $sql .= ' ORDER BY s.sort_order, s.id';

    $statement = db()->prepare($sql);
    $statement->execute($params);

    return array_map(static fn (array $row): array => [
        ...$row,
        'id' => (int) $row['id'],
        'price' => (int) $row['price'],
        'duration' => (int) $row['duration'],
    ], $statement->fetchAll());
}

function getCategories(): array
{
    $rows = db()->query(
        'SELECT c.id, c.name, COUNT(s.id) AS count
         FROM categories c
         LEFT JOIN services s ON s.category_id = c.id
         GROUP BY c.id
         ORDER BY c.sort_order, c.id'
    )->fetchAll();

    return array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'count' => (int) $row['count'],
    ], $rows);
}
