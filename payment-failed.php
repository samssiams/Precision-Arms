<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/payment-failed.css";
    include 'layout/head.php';     
?>
<body>
<div class="payment-card">
    <div class="payment-content">
        <h3 class="payment-title">Payment Unsuccessful</h3>
    </div>
    <div class="payment-details">
        <div class="payment-status">
        <svg
            xmlns="http://www.w3.org/2000/svg"width="24"height="24"viewBox="0 0 24 24"fill="none"stroke="currentColor"stroke-width="2"stroke-linecap="round"stroke-linejoin="round"class="icon-alert">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <p class="status-message">
            We're sorry, but we were unable to process your subscription payment. Please check your payment details and try again.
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