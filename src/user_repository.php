<?php

declare(strict_types=1);

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByUsername(string $username): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM users WHERE username = ?');
        $query->execute([$username]);
        $user = $query->fetch();

        return $user !== false ? $user : null;
    }

    public function userExists(string $login): bool
    {
        return $this->findByUsername($login) !== null;
    }

    public function create(string $login, string $hashed_password): void
    {
        $query = $this->pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
        $query->execute([$login, $hashed_password]);
    }
}
