<?php
session_start();
$u=$_SESSION['signupError']??'';
unset($_SESSION['signupError']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGNUP</title>
    <link rel="stylesheet" href="../design/login.css">
    <script src="../js/signup.js" defer></script>
</head>
<body>
    

    <section class="LoginCard">

      
        <div class="LoginRight">
            <h1>SIGN UP</h1>
        </div>


        <div class="LoginLeft">
            <div class="cl">

                <h1 class="LoginTitle">SIGN-UP</h1>
                <form action="../controllers/signup.inc.php" method="POST"class="form" novalidate>

                    <input type="text" class="name" name="name" placeholder="name" required>
                    <span class="nameError" aria-live="polite"></span>

                    <input type="text"class="userName" name="username"  placeholder="username" required  >
                    <span class="userError" aria-live="polite"></span>

                    <input type="password" class="userPassword" name="password" placeholder="password"required />
                    <span class="PasswordError" aria-live="polite"></span>

                    <input type="password" class="confirmPasswword"placeholder="password"required />
                    <span class="confirmError" aria-live="polite"></span>
                    <?php if($u):?>
                        <div class="error"><?= $u?></div>
                    <?php endif;?>

                    <input type="submit"  name="submit" value="SignUp" class="submit" />
                    <span class="signUp">Already have an account? <a href="login.php">Login</a></span>
            </div>
        </div>
    </section>
</body>
</html>