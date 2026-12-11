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
    header("Location: ../register/index.php");
    exit;
}

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['logout']))
{
    session_destroy();
    header('Location: ../register/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['page']))
{
    header('Location: ../addtasks/addtask.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_POST['delete'], $_POST['id']))
{
    $id = $_POST['id'];

     $query = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
     $query->execute([$id, $_SESSION['user_id']]);
     header('Location: ' . $_SERVER['PHP_SELF']);
     exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update'], $_POST['id'], $_POST['title'], $_POST['description']))
{
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    if (!empty($title))
    {
        $query = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, updated_at = NOW() WHERE id = ? AND user_id = ?");
        $query->execute([$title, $description, $id, $_SESSION['user_id']]);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <div class="header">
                <span class="welcome">Hello, <?= htmlspecialchars($_SESSION['username'])?>! </span>
                <div class="btn-group">
                    <form method="post" style="display:inline;">
                        <button type="submit" name="page" class="btn-add">Add</button>
                    </form>
                    <form method="post" style="display:inline;">
                        <button type="submit" name="logout" class="btn-logout">Logout</button>
                    </form>
                </div>
            </div>

<?php 
    $query = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
    $query->execute([$_SESSION['user_id']]);

    if ($query->rowCount() > 0)
    {
        while ($row = $query->fetch())
        {           
            $title = htmlspecialchars($row['title']);
            $desc = htmlspecialchars($row['description']);
            $created_at = htmlspecialchars($row['created_at']);
            $display_date = $row['updated_at'] ? $row['updated_at'] : $row['created_at'];
            $date_label = $row['updated_at'] ? 'Edit' : '';
            $id = (int)$row['id'];

            if ($edit_id === $id):
?>

            <div class="task task-edit">
                <form method="post" class="edit-form">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="text" name="title" value="<?= $title ?>" class="edit-title">
                    <textarea name="description" class="edit-desc"><?= $desc ?></textarea>
                    <div class="edit-action">
                        <button type="submit" name="update" class="btn-save">Save</button>
                        <a href="<?= $_SERVER['PHP_SELF']?>" class="btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <div class="task">
                <div class="task-info"> 
                    <span class="task-title">📌<?= $title ?></span>
                    <span class="task-desc"><?= $desc ?></span>
                </div>
                <div class="task-right">
                    <span class="task-created"><?= $date_label ?>: <?= htmlspecialchars($display_date) ?></span>
                    <a href="?edit=<?= $id ?>" class="btn-edit">✏️</a>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="delete" value="yes">
                        <button type="submit" class="btn-delete">✕</button>
                    </form>
                </div>
            </div>
<?php
            endif;
        }
    }
?>
    </body>
</html>

