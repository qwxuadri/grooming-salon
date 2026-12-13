<?php

declare(strict_types=1);

final class ValidationError extends RuntimeException
{
    /** @param array<string, string> $fields */
    public function __construct(string $message, public readonly array $fields = [])
    {
        parent::__construct($message);
    }
}

function sendJson(mixed $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

/** @return array<string, mixed> */
function readJsonBody(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($data)) {
        throw new ValidationError('Тіло запиту має бути JSON-об’єктом');
    }
    return $data;
}
