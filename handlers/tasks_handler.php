<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/task_repository.php';

$user_id = Auth::require_auth('login.php');
$username = (string) ($_SESSION['username'] ?? '');
$edit_id = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

$task_repository = new TaskRepository(get_tasks_pdo());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['logout'])) {
        Auth::logout_user('login.php');
    }

    if (isset($_POST['page'])) {
        header('Location: add_task.php');
        exit;
    }

    if (isset($_POST['delete'], $_POST['id'])) {
        $task_repository->delete((int) $_POST['id'], $user_id);
        header('Location: index.php');
        exit;
    }

    if (isset($_POST['update'], $_POST['id'], $_POST['title'], $_POST['description'])) {
        $id = (int) $_POST['id'];
        $title = (string) $_POST['title'];
        $description = (string) $_POST['description'];

        if (!empty($title)) {
            $task_repository->update($id, $user_id, $title, $description);
            header('Location: index.php');
            exit;
        }
    }
}

$raw_tasks = $task_repository->getByUserId($user_id);
$tasks = [];

foreach ($raw_tasks as $row) {
    $tasks[] = [
        'id' => (int) $row['id'],
        'title' => (string) $row['title'],
        'description' => (string) $row['description'],
        'display_date' => (string) ($row['updated_at'] ?: $row['created_at']),
        'date_label' => $row['updated_at'] ? 'Edit' : '',
    ];
}
