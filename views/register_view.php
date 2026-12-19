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
            <input type="text" name="login" 
                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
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
        <?php if ($success): ?>
            <div style="color: green" class='success'>
                <?= htmlspecialchars($success) ?><span id="countdown" class="countdown">3</span> сек... 
            </div>

            <script>
                let seconds = 3; 
                const countdownEl = document.getElementById('countdown'); 

                const timer = setInterval(() => {
                    seconds--;  
                    if (seconds > 0) {
                        countdownEl.textContent = seconds; 
                    } else {
                        clearInterval(timer); 
                        window.location.href = 'login.php'; 
                    }
                }, 1000 ); 
            </script>
        <?php endif; ?>
    </div>
</body>
</html>


