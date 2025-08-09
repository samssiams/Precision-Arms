<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
$cssPath = "resources/css/user/blog-detail.css";
include 'layout/head.php';     
include 'layout/navbar.php';
include 'controller/database.php';
include 'controller/truncate_content.php';

$post_id = isset($_GET['id']) ? $_GET['id'] : null;  // Get the post ID from the URL

// SQL to fetch the blog post details
if ($post_id) {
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
            bp.post_id = :post_id";  // Use parameterized query for safety

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt->execute();
    $blogPost = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$blogPost) {
        echo "Blog post not found.";
        // Handle the error, perhaps redirect to home or show an error message
        exit();
    }
} else {
    echo "No blog post ID provided.";
    // Handle the error, perhaps redirect to home or show an error message
    exit();
}

// Close the database connection
$conn = null;
?>
<body>
    <div class="blog-detail-container">
        <!-- Your HTML structure for displaying the blog post -->
        <h1 class="blog-detail-heading"><?= htmlspecialchars($blogPost['title']) ?></h1>
        <div class="line"></div>
        <div class="tag-container">
            <p class="category"><?= htmlspecialchars($blogPost['category_name']) ?></p>
            <p class="sub-category"><?= htmlspecialchars($blogPost['sub_category_name']) ?></p>
        </div>
        <div class="blog-details-container">
            <h1 class="blog-title"><?= htmlspecialchars($blogPost['title']) ?></h1>
            <div class="blog-author-date-container">
                <div class="author-name-container">
                    <p class="author-name"><?= htmlspecialchars($blogPost['name']) ?></p>
                    <?php if ($blogPost["is_premium_user"]): ?>
                        <img class="verified-icon" src="resources/images/approved.png" alt="Verified User">
                    <?php endif; ?>
                </div>
                <p class="blog-date"><?= htmlspecialchars($blogPost['post_date']) ?></p>
            </div>
            <img class="blog-image" src="uploads/<?= htmlspecialchars($blogPost['image_name']) ?>" alt="Blog image">
            <p class="content"><?= nl2br(htmlspecialchars($blogPost['content'])) ?></p>
        </div>
    </div>
</body>
</html>
