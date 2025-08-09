<?php
include 'database.php'; // Includes your database connection

function delete_user_and_posts($user_id) {
    global $conn; // Use the PDO connection

    // Start transaction
    if ($conn) {
        $conn->beginTransaction();
        
        try {
            // Delete user's votes
            $stmt = $conn->prepare("DELETE FROM votes WHERE user_id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                throw new Exception("Error deleting votes: " . implode(", ", $stmt->errorInfo()));
            }
            
            // Delete user's blog posts
            $stmt = $conn->prepare("DELETE FROM blog_posts WHERE user_id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                throw new Exception("Error deleting blog posts: " . implode(", ", $stmt->errorInfo()));
            }
            
            // Delete user
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = :user_id");
            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            if (!$stmt->execute()) {
                throw new Exception("Error deleting user: " . implode(", ", $stmt->errorInfo()));
            }
            
            // Commit transaction
            $conn->commit();
        } catch (Exception $e) {
            // Rollback transaction in case of error
            $conn->rollback();
            throw $e;
        }
    } else {
        throw new Exception("Database connection failed.");
    }
}

// Check for a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? null;
    if ($user_id) {
        try {
            delete_user_and_posts($user_id);
            echo 'User and posts deleted successfully.';
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    } else {
        echo 'User ID is required.';
    }
}
