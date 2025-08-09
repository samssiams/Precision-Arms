<?php
include 'database.php';
include 'truncate_content.php';

$lastId = isset($_GET['last_id']) ? intval($_GET['last_id']) : 0;
$userID = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

$sql = "
    SELECT 
        bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, 
        c.category_name, sc.sub_category_name, i.image_name, bp.is_archived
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
        bp.post_id < :lastId AND bp.user_id = :userID AND bp.is_archived = 0
    ORDER BY 
        bp.post_id DESC 
    LIMIT 4";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':lastId', $lastId, PDO::PARAM_INT);
$stmt->bindParam(':userID', $userID, PDO::PARAM_INT);
$stmt->execute();

$blogPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($blogPosts) > 0) {
    foreach ($blogPosts as $post) {
        echo '<div class="blog-card" data-id="' . htmlspecialchars($post['post_id']) . '">';
        echo '<div class="blog-heading-container">';
        echo '<div class="tags-container">';
        echo '<p class="tag-name">' . htmlspecialchars($post['category_name']) . '</p>';
        echo '<p class="tag-name">' . htmlspecialchars($post['sub_category_name']) . '</p>';
        echo '</div>';
        echo '<div class="info-container">';
        echo '<h1 class="title-name">' . htmlspecialchars($post['title']) . '</h1>';
        echo '<div class="author-name-container">';
        echo '<p class="author-name">' . htmlspecialchars($post['name']) . '</p>';
        if ($post['is_premium_user']) {
            echo '<img class="blog-verified-icon" src="resources/images/approved.png" alt="Verified User">';
        }
        echo '</div>';
        echo '<p class="publish-date">' . htmlspecialchars($post['post_date']) . '</p>';
        echo '</div>';
        echo '</div>';
        echo '<img class="blog-image" src="uploads/' . htmlspecialchars($post['image_name']) . '" alt="Image for ' . htmlspecialchars($post['title']) . '">';
        echo '<p class="blog-card-description">' . htmlspecialchars(truncate_content($post['content'], 50)) . '</p>';
        echo '<a class="learn-more-link" href="blog-detail.php?id=' . htmlspecialchars($post['post_id']) . '">learn more</a>';
        echo '<form action="controller/delete_post.php" method="post">';
        echo '<input type="hidden" name="post_id" value="' . htmlspecialchars($post['post_id']) . '">';
        echo '<button type="submit" name="delete_post" class="delete-button">Delete</button>';
        echo '</form>';
        echo '</div>';
    }
}

$conn = null;
?>
