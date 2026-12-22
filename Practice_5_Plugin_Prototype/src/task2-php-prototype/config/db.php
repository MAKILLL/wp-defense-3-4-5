<?php
declare(strict_types=1);

/**
 * Создает и возвращает PDO-подключение к локальной базе данных MySQL.
 * При ошибке не выводит служебные сведения (пароли, SQL, stack trace).
 */
function getDbConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = '127.0.0.1';
    $port = '10005';
    $db   = 'practice5_plugin';
    $user = 'root';
    $pass = 'root';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log('[CS2 Bind Generator DB Error] ' . $e->getMessage());
        throw new RuntimeException('Временная ошибка подключения к базе данных.');
    }
}
