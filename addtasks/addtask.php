<?php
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

if (!isset($_SESSION["user_id"])) 
{
    header("Location: /Todo-list/register/index.php");
    exit;
}

$error = ''; 
$taskCheck = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $title = $_POST['title'];
    $description = $_POST['task'];

    if (empty($title) || empty($description)) 
    {
        $error = 'Заполните все поля';
    }
    else 
    {
       $taskCheck = true;
       $query = $pdo->prepare('INSERT INTO tasks (title, user_id, description) VALUES (?, ?, ?)');
       $query->execute([$title, $_SESSION['user_id'], $description]);
    }
}

?> 

<!DOCTYPE html>
<html>
 <body>
  <pre>
  <form method="post" action="">
   Title:       <input type='text' name='title'> 
   Description: <input type='text' name='task'> 
                <input type='submit' value='Add'>
  </form>
  </pre>
  <?php if ($error): ?>
   <p style="color: red"><?php echo htmlspecialchars($error)?></p>
  <?php endif; ?>
  <?php if ($taskCheck): ?>
    <p>Task add!</p>
  <?php endif; ?>
  <a href="../homepage/index.php">Return to homepage</a>
 </body>
</html>

