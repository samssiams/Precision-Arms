<!DOCTYPE html>
<html lang="en">
<?php 
    $cssPath = "resources/css/user/register.css";
    include 'layout/head.php';     
?>
<body>
    <div class="logo-container">
        <img src="resources/images/logo.svg" alt="">
        <h1 class="logo-title">Precision Arms</h1>
    </div>
    <form class="login-container" action="controller/register_user.php" method="post">
        <div class="login-heading-container">
            <h1 class="login-title">Register</h1>
            <p class="login-subtitle">Please enter your credentials to register from Precision Arms. Already have an account? <a class="login-link" href="login.php">Login</a></p>
        </div>
        <div class="login-input-container">
            <div class="name-input">
                <label class="name-label" for="name">Name</label>
                <input class="name-input-text" type="text" name="name" id="name" required>
            </div>
            <div class="username-input">
                <label class="username-label" for="username">Username</label>
                <input class="username-input-text" type="text" name="username" id="username" required>
            </div>
            <div class="password-input">
                <label class="password-label" for="password">Password</label>
                <input class="password-input-text" type="password" name="password" id="password" required>
            </div>
        </div>
        <button type="submit" class="login-button">Register</button>
    </form>
</body>
</html>