<?php

declare(strict_types=1);

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/http.php';
require __DIR__ . '/../src/catalog.php';
require __DIR__ . '/../src/bookings.php';

header('Content-Type: application/json; charset=utf-8');
// Фронтенд працює на іншому порту (Vite), тому дозволяємо крос-доменні запити
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    if ($method === 'GET' && $path === '/api/services') {
        sendJson(getServices($_GET['category'] ?? null));
    }

    if ($method === 'GET' && $path === '/api/categories') {
        sendJson(getCategories());
    }

    if ($method === 'GET' && $path === '/api/bookings') {
        sendJson(getBookings());
    }

    if ($method === 'POST' && $path === '/api/bookings') {
        sendJson(createBooking(readJsonBody()), 201);
    }

    if ($path === '' || $path === '/api') {
        sendJson([
            'name' => 'Хвостик API',
            'endpoints' => [
                'GET /api/services?category=Стрижка',
                'GET /api/categories',
                'GET /api/bookings',
                'POST /api/bookings',
            ],
        ]);
    }

    sendJson(['error' => 'Маршрут не знайдено'], 404);
} catch (ValidationError $error) {
    sendJson(['error' => $error->getMessage(), 'fields' => $error->fields], 422);
} catch (Throwable $error) {
    error_log((string) $error);
    sendJson(['error' => 'Внутрішня помилка сервера'], 500);
}
