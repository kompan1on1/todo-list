<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

$pdo = get_tasks_pdo();

$query = "CREATE TABLE IF NOT EXISTS tasks (
    id SMALLINT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    done TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id)
)";

$pdo->exec($query);
