<?php
    include 'controller/database.php';
    if(isset($_SESSION['user_id'])) {
        try {
            $userID = $_SESSION['user_id'];
            $sql = "SELECT name, username, bio, profile_image, is_premium_user FROM users WHERE user_id = :userID";
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Fetch user data from the database
            $userId = $_SESSION['user_id'];
            $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = :userId");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if(!$user) {
                echo "User not found!";
            }
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    } else {
        // Redirect to login or handle the unauthenticated user
    }
?>