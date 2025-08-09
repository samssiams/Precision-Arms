<?php
include 'database.php';
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
$userId = $_SESSION['user_id'];

if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == UPLOAD_ERR_OK) {
    // Extract and sanitize the original name of the file
    $originalName = preg_replace("([^\w\s\d\-_~,;:\[\]\(\).])", '', $_FILES['profileImage']['name']);
    $originalName = preg_replace("([\.]{2,})", '', $originalName);
    
    // Extract the file extension
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    
    // Create a new name for the file using the user ID and the original file name
    $newImageName = "profile_" . $userId . "_" . time() . "." . $extension;
    $imagePath = "" . $newImageName;
    
    // Move the uploaded file to your directory
    move_uploaded_file($_FILES['profileImage']['tmp_name'], "../uploads/profile_pictures/" . $newImageName);
} else {
    $imagePath = null;
}
$name = filter_input(INPUT_POST, 'name');
$username = filter_input(INPUT_POST, 'username');
$bio = filter_input(INPUT_POST, 'bio');

try {
    $sql = "UPDATE users SET name = :name, username = :username, bio = :bio";
    if($imagePath) {
        $sql .= ", profile_image = :imagePath"; 
    }
    $sql .= " WHERE user_id = :userId";

    $stmt = $conn->prepare($sql);

    // Bind the parameters
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':bio', $bio);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    if($imagePath) {
        $stmt->bindParam(':imagePath', $imagePath);
    }

    // Execute the statement
    $stmt->execute();
    // Redirect or send back a success message as needed
} catch(PDOException $e) {
    // Handle exceptions, such as by logging them and providing user-friendly error messages
}
// Assuming everything went fine, redirect back to the profile page
header('Location: ../profile.php'); 
exit();

?>