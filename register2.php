<?php 
require_once("login.php"); 

try {
    $pdo = new PDO($attr, $user, $pass, $opts); 
} catch (\Exception $e) {
    die("Нет подключения к базе данных: " . $e->getMessage());
}

class UserRepository 
{
    private PDO $pdo; 
    public function __construct($pdo)
    {
        $this->pdo = $pdo; 
    }

    public function userExists(string $login): bool 
    {
        $query = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $query->execute([$login]); 
        return (bool)$query->fetch(); 
    }
    public function create(string $login, string $pass): void 
    {
        $query = $this->pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)"); 
        $query->execute([$login, $pass]); 
    }
}

class RegistrationValidator
{
    public array $data; 
    public UserRepository $repository; 
    public function __construct(array $postData, UserRepository $repository)
    {
        $this->data = $postData; 
        $this->repository = $repository;
    }

    public function validate(): void 
    {
        $this->validateEmptyFields(); 
        $this->validatePasswordMatch(); 
        $this->validateUserExists(); 
    }

    protected function validateEmptyFields() : void 
    {
        if (empty($this->data['login']) || empty($this->data['pass']) || empty($this->data['repass']))
        {
            throw new Exception("Заполните все поля"); 
        }
    }
    protected function validatePasswordMatch(): void 
    {
        if ($this->data['pass'] !== $this->data['repass'])
        {
            throw new \Exception("Пароли должны совпадать"); 
        }
    }
    protected function validateUserExists(): void 
    {
        if ($this->repository->userExists($this->data['login']))
        {
            throw new \Exception("Пользователь с таким именем уже существует"); 
        }
    }
}

$error = ''; 

if ($_SERVER['REQUEST_METHOD'] === "POST")
{
    try {
        $repository = new UserRepository($pdo); 
        $validator = new RegistrationValidator($_POST, $repository); 

        $validator->validate();

        $hashedPass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        $repository->create($_POST['login'], $hashedPass); 
        header('Location: index.php');
        exit;
    } catch (\Exception $e) {
        $error = $e->getMessage(); 
    }   
}