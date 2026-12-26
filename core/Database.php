<?php

declare(strict_types=1);

namespace Core;

use PDO;
use RuntimeException;
use Throwable;

final class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private string $host,
        private int $port,
        private string $database,
        private string $username,
        private string $password,
        private string $sslMode = 'prefer',
    ) {}

    public static function fromEnv(): self
    {
        $host = trim((string) Env::get('DB_HOST', ''));
        $port = (int) (Env::get('DB_PORT', '5432') ?? '5432');
        $database = trim((string) Env::get('DB_DATABASE', ''));
        $username = trim((string) Env::get('DB_USERNAME', ''));
        $password = (string) (Env::get('DB_PASSWORD', '') ?? '');
        $sslMode = trim((string) (Env::get('DB_SSLMODE', 'prefer') ?? 'prefer'));

        if ($host === '' || $database === '' || $username === '') {
            throw new RuntimeException('Variáveis de banco obrigatórias não configuradas (DB_HOST, DB_DATABASE, DB_USERNAME).');
        }

        return new self($host, $port, $database, $username, $password, $sslMode);
    }

    public function pdo(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
            $this->host,
            $this->port,
            $this->database,
            $this->sslMode
        );

        $this->pdo = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $this->pdo->exec("SET TIME ZONE 'UTC'");

        return $this->pdo;
    }

    /**
     * @template T
     * @param callable(PDO): T $callback
     * @return T
     */
    public function transaction(callable $callback): mixed
    {
        $pdo = $this->pdo();

        if ($pdo->inTransaction()) {
            return $callback($pdo);
        }

        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);
            $pdo->commit();

            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
