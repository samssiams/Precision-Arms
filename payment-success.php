<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/payment-success.css";
    include 'layout/head.php';     
    include 'controller/database.php';
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        $sql = "UPDATE users SET is_premium_user = TRUE WHERE user_id = :userId";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        header('Location: index.php');
        exit;
    } else {
        header('Location: /login.php');
        exit;
    }
    ?>
<body>
<div class="payment-card">
    <div class="payment-content">
        <h3 class="payment-title">Payment Successful!</h3>
    </div>
    <div class="payment-details">
        <div class="payment-status">
        <svg
            class="status-icon"
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <p class="status-message">
            Congratulations! Your subscription payment was successful. You can now enjoy all the benefits of your
            subscription.
        </p>
        </div>
        <div class="home-button-container">
        <a class="home-button" href="index.php">
            Go to Home
        </a>
        </div>
    </div>
</div>
</body>
</html>