<?php include('server1.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register | Glow & Care</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 400px;">
        <h1>Create Account</h1>
        <form method="post" action="register.php">
            <?php if (count($error) > 0) : ?>
                <div style="color: red; margin-bottom: 10px;">
                    <?php foreach ($error as $err) : ?>
                        <p><?php echo $err ?></p>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <input type="text" name="un" placeholder="Username" required>
            <input type="email" name="em" placeholder="Email Address" required>
            <input type="password" name="psw1" placeholder="Password" required>
            <input type="password" name="psw2" placeholder="Confirm Password" required>
            
            <button type="submit" name="register" class="btn" style="width: 100%; margin-top: 10px;">Register</button>
            
            <p style="margin-top: 15px;">
                Already a member? <a href="login.php" style="color: #d4a373;">Sign in</a>
            </p>
        </form>
    </div>
</body>
</html>