<?php
session_start();
include 'database.php';

// Validate if user is logged in, assuming a session variable holds the user id
if (!isset($_SESSION['user_id'])) {
    echo "Error: User is not logged in.";
    exit();
}

$title = $_POST['title'];
$content = $_POST['blog-post'];
$categoryID = $_POST['category']; // Changed from categoryName to categoryID
$subCategoryID = $_POST['subCategory']; // Changed from subCategoryName to subCategoryID

// Assuming the user id of the current logged in user is stored in session
$userID = $_SESSION['user_id'];
$date = date('Y-m-d H:i:s');

// Process the image upload
$imageID = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $target_dir = "../uploads/";
    $imageName = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $imageName;
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO images (image_name) VALUES (?)");
            $stmt->execute([$imageName]);
            $imageID = $conn->lastInsertId();
        } else {
            echo "Sorry, there was an error uploading your file.";
            exit();
        }
    } else {
        echo "File is not an image.";
        exit();
    }
}

// Insert blog post
try {
    $blogPostSQL = "INSERT INTO blog_posts (title, user_id, post_date, content, category_id, sub_category_id, image_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($blogPostSQL);
    $stmt->execute([$title, $userID, $date, $content, $categoryID, $subCategoryID, $imageID]);
    echo "<script> alert('New record created successfully'); </script>";
    header('Location: ../profile.php');
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;
?>