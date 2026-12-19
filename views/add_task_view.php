<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Add Task</title>
</head>
<body>
    <pre>
    <form method="post" action="">
        Title:       <input type="text" name="title"
                            value="<?= htmlspecialchars($_POST['title'] ?? '')?>">
        Description: <input type="text" name="task">
                     <input type="submit" value="Add">
    </form>
    </pre>
    <?php if ($error): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if ($task_added): ?>
        <p>Task add!</p>
    <?php endif; ?>
    <a href="index.php">Return to homepage</a>
</body>
</html>
