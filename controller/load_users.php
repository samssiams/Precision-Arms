<?php
include 'database.php'; // Includes your database connection

function get_users($start, $limit) {
    global $conn; // Use the PDO connection established in database.php

    // Prepared statement for security against SQL injection
    $sql = "SELECT users.*, COUNT(blog_posts.post_id) AS post_count 
            FROM users 
            LEFT JOIN blog_posts ON users.user_id = blog_posts.user_id 
            GROUP BY users.user_id 
            ORDER BY users.user_id 
            LIMIT :start, :limit";
    if ($conn !== null) {
        $stmt = $conn->prepare($sql);
    }
    
    // Binding parameters
    $stmt->bindParam(':start', $start, PDO::PARAM_INT);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch initial users
$users = get_users(0, 6);
?>
