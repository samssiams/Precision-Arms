<?php
include 'database.php'; // Ensure your database connection file is correctly included

// Checking if the request is POST and the necessary data is available
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id']; // The ID of the post to recover

    // Prepare the SQL query to update the is_archived field
    $query = "UPDATE blog_posts SET is_archived = 0 WHERE post_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $post_id, PDO::PARAM_INT);

    // Execute the query and check if the update was successful
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    // Respond with error if incorrect method or missing post_id
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>