<?php
session_start();
require_once "login.php";

$error = '';
$showLoginPrompt = false; 

try 
{
    $pdo = new PDO($attr, $user, $pass, $opts);
} 
catch (PDOException $e) 
{
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];

    if ($login == '' || $pass == '' || $repass == '')
    {
        $error = 'Заполните все поля';
    } 
    else if ($pass !== $repass) 
    {
        $error = 'Пароли должны совпадать';
    }
    elseif (strlen($pass) < 6) 
    {
        $error = 'Пароль должен быть не менее 6 символов';
    }
    else {
        $query = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $query->execute([$login]);

        if ($query->fetch())
        {
            $error = 'Пользователь с таким именем уже существует';
            $showLoginPrompt = true;
        }
        else 
        {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $query = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $query->execute([$login, $hash]);
            header('Location: index.php');
            exit;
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
  <form method='post' action=""> 
   <label>Login: </label>
   <input type="text" name="login">
   <label>Password: </label>
   <input type="password" name="pass" maxlength=16>
   <label>Repass: </label>
   <input type="password" name="repass" maxlength=16>
   <input type="submit" value="Enter">
  </form>
  <?php if ($showLoginPrompt): ?>
        <a href='index.php'>Log in</a>
  <?php endif; ?>
  <a href="index.php">Back</a>
  <?php if ($error): ?>
        <p style="color: red;" class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>
  </div>
 </body>
</html>



