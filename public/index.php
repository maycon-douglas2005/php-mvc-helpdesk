<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

date_default_timezone_set('UTC');

header('Content-Type: application/json; charset=utf-8');

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rtrim($rawPath, '/') ?: '/';

if ($method === 'GET' && $path === '/api/v1/health') {
    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'service' => 'php-mvc-helpdesk',
        'timestamp' => gmdate('c'),
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

http_response_code(404);
echo json_encode([
    'error' => 'Not Found',
], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
