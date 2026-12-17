<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/user_repository.php';

Auth::redirect_if_authenticated('index.php');

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Заполните все поля';
    } else {
        $user_repository = new UserRepository(get_users_pdo());
        $user = $user_repository->findByUsername($username);

        if ($user !== null) {
            if (password_verify($password, $user['password'])) {
                Auth::login_user((int) $user['id'], $user['username']);
                header('Location: index.php');
                exit;
            }

            $error = 'Не верный пароль!';
        } else {
            $error = 'Пользователь не найден!';
        }
    }
}
