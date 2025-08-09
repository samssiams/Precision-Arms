<?php
include 'database.php'; // Adjust the path to your database.php file

session_start();

// Check if the form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // Check if user exists
        $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // User exists, now verify the password
            if (password_verify($password, $user['password'])) {
                // Password is correct, set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $username;
                $_SESSION['logged_in'] = time();
                
                // Redirect to index.php
                header("Location: ../index.php"); // Adjust the path as necessary
                exit;
            } else {
                // Password is incorrect
                $_SESSION['login_error'] = "Incorrect password!";
                header("Location: ../login.php");
                exit;
            }
        } else {
            // No user found with that username
            $_SESSION['login_error'] = "No user found with the username $username";
            header("Location: ../login.php");
            exit;
        }
    } catch (PDOException $e) {
        // Handle errors
        $_SESSION['login_error'] = "Error: " . $e->getMessage();
        header("Location: ../login.php");
        exit;
    }
} else {
    // Form not submitted
    $_SESSION['login_error'] = "Please submit the form!";
    header("Location: ../login.php");
    exit;
}
?>
