<?php

declare(strict_types=1);

/**
 * Валидатор регистрации на основе логики register2.php
 */
class RegistrationValidator
{
    private string $login; 
    private string $pass; 
    private string $repass; 
    private UserRepository $repository;

    public function __construct(array $post_data, UserRepository $repository)
    {
        $this->login = trim((string)($post_data['login'] ?? '')); 
        $this->pass = (string)($post_data['pass'] ?? ''); 
        $this->repass = (string)($post_data['repass'] ?? ''); 
        $this->repository = $repository; 
    }

    public function validate(): void
    {
        $this->validateEmptyFields();
        $this->validatePasswordMatch();
        $this->validateUserExists();
    }

    public function getLogin(): string 
    {
        return $this->login; 
    }

    public function getPass(): string 
    {
        return $this->pass; 
    }

    protected function validateEmptyFields(): void
    {

        if ($this->login === '' || $this->pass === '' || $this->repass === '') 
        {
            throw new InvalidArgumentException('Заполните все поля');
        }
    }

    protected function validatePasswordMatch(): void
    {
        if ($this->pass !== $this->repass) 
        {
            throw new InvalidArgumentException('Пароли должны совпадать');
        }
    }

    protected function validateUserExists(): void
    {
        if ($this->repository->userExists($this->login)) 
        {
            throw new InvalidArgumentException('Пользователь с таким именем уже существует');
        }
    }
}

