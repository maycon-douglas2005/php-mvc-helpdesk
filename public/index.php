<?php

declare(strict_types=1);

use Core\Env;
use Core\HttpException;
use Core\Request;
use Core\Response;
use Core\Router;

error_reporting(E_ALL);
ini_set('display_errors', '0');
header_remove('X-Powered-By');

require dirname(__DIR__) . '/vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE') ?: 'UTC');

set_exception_handler(static function (Throwable $e): never {
    if ($e instanceof HttpException) {
        Response::error(
            $e->getMessage(),
            $e->statusCode(),
            $e->details(),
            $e->headers()
        );
    }

    error_log((string) $e);

    $debug = Env::getBool('APP_DEBUG', false);
    $details = $debug ? [
        'exception' => $e::class,
        'message' => $e->getMessage(),
    ] : [];

    Response::error('Internal Server Error', 500, $details);
});

try {
    $request = Request::fromGlobals();
} catch (JsonException | InvalidArgumentException $e) {
    Response::error('JSON inválido na requisição.', 400, [
        'reason' => $e->getMessage(),
    ]);
}

$router = new Router();

$router->get('/api/v1/health', static function (): void {
    Response::json([
        'status' => 'ok',
        'service' => Env::get('APP_NAME', 'php-mvc-helpdesk'),
        'env' => Env::get('APP_ENV', 'local'),
        'timestamp' => gmdate('c'),
    ]);
});

$router->dispatch($request);
