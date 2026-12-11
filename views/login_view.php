<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
    <div class="container">
        <form method="post" action="">
            <label>User name:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
            <label>Password:</label>
            <input type="password" name="password">
            <input type="submit" value="Enter">
        </form>
        <a href="register.php">Sign up</a>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
