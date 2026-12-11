<?php

declare(strict_types=1);

class TaskRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByUserId(int $user_id): array
    {
        $query = $this->pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC');
        $query->execute([$user_id]);

        return $query->fetchAll();
    }

    public function create(int $user_id, string $title, string $description): void
    {
        $query = $this->pdo->prepare('INSERT INTO tasks (title, user_id, description) VALUES (?, ?, ?)');
        $query->execute([$title, $user_id, $description]);
    }

    public function update(int $id, int $user_id, string $title, string $description): void
    {
        $query = $this->pdo->prepare(
            'UPDATE tasks SET title = ?, description = ?, updated_at = NOW() WHERE id = ? AND user_id = ?'
        );
        $query->execute([$title, $description, $id, $user_id]);
    }

    public function delete(int $id, int $user_id): void
    {
        $query = $this->pdo->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
        $query->execute([$id, $user_id]);
    }
}
