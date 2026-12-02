<?php include('server1.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Glow & Care</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 400px;">
        <h1>Login</h1>
        <form method="post" action="login.php">
            <?php if (count($error) > 0) : ?>
                <div style="color: red; margin-bottom: 10px;">
                    <?php foreach ($error as $err) : ?>
                        <p><?php echo $err ?></p>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <input type="text" name="un" placeholder="Username" required>
            <input type="password" name="psw1" placeholder="Password" required>
            
            <button type="submit" name="Login" class="btn" style="width: 100%; margin-top: 10px;">Login</button>
            
            <p style="margin-top: 15px;">
                Not yet a member? <a href="register.php" style="color: #d4a373;">Sign up</a>
            </p>
        </form>
    </div>
</body>
</html>