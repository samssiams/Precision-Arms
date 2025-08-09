<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    $cssPath = "resources/css/user/premium.css";
    include 'layout/head.php';     
    include 'layout/navbar.php'; 
?>
<body>
    <div class="main-container">
        <div class="option-container">
            <h1 class="premium-title">Premium Membership</h1>
            <div class="option option-premium">
                <h2 class="option-title">Premium</h2>
                <p class="option-description">Achieve the Precision Arms Verification Badge.</p>
                <p class="option-price">PHP 100.00</p>
            </div>
        </div>
        <div class="subscribe-button-container">
            <form class="premium-form" id="premiumForm">
                <button type="button" id="payWithGcash" class="subscribe-button"> Subscribe </button>
            </form>
        </div>
    </div>
    <?php 
        include 'layout/footer.php'; 
    ?>
</body>
<script>
    document.getElementById("payWithGcash").addEventListener("click", function() {
        // Check if user is logged in
        <?php if (!isset($_SESSION['user_id'])): ?>
            // User is not logged in, redirect to login page
            window.location.href = 'login.php';
            return; // Stop further execution of the script
        <?php endif; ?>

        // Proceed with fetch request if user is logged in
        fetch('controller/premium_payment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                amount: 10000
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if(data && data.redirect) {
                window.location.href = data.redirect.url;
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>

</html> 