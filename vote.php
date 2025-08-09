<?php
session_start();
include 'controller/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = filter_var($_POST['post_id'], FILTER_SANITIZE_NUMBER_INT);
    $voteType = filter_var($_POST['vote_type'], FILTER_SANITIZE_STRING);
    $userId = $_SESSION['user_id'] ?? 0;

    if ($userId == 0) {
        exit('User not logged in.');
    }

    // Check if the user has already voted on this post
    $sql = "SELECT vote_type FROM votes WHERE user_id = :user_id AND post_id = :post_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
    $stmt->execute();
    $existingVote = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existingVote) {
        // If the vote type is the same, remove the vote
        if ($existingVote['vote_type'] === $voteType) {
            $sql = "DELETE FROM votes WHERE user_id = :user_id AND post_id = :post_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                echo 'Error deleting vote: ' . print_r($stmt->errorInfo(), true);
            }
        } else {
            // Otherwise, update the vote type
            $sql = "UPDATE votes SET vote_type = :vote_type WHERE user_id = :user_id AND post_id = :post_id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':vote_type', $voteType, PDO::PARAM_STR);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                echo 'Error updating vote: ' . print_r($stmt->errorInfo(), true);
            }
        }
    } else {
        // Insert a new vote record
        $sql = "INSERT INTO votes (user_id, post_id, vote_type) VALUES (:user_id, :post_id, :vote_type)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
        $stmt->bindParam(':vote_type', $voteType, PDO::PARAM_STR);
        if (!$stmt->execute()) {
            echo 'Error inserting vote: ' . print_r($stmt->errorInfo(), true);
        }
    }

    // Update the upvotes and downvotes counts in the blog_posts table
    $upvoteCountSql = "SELECT COUNT(*) FROM votes WHERE post_id = :post_id AND vote_type = 'up'";
    $downvoteCountSql = "SELECT COUNT(*) FROM votes WHERE post_id = :post_id AND vote_type = 'down'";
    
    $stmt = $conn->prepare($upvoteCountSql);
    $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
    $stmt->execute();
    $upvotes = $stmt->fetchColumn();

    $stmt = $conn->prepare($downvoteCountSql);
    $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
    $stmt->execute();
    $downvotes = $stmt->fetchColumn();

    $updatePostSql = "UPDATE blog_posts SET upvotes = :upvotes, downvotes = :downvotes WHERE post_id = :post_id";
    $stmt = $conn->prepare($updatePostSql);
    $stmt->bindParam(':upvotes', $upvotes, PDO::PARAM_INT);
    $stmt->bindParam(':downvotes', $downvotes, PDO::PARAM_INT);
    $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
    if (!$stmt->execute()) {
        echo 'Error updating post: ' . print_r($stmt->errorInfo(), true);
    }
}

$conn = null;
?>
