<?php

declare(strict_types=1);

// Перестворює базу з нуля: php backend/init.php
require __DIR__ . '/src/db.php';

if (file_exists(DATABASE_FILE)) {
    unlink(DATABASE_FILE);
}

$pdo = db();

$services = $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn();
$categories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

echo "Базу створено: {$categories} категорій, {$services} послуг" . PHP_EOL;
