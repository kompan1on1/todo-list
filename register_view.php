<?php 
require_once("register2.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Page</title>
    <meta charset="utf-8"> 
    <link rel="stylesheet" href="register/style.css">
</head>
<body>
    <div>
        <form method='post' action="">
            <label>Login: </label>
            <input type="text" name="login"> 
            <label>Password: </label>
            <input type="password" name="pass" maxlength="16" minlength="4">
            <label>Repass: </label>
            <input type='password' name='repass'maxlength='16' minlength="4">
            <input type="submit" value='Enter'>   
        </form>
        <?php if ($error): ?>       
        <div class='error'><?= htmlspecialchars($error) ?> </div>      
        <?php endif; ?> 
    </div>
</body>
</html>