<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'login.php';

try
{
    $pdo = new PDO($attr, $user, $pass, $opts);
}
catch (PDOException $e)
{
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

$error = '';

if (isset($_SESSION["user_id"])) 
{
    header("Location: ../homepage/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) 
    {
        $error = 'Заполните все поля';
    }
    else
    {
        $query = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $query->execute([$username]);

        if ($row = $query->fetch())
        {
            $r0 = htmlspecialchars($row['username']);
            $r1 = htmlspecialchars($row['password']);

            if (password_verify($password, $r1))
            {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header('Location: ../homepage/');
                exit; // 
            } 
            else
            {
                $error = 'Не верный пароль!';
            }
        }
        else
        {
            $error = 'Пользователь не найден!';
        }
    }
}

?> 
<!DOCTYPE html>
<html>
<head>
 <link rel="stylesheet" href="style.css">
</head>
<body>
 <div class="container">
 <form method='post' action=''>
  <label>User name:</label>
  <input type='text' name='username'>
  <label>Password:</label>
  <input type='password' name='password'>
             
  <input type='submit' value='Enter'> 
 </form>  
 <a href="register.php">Sign up</a>
 <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
 <?php endif; ?>
 </div>
</body>
</html>




