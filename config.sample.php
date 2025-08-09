<?php
// Sample Configuration file
// Copy this file to config.php and update with your actual values

// PayMongo Configuration
define('PAYMONGO_SECRET_KEY', 'your_paymongo_secret_key_here'); // Replace with your actual PayMongo secret key
define('PAYMONGO_API_URL', 'https://api.paymongo.com/v1/sources');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'precision_arms');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');

// Site Configuration
define('SITE_URL', 'http://localhost/PrecisionArms'); // Update with your actual site URL

// Instructions:
// 1. Copy this file to config.php
// 2. Replace the placeholder values with your actual credentials
// 3. Never commit config.php to version control
?> 