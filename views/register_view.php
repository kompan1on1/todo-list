<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Register Page</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
    <div class="container">
        <form method="post" action="">
            <label>Login:</label>
            <input type="text" name="login">
            <label>Password:</label>
            <input type="password" name="pass" maxlength="16" minlength="4">
            <label>Repass:</label>
            <input type="password" name="repass" maxlength="16" minlength="4">
            <input type="submit" value="Enter">
        </form>
        <a href="login.php">Back to login</a>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
    </div>
</body>
</html>

