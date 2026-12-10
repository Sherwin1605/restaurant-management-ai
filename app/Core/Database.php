<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

/**
 * Small PDO wrapper around the shared PostgreSQL 16/17 schema.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = Env::get('DB_HOST', '127.0.0.1') ?? '127.0.0.1';
                $port = Env::get('DB_PORT', '5432') ?? '5432';
                $name = Env::get('DB_NAME', 'restaurant_management_ai') ?? 'restaurant_management_ai';
                $user = Env::get('DB_USER', 'demo') ?? 'demo';
                $pass = Env::get('DB_PASS', 'demo1234') ?? 'demo1234';

                $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $name);
                $sslmode = Env::get('DB_SSLMODE');
                if ($sslmode !== null && $sslmode !== '') {
                    $dsn .= ';sslmode=' . $sslmode;
                }

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            if (Env::getBool('APP_DEBUG', true)) {
                http_response_code(500);
                header('Content-Type: text/plain; charset=utf-8');
                echo 'Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
                exit;
            }
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Service temporarily unavailable.';
            exit;
        }

        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        // The codebase uses %s placeholders for readability; PDO needs ?.
        $sql = str_replace('%s', '?', $sql);
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchValue(string $sql, array $params = [], mixed $default = null): mixed
    {
        $stmt = self::query($sql, $params);
        $value = $stmt->fetchColumn();
        return $value === false ? $default : $value;
    }

    public static function execute(string $sql, array $params = []): int
    {
        return self::query($sql, $params)->rowCount();
    }

    public static function lastId(): string
    {
        return (string) self::pdo()->lastInsertId();
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
