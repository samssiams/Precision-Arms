<head>
    <link rel="stylesheet" href="resources/css/user/layouts/navbar.css">
</head>
<nav class="navbar-container">
    <div class="logo-container">
        <img class="logo-image" src="resources/images/logo.svg" alt="logo">
        <h1 class="logo-title">PrecisionArms</h1>
    </div>
    <ul class="navbar-link-container">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="safety.php">Safety</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="archive.php">Archive</a></li>
            <li><a href="premium.php">Premium</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>