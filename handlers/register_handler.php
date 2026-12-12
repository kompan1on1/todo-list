<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/user_repository.php';
require_once __DIR__ . '/../src/registration_validator.php';

ensure_session_started();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    try 
    {
        $repository = new UserRepository(get_users_pdo());
        $validator = new RegistrationValidator($_POST, $repository);

        $validator->validate();

        $login = $validator->getLogin(); 
        $hashed_pass = password_hash($validator->getPass(), PASSWORD_DEFAULT);
        $repository->create($login, $hashed_pass);

        header('Location: login.php');
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

