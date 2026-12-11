<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/user_repository.php';
require_once __DIR__ . '/../src/registration_validator.php';

ensure_session_started();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $repository = new UserRepository(get_users_pdo());
        $validator = new RegistrationValidator($_POST, $repository);

        $validator->validate();

        $login = trim((string) $_POST['login']);
        $hashed_pass = password_hash((string) $_POST['pass'], PASSWORD_DEFAULT);
        $repository->create($login, $hashed_pass);

        header('Location: login.php');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

