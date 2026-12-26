<?php

declare(strict_types=1);

namespace Core;

final class Response
{
    /**
     * @param array<string, string> $headers
     */
    public static function json(mixed $data, int $status = 200, array $headers = []): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        foreach ($headers as $name => $value) {
            header("{$name}: {$value}");
        }

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        exit;
    }

    /**
     * @param array<string, mixed> $details
     * @param array<string, string> $headers
     */
    public static function error(
        string $message,
        int $status,
        array $details = [],
        array $headers = [],
    ): never {
        $payload = ['error' => $message];
        if ($details !== []) {
            $payload['details'] = $details;
        }

        self::json($payload, $status, $headers);
    }
}
