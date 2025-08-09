<!DOCTYPE html>
<html lang="en">
<?php 
    $cssPath = "../resources/css/admin/login.css";
    include 'layouts/head.php';     
?>
<body>   
    <form class="login-container" action="../controller/authenticate.php" method="post">
        <div class="login-heading-container">
            <h1 class="login-title">Admin Login</h1>
            <p class="login-subtitle">Please enter your credentials to access the admin panel.</p>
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
    </form>
</body>
</html>