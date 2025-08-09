<?php
session_start(); // Start the session

// Unset all of the session variables.
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect to login page or home page
header("Location: ../index.php"); // Adjust the path as necessary
exit;
?>