<?php

declare(strict_types=1);

const DATABASE_DIR = __DIR__ . '/../database';
const DATABASE_FILE = DATABASE_DIR . '/hvostyk.sqlite';

/**
 * Одне з'єднання з SQLite на весь запит.
 * Якщо файлу бази ще немає — створюємо таблиці й заповнюємо їх з seed.sql.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $isNew = !file_exists(DATABASE_FILE);

    $pdo = new PDO('sqlite:' . DATABASE_FILE, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($isNew) {
        createDatabase($pdo);
    }

    return $pdo;
}

function createDatabase(PDO $pdo): void
{
    $pdo->exec(file_get_contents(DATABASE_DIR . '/schema.sql'));
    $pdo->exec(file_get_contents(DATABASE_DIR . '/seed.sql'));
}
