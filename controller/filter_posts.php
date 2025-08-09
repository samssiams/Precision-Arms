<?php
include 'database.php';
include 'truncate_content.php';

$subCategories = isset($_POST['subCategory']) ? $_POST['subCategory'] : [];
$userId = $_SESSION['user_id'] ?? 0;

$sql = "
    SELECT
        bp.post_id, bp.title, u.name, u.is_premium_user, bp.post_date, bp.content, 
        c.category_name, sc.sub_category_name, i.image_name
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
        bp.is_archived = 0";  // Exclude archived posts

if (!empty($subCategories)) {
    $sql .= " AND sc.sub_category_name IN (" . implode(',', array_map(function($i) { return ":subCategory$i"; }, array_keys($subCategories))) . ")";
}

$sql .= " ORDER BY bp.post_id DESC";

$stmt = $conn->prepare($sql);

if (!empty($subCategories)) {
    foreach ($subCategories as $i => $subCategory) {
        $stmt->bindValue(":subCategory$i", $subCategory);
    }
}

$stmt->execute();
$blogPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($blogPosts as $post) {
    echo '<div class="blog-card" data-id="' . htmlspecialchars($post['post_id']) . '">';
    echo "<div class='blog-heading-container'>"; 
    echo "<div class='heading-first-section'>";
    echo "<div class='tags-container'>";
    echo "<p class='tag-name'>" . htmlspecialchars($post['category_name']) . "</p>";
    echo "<p class='tag-name'>" . htmlspecialchars($post['sub_category_name']) . "</p>";
    echo "</div>"; 
    echo "<div class='info-container'>";
    echo "<h1 class='title-name'>" . htmlspecialchars($post['title']) . "</h1>";
    echo "<div class='author-name-container'>";
    echo "<p class='author-name'>" . htmlspecialchars($post['name']) . "</p>";
    if ($post['is_premium_user']) {
        echo '<img class="verified-icon" src="resources/images/approved.png" alt="Verified User">';
    }
    echo "</div>";
    echo "<p class='publish-date'>" . htmlspecialchars($post['post_date']) . "</p>";
    echo "</div>"; 
    echo "</div>"; 
    echo "<img class='blog-image' src='uploads/" . htmlspecialchars($post['image_name']) . "' alt=''>";
    echo "</div>"; 
    echo "<p class='blog-card-description'>" . htmlspecialchars(truncate_content($post['content'], 50)) . "</p>";
    echo "<a class='learn-more-link' href='blog-detail.php?id=" . htmlspecialchars($post['post_id']) . "'>learn more</a>";
    echo '</div>';
}

$conn = null;
?>
