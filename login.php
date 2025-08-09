<!DOCTYPE html>
<html lang="en">
<?php 
    $cssPath = "resources/css/user/login.css";
    include 'layout/head.php';     
?>
<body>
    <div class="logo-container">
        <img src="resources/images/logo.svg" alt="">
        <h1 class="logo-title">Precision Arms</h1>
    </div>
    <form class="login-container" action="controller/login_user.php" method="post">
        <div class="login-heading-container">
            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">Please enter your credentials to access Precision Arms. Don't have an account? <a class="register-link" href="register.php">Register</a></p>
        </div>
        <div class="login-input-container">
            <div class="username-input">
                <label class="username-label" for="username">Username</label>
                <input class="username-input-text" type="text" name="username" id="username" required>
            </div>
            <div class="password-input">
                <label class="password-label" for="password">Password</label>
                <input class="password-input-text" type="password" name="password" id="password" required>
            </div>
        </div>
        <button type="submit" class="login-button">Login</button>
        
        <?php
        session_start();
        if (isset($_SESSION['login_error'])) {
            echo '<div class="error-card">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
            unset($_SESSION['login_error']); // Clear the error after displaying
        }
        ?>
    </form>
</body>
</html>
