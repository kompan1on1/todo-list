<?php

declare(strict_types=1);

/**
 * Конфигурация подключений к базе данных publications.
 */
function get_db_config(string $connection): array
{
    $configs = [
        'users' => [
            'host' => 'localhost',
            'dbname' => 'publications',
            'user' => 'root',
            'pass' => 'root',
            'charset' => 'utf8mb4',
        ],
        'tasks' => [
            'host' => 'localhost',
            'dbname' => 'publications',
            'user' => 'root',
            'pass' => 'root',
            'charset' => 'utf8mb4',
        ],
    ];

    if (!isset($configs[$connection])) {
        throw new InvalidArgumentException("Неизвестная конфигурация БД: {$connection}");
    }

    return $configs[$connection];
}

function get_pdo(string $connection = 'users'): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $config = get_db_config($connection);
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['dbname'],
        $config['charset']
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $config['user'], $config['pass'], $options);

    return $pdo;
}

function get_users_pdo(): PDO
{
    return get_pdo('users');
}

function get_tasks_pdo(): PDO
{
    return get_pdo('tasks');
}