<?php
session_start();

$is=$_SESSION['loginError']??'';
unset($_SESSION['loginError']);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LOGIN</title>
    <link rel="stylesheet" href="../design/login.css" />
    <script src="../js/login.js" defer></script>

</head>

<body>
    <section class="LoginCard">

        <div class="LoginRight">
            <h1>KOLICA GOLD</h1>
        </div>

        <div class="LoginLeft">
            <div class="cl">

                <h1 class="LoginTitle">LOG-IN</h1>
                <form action="../controllers/login.inc.php" method="POST"class="form" novalidate>
                    <input
                        type="text"
                        class="userName"
                        placeholder="username" name="username" required  >
                    <span class="userError" aria-live="polite"></span>
                    <input
                        type="password"
                        class="userPassword"
                        placeholder="password" name="password"
                        required />
                    <span class="PasswordError" aria-live="polite"></span>
                    <input type="submit" name="submit" value="LogIn" class="submit" />
                    <?php if($is):?>
                        <div class="errors">
                            <?= $is ?>
                        </div>
                        <?php endif;?>

                    <span class="signUp">Dont have an account? <a href="signup.php">Sign-Up</a></span>
            </div>
        </div>
    </section>
</body>

</html>