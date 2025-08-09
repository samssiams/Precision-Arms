<?php
include 'database.php';
include 'truncate_content.php';

session_start(); // Ensure the session is started
$userId = $_SESSION['user_id'] ?? 0;

$lastId = isset($_GET['last_id']) ? intval($_GET['last_id']) : 0;

$sql = "
    SELECT 
        bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, 
        c.category_name, sc.sub_category_name, i.image_name, bp.is_archived,
        (SELECT COUNT(*) FROM votes WHERE post_id = bp.post_id AND vote_type = 'up') AS upvotes,
        (SELECT COUNT(*) FROM votes WHERE post_id = bp.post_id AND vote_type = 'down') AS downvotes,
        (SELECT vote_type FROM votes WHERE user_id = :user_id AND post_id = bp.post_id) AS user_vote
    FROM 
        blog_posts bp
    JOIN 
        users u ON bp.user_id = u.user_id
    JOIN 
        categories c ON bp.category_id = c.category_id
    JOIN 
        sub_categories sc ON bp.sub_category_id = sc.sub_category_id
    JOIN 
        images i ON bp.image_id = i.image_id
    WHERE 
        bp.post_id < :lastId AND bp.is_archived = 0
    ORDER BY 
        bp.post_id DESC 
    LIMIT 4";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':lastId', $lastId, PDO::PARAM_INT);
$stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$stmt->execute();

$blogPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($blogPosts) > 0) {
    foreach ($blogPosts as $post) {
        echo '<div class="blog-card" data-id="' . htmlspecialchars($post['post_id']) . '">';
        echo '<div class="blog-heading-container">';
        echo '<div class="heading-first-section">';
        echo '<div class="tags-container">';
        echo '<p class="tag-name">' . htmlspecialchars($post['category_name']) . '</p>';
        echo '<p class="tag-name">' . htmlspecialchars($post['sub_category_name']) . '</p>';
        echo '</div>';
        echo '<div class="info-container">';
        echo '<h1 class="title-name">' . htmlspecialchars($post['title']) . '</h1>';
        echo '<div class="author-name-container">';
        echo '<p class="author-name">' . htmlspecialchars($post['name']) . '</p>';
        if ($post['is_premium_user']) {
            echo '<img class="verified-icon" src="resources/images/approved.png" alt="Verified User">';
        }
        echo '</div>';
        echo '<p class="publish-date">' . htmlspecialchars($post['post_date']) . '</p>';
        echo '</div>';
        echo '</div>';
        echo '<img class="blog-image" src="uploads/' . htmlspecialchars($post['image_name']) . '" alt="">';
        echo '</div>';
        echo '<p class="blog-card-description">' . htmlspecialchars(truncate_content($post['content'], 50)) . '</p>';
        echo '<a class="learn-more-link" href="blog-detail.php?id=' . htmlspecialchars($post['post_id']) . '">learn more</a>';
        
        // Voting buttons
        echo '<div class="voting-container ' . ($userId == 0 ? 'not-logged-in' : '') . '" data-post-id="' . htmlspecialchars($post['post_id']) . '">';
        echo '<div class="vote-circle upvote-container ' . ($post['user_vote'] === 'up' ? 'upvoted' : '') . '">';
        echo '<button class="vote-btn upvote ' . ($post['user_vote'] === 'up' ? 'clicked' : '') . '" onclick="vote(this, \'up\')" ' . ($userId == 0 ? 'disabled' : '') . '>';
        echo '<img src="resources/images/uppp.png" alt="Upvote" class="vote-icon">';
        echo '</button>';
        echo '<span class="vote-count">' . htmlspecialchars($post['upvotes']) . '</span>';
        echo '</div>';
        echo '<div class="divider"></div>';
        echo '<div class="vote-circle downvote-container ' . ($post['user_vote'] === 'down' ? 'downvoted' : '') . '">';
        echo '<button class="vote-btn downvote ' . ($post['user_vote'] === 'down' ? 'clicked' : '') . '" onclick="vote(this, \'down\')" ' . ($userId == 0 ? 'disabled' : '') . '>';
        echo '<img src="resources/images/downnn.png" alt="Downvote" class="vote-icon">';
        echo '</button>';
        echo '<span class="vote-count">' . htmlspecialchars($post['downvotes']) . '</span>';
        echo '</div>';
        echo '</div>';

        if ($userId == 0) {
            echo '<p class="login-message" style="color: red; display: none;">You need to log in first.</p>';
        }

        echo '</div>'; // End of blog-card
    }
}
?>
