<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/task_repository.php';

$user_id = Auth::require_auth('login.php');

$error = '';
$task_added = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = (string) ($_POST['title'] ?? '');
    $description = (string) ($_POST['task'] ?? '');

    if (empty($title) || empty($description)) {
        $error = 'Заполните все поля';
    } else {
        $task_repository = new TaskRepository(get_tasks_pdo());
        $task_repository->create($user_id, $title, $description);
        $task_added = true;
    }
}
