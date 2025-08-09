<?php
include 'database.php';  // Include the database connection

if (isset($_POST['delete_post']) && isset($_POST['post_id'])) {
    $postId = $_POST['post_id'];

    // Prepare SQL statement to mark the post as archived
    $sql = "UPDATE blog_posts SET is_archived = 1 WHERE post_id = :postId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':postId', $postId, PDO::PARAM_INT);

    if($stmt->execute()) {
        header('Location: ../profile.php');  // Adjust the path as necessary
        exit();
    } else {
        echo "Error archiving record";
    }
}

$conn = null;
?>
