<?php

declare(strict_types=1);

/**
 * Валидатор регистрации на основе логики register2.php
 */
class RegistrationValidator
{
    public array $data;
    public UserRepository $repository;

    public function __construct(array $post_data, UserRepository $repository)
    {
        $this->data = $post_data;
        $this->repository = $repository;
    }

    public function validate(): void
    {
        $this->validateEmptyFields();
        $this->validatePasswordMatch();
        $this->validateUserExists();
    }

    protected function validateEmptyFields(): void
    {
        $login = trim((string) ($this->data['login'] ?? ''));
        $pass = (string) ($this->data['pass'] ?? '');
        $repass = (string) ($this->data['repass'] ?? '');

        if ($login === '' || $pass === '' || $repass === '') {
            throw new Exception('Заполните все поля');
        }
    }

    protected function validatePasswordMatch(): void
    {
        if (($this->data['pass'] ?? '') !== ($this->data['repass'] ?? '')) {
            throw new Exception('Пароли должны совпадать');
        }
    }

    protected function validateUserExists(): void
    {
        $login = trim((string) ($this->data['login'] ?? ''));

        if ($this->repository->userExists($login)) {
            throw new Exception('Пользователь с таким именем уже существует');
        }
    }
}

