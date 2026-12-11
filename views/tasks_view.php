<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Todo List</title>
    <link rel="stylesheet" href="assets/css/tasks.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="welcome">Hello, <?= htmlspecialchars($username) ?>!</span>
            <div class="btn-group">
                <form method="post" style="display: inline;">
                    <button type="submit" name="page" class="btn-add">Add</button>
                </form>
                <form method="post" style="display: inline;">
                    <button type="submit" name="logout" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <?php foreach ($tasks as $task): ?>
            <?php if ($edit_id === $task['id']): ?>
                <div class="task task-edit">
                    <form method="post" class="edit-form">
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" class="edit-title">
                        <textarea name="description" class="edit-desc"><?= htmlspecialchars($task['description']) ?></textarea>
                        <div class="edit-action">
                            <button type="submit" name="update" class="btn-save">Save</button>
                            <a href="index.php" class="btn-cancel">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="task">
                    <div class="task-info">
                        <span class="task-title">📌<?= htmlspecialchars($task['title']) ?></span>
                        <span class="task-desc"><?= htmlspecialchars($task['description']) ?></span>
                    </div>
                    <div class="task-right">
                        <span class="task-created"><?= htmlspecialchars($task['date_label']) ?>: <?= htmlspecialchars($task['display_date']) ?></span>
                        <a href="?edit=<?= $task['id'] ?>" class="btn-edit">✏️</a>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                            <input type="hidden" name="delete" value="yes">
                            <button type="submit" class="btn-delete">✕</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</body>
</html>
