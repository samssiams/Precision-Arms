<?php
include 'database.php'; // Make sure this path is correct

// Check if the form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Hash the password it means that it converts the password into a fixed-length string of characters making it unreadable to the creator of the database and system and it
    //automatically declare a fixed lenght of strings
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepare the SQL statement to avoid SQL injection
        $stmt = $conn->prepare("INSERT INTO users (name, username, password) VALUES (:name, :username, :password)");
        
        // Bind parameters
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        
        // Execute the statement
        $stmt->execute();
        
        // After successful registration, you might want to automatically log the user in
        // For this, start a session and set session variables
        session_start();
        $_SESSION['user_id'] = $conn->lastInsertId(); // Get the ID of the inserted user
        $_SESSION['username'] = $username; // Store username in session
        $_SESSION['logged_in'] = time(); // Timestamp of the login

        // Redirect to the index.php or dashboard page
        header("Location: ../index.php");
        exit;
    } catch (PDOException $e) {
        // Handle insertion error
        // Perhaps redirect back to the registration page or display an error
        echo "Error: " . $e->getMessage();
    }
}
?>