<?php
include 'database.php';

function authenticateAdmin($username, $password, $conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($admin && $admin['password'] === $password) {
            return true;
        }
        return false;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (authenticateAdmin($username, $password, $conn)) {
        session_start();
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['admin_id'];
        header("Location: ../admin/home.php");
        exit;
    } else {
        header("Location: ../admin/login.php?error=invalid_credentials");
        exit;
    }
}


?>